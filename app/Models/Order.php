<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    public const STATUS_MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';
    public const STATUS_ANTRIAN = 'antrian';
    public const STATUS_DIKERJAKAN = 'dikerjakan';
    public const STATUS_REVISI = 'revisi';
    public const STATUS_SELESAI = 'selesai';

    public const STATUS_LABELS = [
        self::STATUS_MENUNGGU_PEMBAYARAN => 'Menunggu Pembayaran',
        self::STATUS_ANTRIAN => 'Antrian',
        self::STATUS_DIKERJAKAN => 'Dikerjakan',
        self::STATUS_REVISI => 'Revisi',
        self::STATUS_SELESAI => 'Selesai',
    ];

    public const TAHAP_SKETSA = 'sketsa';
    public const TAHAP_FINISHING = 'finishing';
    public const TAHAP_FINAL_FILE = 'final_file';

    public const MAX_REVISI_PER_TAHAP = 3;

    public const TAHAP_LABELS = [
        self::TAHAP_SKETSA => 'Sketsa',
        self::TAHAP_FINISHING => 'Finishing',
        self::TAHAP_FINAL_FILE => 'Final File',
    ];

    public const ALLOWED_STATUS_TRANSITIONS = [
        self::STATUS_MENUNGGU_PEMBAYARAN => [self::STATUS_ANTRIAN],
        self::STATUS_ANTRIAN => [self::STATUS_DIKERJAKAN],
        self::STATUS_DIKERJAKAN => [self::STATUS_REVISI, self::STATUS_SELESAI],
        self::STATUS_REVISI => [self::STATUS_DIKERJAKAN, self::STATUS_SELESAI],
        self::STATUS_SELESAI => [self::STATUS_REVISI],
    ];

    public const ALLOWED_TAHAP_TRANSITIONS = [
        '' => [self::TAHAP_SKETSA],
        self::TAHAP_SKETSA => [self::TAHAP_FINISHING],
        self::TAHAP_FINISHING => [self::TAHAP_FINAL_FILE],
        self::TAHAP_FINAL_FILE => [],
    ];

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
        'link_preview',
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

    public function canTransitionStatus(string $newStatus): bool
    {
        if ($newStatus === $this->status) {
            return true;
        }

        return in_array($newStatus, self::ALLOWED_STATUS_TRANSITIONS[$this->status] ?? [], true);
    }

    public function canTransitionTahap(?string $newTahap, ?string $targetStatus = null): bool
    {
        if ($newTahap === null || $newTahap === '' || $newTahap === $this->tahap) {
            return true;
        }

        $current = $this->tahap ?? '';

        return in_array($newTahap, self::ALLOWED_TAHAP_TRANSITIONS[$current] ?? [], true);
    }

    /**
     * Validate and apply status/tahap/link_hasil/link_preview transition rules.
     *
     * @return string|null Error message when transition is invalid, or null on success.
     */
    public function applyProgressUpdate(string $newStatus, ?string $newTahap, ?string $linkHasil = null, ?string $linkPreview = null): ?string
    {
        $normalizedTahap = $newTahap !== '' ? $newTahap : null;

        if (! $this->canTransitionStatus($newStatus)) {
            $fromLabel = self::STATUS_LABELS[$this->status] ?? $this->status;
            $toLabel = self::STATUS_LABELS[$newStatus] ?? $newStatus;

            return "Perpindahan status dari {$fromLabel} ke {$toLabel} tidak diizinkan.";
        }

        if ($newStatus === self::STATUS_DIKERJAKAN && ! $this->desainer_id) {
            return 'Order harus ditugaskan ke desainer terlebih dahulu sebelum dikerjakan.';
        }

        if ($normalizedTahap !== null && in_array($newStatus, [self::STATUS_MENUNGGU_PEMBAYARAN, self::STATUS_ANTRIAN], true)) {
            return 'Tahap pengerjaan hanya dapat diatur ketika order berstatus Dikerjakan, Revisi, atau Selesai.';
        }

        if (! $this->canTransitionTahap($normalizedTahap, $newStatus)) {
            $fromTahap = self::TAHAP_LABELS[$this->tahap] ?? 'Belum dimulai';
            $toTahap = self::TAHAP_LABELS[$normalizedTahap] ?? $normalizedTahap;

            return "Perpindahan tahap dari {$fromTahap} ke {$toTahap} tidak diizinkan (tahap tidak boleh mundur atau meloncat).";
        }

        $finalTahap = $normalizedTahap ?? $this->tahap;
        if ($newStatus === self::STATUS_DIKERJAKAN && $finalTahap === null) {
            $finalTahap = self::TAHAP_SKETSA;
        }

        if ($newStatus === self::STATUS_SELESAI && $finalTahap !== self::TAHAP_FINAL_FILE) {
            return 'Order hanya dapat ditandai Selesai apabila tahap pengerjaan sudah mencapai Final File.';
        }

        $finalLinkHasil = $linkHasil !== null
            ? trim($linkHasil)
            : trim((string) ($this->link_hasil ?? ''));

        if ($newStatus === self::STATUS_SELESAI && $finalLinkHasil === '') {
            return 'Order hanya dapat ditandai Selesai apabila tautan hasil (Google Drive) sudah diisi.';
        }

        $payload = [
            'status' => $newStatus,
            'tahap' => $finalTahap,
            'selesai_pada' => $newStatus === self::STATUS_SELESAI
                ? ($this->status === self::STATUS_SELESAI && $this->selesai_pada ? $this->selesai_pada : now())
                : null,
        ];

        if ($linkHasil !== null) {
            $payload['link_hasil'] = $finalLinkHasil !== '' ? $finalLinkHasil : null;
        }

        if ($linkPreview !== null) {
            $finalLinkPreview = trim($linkPreview);
            $payload['link_preview'] = $finalLinkPreview !== '' ? $finalLinkPreview : null;
        }

        $this->update($payload);

        return null;
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['q'])) {
            $keyword = trim((string) $filters['q']);
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('kode_order', 'like', "%{$keyword}%")
                    ->orWhere('judul', 'like', "%{$keyword}%")
                    ->orWhereHas('klien', fn (Builder $c) => $c->where('nama', 'like', "%{$keyword}%"));
            });
        }

        if (! empty($filters['klien_id'])) {
            $query->where('klien_id', $filters['klien_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['layanan_id'])) {
            $query->where('layanan_id', $filters['layanan_id']);
        }

        if (! empty($filters['desainer_id'])) {
            if ($filters['desainer_id'] === 'unassigned') {
                $query->whereNull('desainer_id');
            } else {
                $query->where('desainer_id', $filters['desainer_id']);
            }
        }

        if (! empty($filters['bulan']) && preg_match('/^\d{4}-\d{2}$/', (string) $filters['bulan'])) {
            [$year, $month] = explode('-', (string) $filters['bulan']);
            $query->whereYear('created_at', $year)->whereMonth('created_at', $month);
        }

        return $query;
    }

    public function scopeSortBy(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'deadline_desc' => $query->orderByDesc('deadline')->orderByDesc('id'),
            'terbaru' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'terlama' => $query->orderBy('created_at')->orderBy('id'),
            'status' => $query->orderBy('status')->orderBy('deadline'),
            default => $query->orderBy('deadline')->orderByDesc('id'),
        };
    }

    public function isOverdue(): bool
    {
        return $this->deadline !== null
            && $this->status !== self::STATUS_SELESAI
            && $this->deadline->isPast();
    }
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'order_id');
    }
    public function revisi(): HasMany
    {
        return $this->hasMany(Revisi::class, 'order_id');
    }

    public function ulasan(): HasOne
    {
        return $this->hasOne(Ulasan::class, 'order_id');
    }

    public function jumlahRevisiPadaTahap(?string $tahap = null): int
    {
        $target = $tahap ?? $this->tahap;

        if (! $target) {
            return 0;
        }

        if ($this->relationLoaded('revisi')) {
            return $this->revisi
                ->where('tahap_saat_ini', $target)
                ->where('keputusan', '!=', 'ditolak')
                ->count();
        }

        return $this->revisi()
            ->where('tahap_saat_ini', $target)
            ->where('keputusan', '!=', 'ditolak')
            ->count();
    }

    public function sisaRevisiPadaTahap(?string $tahap = null): int
    {
        return max(0, self::MAX_REVISI_PER_TAHAP - $this->jumlahRevisiPadaTahap($tahap));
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