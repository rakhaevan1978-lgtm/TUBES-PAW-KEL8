<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboardService)
    {
    }

    /**
     * Menampilkan halaman Dashboard Owner (KF-14).
     */
    public function owner(): View
    {
        $data = $this->dashboardService->getOwnerDashboardData();

        return view('dashboard.owner', $data);
    }

    /**
     * Menampilkan halaman Dashboard Desainer (KF-14).
     */
    public function desainer(): View
    {
        $data = $this->dashboardService->getDesainerDashboardData((int) auth()->id());

        return view('dashboard.desainer', $data);
    }

    /**
     * Menampilkan halaman Laporan Bulanan untuk Owner (KF-11).
     */
    public function laporan(Request $request): View
    {
        [$bulan, $tahun] = $this->resolvePeriode($request);
        $data = $this->dashboardService->getLaporanBulananData($bulan, $tahun);

        return view('reports.index', $data);
    }

    /**
     * Mengekspor Laporan Bulanan ke format CSV (KF-11).
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        [$bulan, $tahun] = $this->resolvePeriode($request);
        $data = $this->dashboardService->getLaporanBulananData($bulan, $tahun);

        $namaFile = sprintf('laporan-envy-studio-%04d-%02d.csv', $tahun, $bulan);

        return response()->streamDownload(function () use ($data) {
            $output = fopen('php://output', 'w');

            // BOM UTF-8 agar karakter terbaca rapi di Excel
            fwrite($output, "\xEF\xBB\xBF");

            $d = ';'; // Delimiter titik koma untuk Excel regional Indonesia

            fputcsv($output, ['Laporan Operasional Bulanan Envy Studio'], $d);
            fputcsv($output, ['Periode', $data['periodeLabel']], $d);
            fputcsv($output, [], $d);

            fputcsv($output, ['RINGKASAN BULANAN'], $d);
            fputcsv($output, ['Jumlah Order Masuk', $data['jumlahOrder']], $d);
            fputcsv($output, ['Jumlah Order Selesai', $data['orderSelesai']], $d);
            fputcsv($output, ['Total Pembayaran Masuk (Lunas)', (int) round($data['pembayaranMasuk'])], $d);
            fputcsv($output, [], $d);

            fputcsv($output, ['ORDER PER LAYANAN'], $d);
            fputcsv($output, ['Nama Layanan', 'Jumlah Order', 'Total Harga Final (Rp)'], $d);
            foreach ($data['orderPerLayanan'] as $row) {
                fputcsv($output, [
                    $row->nama_layanan,
                    $row->jumlah_order,
                    (int) round((float) $row->total_harga_final),
                ], $d);
            }
            fputcsv($output, ['Total', $data['totalOrderLayanan'], (int) round($data['totalHargaFinalLayanan'])], $d);
            fputcsv($output, [], $d);

            fputcsv($output, ['ORDER PER DESAINER'], $d);
            fputcsv($output, ['Nama Desainer', 'Status Akun', 'Jumlah Order', 'Jumlah Selesai'], $d);
            foreach ($data['orderPerDesainer'] as $row) {
                fputcsv($output, [
                    $row->name,
                    $row->is_active ? 'Aktif' : 'Nonaktif',
                    $row->jumlah_order,
                    $row->jumlah_selesai,
                ], $d);
            }
            fputcsv($output, ['Total', '-', $data['totalOrderDesainer'], $data['totalSelesaiDesainer']], $d);

            fclose($output);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
    
    /**
     * Mengekspor Laporan Bulanan ke format PDF (KF-11).
     * Jika barryvdh/laravel-dompdf belum terpasang, tampilkan halaman siap cetak (Save as PDF).
     */
    public function exportPdf(Request $request): HttpResponse|View
    {
        [$bulan, $tahun] = $this->resolvePeriode($request);
        $data = $this->dashboardService->getLaporanBulananData($bulan, $tahun);
        $data['dicetakPada'] = Carbon::now(DashboardService::TIMEZONE);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', array_merge($data, ['isDompdf' => true]))
                ->setPaper('a4', 'portrait');

            $namaFile = sprintf('laporan-envy-studio-%04d-%02d.pdf', $tahun, $bulan);

            return $pdf->download($namaFile);
        }

        return view('reports.pdf', array_merge($data, ['isDompdf' => false]));
    }

    /**
     * Mengambil dan memvalidasi parameter bulan & tahun dari query string.
     */
    private function resolvePeriode(Request $request): array
    {
        $sekarang = Carbon::now(DashboardService::TIMEZONE);

        $validated = $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'between:2020,2099'],
        ], [
            'bulan.integer' => 'Bulan laporan harus berupa angka 1 sampai 12.',
            'bulan.between' => 'Bulan laporan harus di antara 1 sampai 12.',
            'tahun.integer' => 'Tahun laporan harus berupa angka yang valid.',
            'tahun.between' => 'Tahun laporan harus di antara 2020 sampai 2099.',
        ]);

        $bulan = (int) ($validated['bulan'] ?? $sekarang->month);
        $tahun = (int) ($validated['tahun'] ?? $sekarang->year);

        return [$bulan, $tahun];
    }
}
