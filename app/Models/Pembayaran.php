<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'order_id', 'nominal_diterima', 'tanggal_bayar', 'metode', 'status',
        'is_pengecualian', 'alasan_pengecualian', 'bukti_catatan',
        'diverifikasi_oleh', 'diverifikasi_pada',
    ];

    protected function casts(): array
    {
        return [
            'is_pengecualian' => 'boolean',
            'tanggal_bayar' => 'date',
            'diverifikasi_pada' => 'datetime',
            'nominal_diterima' => 'decimal:2',
        ];
    }

    // Status order (milik Rasya) yang dipakai modul ini
    public const ORDER_MENUNGGU_BAYAR = 'menunggu_pembayaran';
    public const ORDER_ANTRIAN = 'antrian';

    public const METODE = ['qris' => 'QRIS', 'transfer' => 'Transfer', 'ewallet' => 'E-wallet'];
    public const STATUS = [
        'belum_bayar' => 'Belum Bayar',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
        'ditahan' => 'Ditahan',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->is_pengecualian ? 'Pengecualian' : (self::STATUS[$this->status] ?? $this->status);
    }

    public function getKodeOrderAttribute(): ?string
    {
        return $this->order?->kode_order;
    }

    // Harga standar: dari order, cadangan dari layanan
    public function getHargaStandarAttribute(): float
    {
        return (float) ($this->order?->harga_standar ?? $this->order?->layanan?->harga_standar ?? 0);
    }

    // Harga final: dari order; jika belum diisi pakai harga standar
    public function getHargaFinalAttribute(): float
    {
        return (float) ($this->order?->harga_final ?? $this->harga_standar);
    }

    // Selisih harga final dari harga standar (KF-10)
    public function getSelisihAttribute(): float
    {
        return $this->harga_final - $this->harga_standar;
    }
}
