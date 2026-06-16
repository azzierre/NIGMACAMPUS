<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BillingController extends Controller
{
    /**
     * Integrasi Payment Gateway
     */
    public function index()
    {
        return view('saas.billings.index');
    }

    /**
     * Halaman daftar invoice
     */
    public function invoice()
    {
        $invoices = Invoice::with(['items', 'payments'])->latest()->paginate(10);
        return view('saas.billings.invoice', compact('invoices'));
    }

    /**
     * Halaman status pembayaran
     */
    public function status()
    {
        $payments = Payment::with('invoice')->latest()->paginate(10);
        return view('saas.billings.status', compact('payments'));
    }

    /**
     * Halaman reminder otomatis
     */
    public function reminder()
    {
        return view('saas.billings.reminder');
    }

    /**
     * CRUD / API kecil untuk Invoice
     */
    public function storeInvoice(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'due_at'    => 'required|date',
        ]);

        $invoice = Invoice::create([
            'tenant_id' => $request->tenant_id,
            'number'    => 'INV-' . strtoupper(Str::random(8)),
            'status'    => 'draft',
            'subtotal'  => 0,
            'discount'  => 0,
            'tax'       => 0,
            'total'     => 0,
            'due_at'    => $request->due_at,
            'issued_at' => now(),
        ]);

        return redirect()->route('saas.billings.invoice')->with('success', 'Invoice berhasil dibuat.');
    }

    public function destroyInvoice($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        return back()->with('success', 'Invoice berhasil dihapus.');
    }

    /**
     * Tambah item ke invoice
     */ 
    
    public function addItem(Request $request, $invoiceId)
    {
        $request->validate([
            'description' => 'required|string',
            'qty'         => 'required|numeric|min:1',
            'unit_price'  => 'required|numeric|min:0',
        ]);

        $invoice = Invoice::findOrFail($invoiceId);

        InvoiceItem::create([
            'invoice_id'  => $invoice->id,
            'description' => $request->description,
            'qty'         => $request->qty,
            'unit_price'  => $request->unit_price,
            'amount'      => $request->qty * $request->unit_price,
        ]);

        $this->updateInvoiceTotal($invoice->id);

        return back()->with('success', 'Item berhasil ditambahkan.');
    }

    private function updateInvoiceTotal($invoiceId)
    {
        $invoice  = Invoice::with('items')->findOrFail($invoiceId);
        $subtotal = $invoice->items->sum('amount');
        $total    = $subtotal - $invoice->discount + $invoice->tax;

        $invoice->update([
            'subtotal' => $subtotal,
            'total'    => $total,
        ]);
    }

    /**
     * Catat pembayaran
     */
    public function recordPayment(Request $request, $invoiceId)
    {
        $request->validate([
            'provider'  => 'required|string',
            'method'    => 'required|string',
            'amount'    => 'required|numeric|min:0',
            'status'    => 'required|string|in:pending,paid,failed,refunded',
            'reference' => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($invoiceId);

        Payment::create([
            'invoice_id' => $invoice->id,
            'provider'   => $request->provider,
            'method'     => $request->method,
            'amount'     => $request->amount,
            'status'     => $request->status,
            'paid_at'    => $request->status === 'paid' ? Carbon::now() : null,
            'reference'  => $request->reference,
        ]);

        if ($request->status === 'paid') {
            $invoice->update([
                'status'  => 'paid',
                'paid_at' => Carbon::now(),
            ]);
        }

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }
}
