<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $fillable = [
        'kode_order',
        'klien_id',
        'layanan_id',
        'desainer_id',
        'judul',
        'subjudul',
        'warna_tema',
        'referensi',
        'deadline',
        'catatan',
        'harga_standar',
        'harga_final',
        'status',
        'tahap',
        'link_hasil',
        'dibuat_oleh',
        'selesai_pada',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'harga_standar' => 'decimal:2',
            'harga_final' => 'decimal:2',
            'selesai_pada' => 'datetime',
        ];
    }

    public function klien(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'klien_id');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'layanan_id');
    }

    public function desainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'desainer_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function revisi(): HasMany
    {
        return $this->hasMany(Revisi::class, 'order_id');
    }

    public static function generateKodeOrder(): string
    {
        return DB::transaction(function () {
            $prefix = 'ORD-' . now()->format('Ym') . '-';

            $lastOrder = self::where('kode_order', 'like', $prefix . '%')
                ->orderByDesc('kode_order')
                ->lockForUpdate()
                ->first();

            $nextNumber = $lastOrder
                ? ((int) substr($lastOrder->kode_order, -3)) + 1
                : 1;

            return $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        });
    }
}