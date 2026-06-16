<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'tenant_id', 'number', 'status', 'subtotal',
        'discount', 'tax', 'total', 'due_at', 'issued_at',
        'paid_at', 'meta'
    ];

    protected $casts = [
        'meta' => 'array',
        'due_at' => 'date',
        'issued_at' => 'date',
        'paid_at' => 'date',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
