<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardService
{
    public const DEFAULT_DEADLINE_DAYS = 3;
    public const TIMEZONE = 'Asia/Jakarta';

    /**
     * Status order yang masih aktif berjalan di studio.
     */
    public const STATUS_AKTIF_STUDIO = ['antrian', 'dikerjakan', 'revisi'];

    /**
     * Status order aktif yang sudah ditugaskan ke desainer.
     */
    public const STATUS_AKTIF_DESAINER = ['dikerjakan', 'revisi'];

    /**
     * Mengambil jumlah hari batas "mendekati deadline" dari config.
     */
    public function getBatasHariDeadline(): int
    {
        $hari = (int) config('envy.mendekati_deadline_hari', self::DEFAULT_DEADLINE_DAYS);

        return max($hari, 0);
    }

    /**
     * Mengambil seluruh data ringkasan dan daftar untuk Dashboard Owner.
     */
    public function getOwnerDashboardData(): array
    {
        $hariIni = Carbon::today(self::TIMEZONE);
        $jumlahHariDeadline = $this->getBatasHariDeadline();
        $batasDeadline = $hariIni->copy()->addDays($jumlahHariDeadline);

        $hariIniStr = $hariIni->toDateString();
        $batasDeadlineStr = $batasDeadline->toDateString();

        // 1. Kartu KPI: Order aktif & Belum bayar
        $orderAktifCount = Order::whereIn('status', self::STATUS_AKTIF_STUDIO)->count();
        $belumBayarCount = Order::where('status', 'menunggu_pembayaran')->count();

        // 2. Kartu KPI: Mendekati deadline (hari ini s.d. H+N) & jumlah terlambat (< hari ini)
        $mendekatiDeadlineCount = Order::whereIn('status', self::STATUS_AKTIF_STUDIO)
            ->whereDate('deadline', '>=', $hariIniStr)
            ->whereDate('deadline', '<=', $batasDeadlineStr)
            ->count();

        $terlambatCount = Order::whereIn('status', self::STATUS_AKTIF_STUDIO)
            ->whereDate('deadline', '<', $hariIniStr)
            ->count();

        // 3. Daftar order terlambat dan mendekati deadline (terlambat di paling atas)
        $daftarDeadline = Order::with(['klien', 'layanan', 'desainer'])
            ->whereIn('status', self::STATUS_AKTIF_STUDIO)
            ->whereDate('deadline', '<=', $batasDeadlineStr)
            ->orderBy('deadline')
            ->orderBy('id')
            ->limit(10)
            ->get()
            ->map(function (Order $order) use ($hariIni) {
                $deadline = $order->deadline ? Carbon::parse($order->deadline)->startOfDay() : null;
                $selisihHari = $deadline ? (int) $hariIni->diffInDays($deadline, false) : null;

                $order->is_terlambat = $selisihHari !== null && $selisihHari < 0;
                $order->selisih_hari = $selisihHari;

                return $order;
            });

        // 4. Kartu KPI: Pembayaran lunas bulan ini & daftar menunggu verifikasi
        $hasPembayaranTable = Schema::hasTable('pembayaran');
        $pembayaranBulanIni = 0.0;
        $menungguVerifikasi = collect();
        $menungguVerifikasiCount = 0;

        if ($hasPembayaranTable) {
            $awalBulan = $hariIni->copy()->startOfMonth()->toDateString();
            $akhirBulan = $hariIni->copy()->endOfMonth()->toDateString();

            $pembayaranBulanIni = (float) Pembayaran::where('status', 'lunas')
                ->whereBetween('tanggal_bayar', [$awalBulan, $akhirBulan])
                ->sum('nominal_diterima');

            $menungguVerifikasiCount = Pembayaran::where('status', 'menunggu_verifikasi')->count();
            $menungguVerifikasi = Pembayaran::with('order')
                ->where('status', 'menunggu_verifikasi')
                ->latest('created_at')
                ->limit(5)
                ->get();
        }

        // 5. Beban kerja desainer (hanya desainer aktif)
        $bebanKerjaDesainer = $this->getBebanKerjaDesainer($hariIni);

        // 6. Panel Revisi baru (menunggu keputusan Owner, aman jika tabel revisi belum ada)
        [$hasRevisiTable, $revisiBaru, $revisiBaruCount] = $this->getRevisiMenungguOwner();

        return [
            'hariIni' => $hariIni,
            'jumlahHariDeadline' => $jumlahHariDeadline,
            'orderAktifCount' => $orderAktifCount,
            'belumBayarCount' => $belumBayarCount,
            'mendekatiDeadlineCount' => $mendekatiDeadlineCount,
            'terlambatCount' => $terlambatCount,
            'pembayaranBulanIni' => $pembayaranBulanIni,
            'bebanKerjaDesainer' => $bebanKerjaDesainer,
            'daftarDeadline' => $daftarDeadline,
            'hasPembayaranTable' => $hasPembayaranTable,
            'menungguVerifikasi' => $menungguVerifikasi,
            'menungguVerifikasiCount' => $menungguVerifikasiCount,
            'hasRevisiTable' => $hasRevisiTable,
            'revisiBaru' => $revisiBaru,
            'revisiBaruCount' => $revisiBaruCount,
        ];
    }

    /**
     * Menghitung beban kerja tiap desainer yang berstatus aktif.
     * Aktif = dikerjakan + revisi (antrian tidak dihitung karena belum ditugaskan).
     */
    private function getBebanKerjaDesainer(Carbon $hariIni): Collection
    {
        $desainers = User::desainers()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'style_specializations']);

        if ($desainers->isEmpty()) {
            return collect();
        }

        $rekapOrder = Order::query()
            ->selectRaw("
                desainer_id,
                COUNT(*) as aktif_count,
                SUM(CASE WHEN status = 'revisi' THEN 1 ELSE 0 END) as revisi_count,
                MIN(deadline) as deadline_terdekat
            ")
            ->whereIn('desainer_id', $desainers->pluck('id'))
            ->whereIn('status', self::STATUS_AKTIF_DESAINER)
            ->groupBy('desainer_id')
            ->get()
            ->keyBy('desainer_id');

        return $desainers->map(function (User $desainer) use ($rekapOrder, $hariIni) {
            $data = $rekapOrder->get($desainer->id);
            $deadlineTerdekat = $data?->deadline_terdekat
                ? Carbon::parse($data->deadline_terdekat)->startOfDay()
                : null;

            return (object) [
                'id' => $desainer->id,
                'name' => $desainer->name,
                'aktif_count' => (int) ($data->aktif_count ?? 0),
                'revisi_count' => (int) ($data->revisi_count ?? 0),
                'deadline_terdekat' => $deadlineTerdekat,
                'is_terlambat' => $deadlineTerdekat !== null && $deadlineTerdekat->lt($hariIni),
            ];
        })->sortByDesc('aktif_count')->values();
    }

    /**
     * Mengambil daftar revisi yang menunggu keputusan Owner.
     * Menggunakan Query Builder dengan pengecekan Schema::hasTable agar aman sebelum modul revisi di-merge.
     */
    private function getRevisiMenungguOwner(): array
    {
        if (! Schema::hasTable('revisi')) {
            return [false, collect(), 0];
        }

        $total = DB::table('revisi')
            ->where('keputusan', 'menunggu')
            ->count();

        $daftar = DB::table('revisi')
            ->join('orders', 'revisi.order_id', '=', 'orders.id')
            ->select(
                'revisi.id',
                'revisi.order_id',
                'revisi.tahap_saat_ini',
                'revisi.created_at',
                'orders.kode_order',
                'orders.judul'
            )
            ->where('revisi.keputusan', 'menunggu')
            ->orderByDesc('revisi.created_at')
            ->limit(5)
            ->get();

        return [true, $daftar, $total];
    }
}