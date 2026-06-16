@extends('layouts.app')
@section('page-title')
    {{ __('Tagihan / Invoice') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Tagihan / Invoice') }}</a>
        </li>
    </ul>
@endsection
@section('content')
<div class="container">
    <h3> </h3>
     {{-- SweetAlert2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- ALERT POP UP --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('saas.billings.index') }}" class="btn btn-light">← Integrasi Gateway</a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#mCreate">+ Buat Invoice</button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor</th>
                    <th>Status</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-end">Diskon</th>
                    <th class="text-end">Pajak</th>
                    <th class="text-end">Total</th>
                    <th>Jatuh Tempo</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                <tr>
                    <td>{{ $inv->id }}</td>
                    <td>{{ $inv->number }}</td>
                    <td><span class="badge bg-secondary">{{ $inv->status }}</span></td>
                    <td class="text-end">Rp {{ number_format($inv->subtotal,0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($inv->discount,0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($inv->tax,0,',','.') }}</td>
                    <td class="text-end fw-bold">Rp {{ number_format($inv->total,0,',','.') }}</td>
                    <td>{{ optional($inv->due_at)->format('Y-m-d') }}</td>
                  
<td>
    <div class="btn-group">
        {{-- Items --}}
        <button class="btn btn-sm btn-outline-info" 
                data-bs-toggle="collapse" 
                data-bs-target="#cItems{{ $inv->id }}" 
                title="Items">
            <i class="fa fa-box"></i>
        </button>

        {{-- Payments --}}
        <button class="btn btn-sm btn-outline-success" 
                data-bs-toggle="collapse" 
                data-bs-target="#cPay{{ $inv->id }}" 
                title="Payments">
            <i class="fa fa-credit-card"></i>
        </button>

        {{-- Hapus pakai SweetAlert2 --}}
       <form action="{{ route('saas.billings.invoice.destroy', $inv->id) }}" 
      method="POST" 
      class="d-inline delete-form">
    @csrf @method('DELETE')
    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Hapus">
        <i class="fa fa-trash"></i>
    </button>
</form>

    </div>
</td>

                
                </tr>

                {{-- Collapsible: Items --}}
                <tr class="collapse" id="cItems{{ $inv->id }}">
                    <td colspan="9">
                        <div class="row g-2">
                            <div class="col-12">
                                <h6 class="mb-2">Items</h6>
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Deskripsi</th>
                                            <th class="text-end">Qty</th>
                                            <th class="text-end">Harga</th>
                                            <th class="text-end">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($inv->items as $it)
                                        <tr>
                                            <td>{{ $it->description }}</td>
                                            <td class="text-end">{{ (int)$it->qty }}</td>
                                            <td class="text-end">Rp {{ number_format($it->unit_price,0,',','.') }}</td>
                                            <td class="text-end">Rp {{ number_format($it->amount,0,',','.') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center text-muted">Belum ada item</td></tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="col-12">
                                <form action="{{ route('saas.billings.items.add', $inv->id) }}" method="POST" class="row gy-2">
                                    @csrf
                                    <div class="col-md-6">
                                        <label class="form-label">Deskripsi</label>
                                        <input type="text" name="description" class="form-control" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Qty</label>
                                        <input type="number" name="qty" min="1" value="1" class="form-control" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Harga</label>
                                        <input type="number" step="0.01" name="unit_price" class="form-control" required>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button class="btn btn-primary w-100">+ Tambah Item</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>

                {{-- Collapsible: Payments --}}
                <tr class="collapse" id="cPay{{ $inv->id }}">
                    <td colspan="9">
                        <div class="row g-2">
                            <div class="col-12">
                                <h6 class="mb-2">Pembayaran</h6>
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Provider</th>
                                            <th>Metode</th>
                                            <th class="text-end">Jumlah</th>
                                            <th>Status</th>
                                            <th>Paid At</th>
                                            <th>Ref</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($inv->payments as $p)
                                        <tr>
                                            <td>{{ $p->provider }}</td>
                                            <td>{{ $p->method }}</td>
                                            <td class="text-end">Rp {{ number_format($p->amount,0,',','.') }}</td>
                                            <td>{{ $p->status }}</td>
                                            <td>{{ optional($p->paid_at)->format('Y-m-d H:i') }}</td>
                                            <td>{{ $p->reference }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center text-muted">Belum ada payment</td></tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="col-12">
                                <form action="{{ route('saas.billings.payments.add', $inv->id) }}" method="POST" class="row gy-2">
                                    @csrf
                                    <div class="col-md-3">
                                        <label class="form-label">Provider</label>
                                        <select name="provider" class="form-select" required>
                                            <option value="midtrans">midtrans</option>
                                            <option value="xendit">xendit</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Method</label>
                                        <select name="method" class="form-select" required>
                                            <option value="va_bca">va_bca</option>
                                            <option value="qris">qris</option>
                                            <option value="cc">cc</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Amount</label>
                                        <input type="number" step="0.01" name="amount" class="form-control" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="pending">pending</option>
                                            <option value="paid">paid</option>
                                            <option value="failed">failed</option>
                                            <option value="refunded">refunded</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Reference</label>
                                        <input type="text" name="reference" class="form-control">
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button class="btn btn-success w-100">+ Tambah Payment</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted">Belum ada invoice</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $invoices->links() }}
</div>

{{-- Modal Create Invoice --}}
<div class="modal fade" id="mCreate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="POST" action="{{ route('saas.billings.invoice.store') }}">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Buat Invoice</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body row g-2">
        <div class="col-12">
            <label class="form-label">Tenant ID</label>
            <input type="number" name="tenant_id" class="form-control" required>
        </div>
        <div class="col-12">
            <label class="form-label">Jatuh Tempo</label>
            <input type="date" name="due_at" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-delete').forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            let form = this.closest('form');

            Swal.fire({
                title: 'Yakin hapus?',
                text: "Invoice ini akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush
