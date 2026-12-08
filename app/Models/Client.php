<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'nomor_whatsapp',
        'catatan',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'klien_id');
    }

    /**
     * Normalisasi nomor WhatsApp agar format +62812..., 62812..., atau 0812... seragam menjadi 0812...
     */
    public static function normalizeWhatsapp(string $number): string
    {
        $digits = preg_replace('/\D+/', '', trim($number)) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        if (str_starts_with($digits, '8')) {
            return '0' . $digits;
        }

        return $digits;
    }
}