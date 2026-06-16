<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use HasFactory, SoftDeletes;

    // ✅ Fillable fields termasuk theme
    protected $fillable = [
        'name',
        'code',
        'type',
        'address',
        'city',
        'province',
        'phone',
        'email',
        'status',
        'started_at',
        'expired_at',
        'logo_url',
        'theme', // JSON untuk Color Picker / Theme
    ];

    // ✅ Cast untuk theme agar otomatis decode JSON menjadi array
    protected $casts = [
        'started_at' => 'datetime',
        'expired_at' => 'datetime',
        'theme' => 'array',
    ];

    /**
     * Helper untuk mendapatkan warna primary dengan default
     */
    public function getPrimaryColorAttribute()
    {
        return $this->theme['primaryColor'] ?? '#6610f2';
    }

    /**
     * Helper untuk mendapatkan warna secondary dengan default
     */
    public function getSecondaryColorAttribute()
    {
        return $this->theme['secondaryColor'] ?? '#f8f9fa';
    }

    /**
     * Helper untuk mendapatkan font family dengan default
     */
    public function getFontFamilyAttribute()
    {
        return $this->theme['fontFamily'] ?? 'Arial, sans-serif';
    }
}
