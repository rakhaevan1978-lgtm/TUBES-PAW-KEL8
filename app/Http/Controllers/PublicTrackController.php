<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Order;
use App\Models\Revisi;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class PublicTrackController extends Controller
{
    public function index()
    {
        return view('public.track');
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'kode_order' => ['required', 'string', 'max:30'],
            'nomor_whatsapp' => ['required', 'string', 'max:20'],
        ], [
            'kode_order.required' => 'Order ID wajib diisi.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $order = $this->findVerifiedOrder(
            trim($validated['kode_order']),
            trim($validated['nomor_whatsapp'])
        );

        if (!$order) {
            return back()
                ->withInput()
                ->withErrors(['not_found' => 'Order tidak ditemukan. Pastikan Order ID dan Nomor WhatsApp sesuai.']);
        }

        return view('public.track', compact('order'));
    }

    public function storeRevisi(Request $request, string $kode_order)
    {
        $nomorWa = trim((string) $request->input('nomor_whatsapp'));

        $order = $this->findVerifiedOrder($kode_order, $nomorWa);
        if (!$order) {
            abort(404);
        }

        $validator = Validator::make([
            'nomor_whatsapp' => $nomorWa,
            'isi_revisi' => trim((string) $request->input('isi_revisi')),
        ], [
            'nomor_whatsapp' => ['required', 'string', 'max:20'],
            'isi_revisi' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'isi_revisi.required' => 'Isi revisi wajib diisi.',
            'isi_revisi.min' => 'Isi revisi minimal 10 karakter agar arahan revisi jelas.',
            'isi_revisi.max' => 'Isi revisi maksimal 1000 karakter.',
        ]);

        if ($validator->fails()) {
            return view('public.track', compact('order'))
                ->withErrors($validator);
        }

        // Order yang sudah Final File & Selesai tidak lagi menerima revisi; diarahkan hubungi Owner jika format file kurang.
        if ($order->status === Order::STATUS_SELESAI && $order->tahap === Order::TAHAP_FINAL_FILE) {
            return view('public.track', compact('order'))
                ->withErrors([
                    'revisi_error' => 'Order sudah berada di tahap Final File dan berstatus Selesai. Jika format file yang dibutuhkan tidak ada di Google Drive, silakan hubungi Owner.',
                ]);
        }

        if (!in_array($order->status, [Order::STATUS_DIKERJAKAN, Order::STATUS_REVISI], true)) {
            return view('public.track', compact('order'))
                ->withErrors([
                    'revisi_error' => 'Revisi hanya dapat dikirim saat order sedang dikerjakan atau dalam proses revisi.',
                ]);
        }

        if (!in_array($order->tahap, ['sketsa', 'finishing', 'final_file'], true)) {
            return view('public.track', compact('order'))
                ->withErrors([
                    'revisi_error' => 'Revisi hanya dapat dikirim jika tahap pengerjaan order sudah berjalan.',
                ]);
        }

        $adaPratinjau = !empty(trim((string) ($order->link_preview ?? '')))
            || ($order->tahap === Order::TAHAP_FINAL_FILE && !empty(trim((string) ($order->link_hasil ?? ''))));

        if (!$adaPratinjau) {
            return view('public.track', compact('order'))
                ->withErrors([
                    'revisi_error' => 'Revisi belum dapat dikirim karena tautan pratinjau desain belum tersedia.',
                ]);
        }

        // Batas maksimal 3 kali revisi per tahap
        $labelTahap = Order::TAHAP_LABELS[$order->tahap] ?? ucfirst(str_replace('_', ' ', (string) $order->tahap));
        if ($order->jumlahRevisiPadaTahap() >= Order::MAX_REVISI_PER_TAHAP) {
            return view('public.track', compact('order'))
                ->withErrors([
                    'revisi_error' => "Kuota revisi untuk tahap {$labelTahap} telah habis (maksimal " . Order::MAX_REVISI_PER_TAHAP . ' kali per tahap).',
                ]);
        }

        $validated = $validator->validated();

        Revisi::create([
            'order_id' => $order->id,
            'isi_revisi' => $validated['isi_revisi'],
            'tahap_saat_ini' => $order->tahap,
            'jenis' => null,
            'keputusan' => 'menunggu',
            'catatan_owner' => null,
            'dibaca_pada' => null,
        ]);

        // Status order baru berubah ke 'revisi' setelah Owner menyetujui di panel Revisi Owner.
        $order->load(['revisi' => function ($q) {
            $q->orderBy('created_at', 'desc');
        }]);

        $sisaBaru = $order->sisaRevisiPadaTahap();
        session()->flash(
            'success',
            "Revisi untuk order {$order->kode_order} berhasil dikirim dan menunggu verifikasi Owner. Sisa kuota revisi tahap {$labelTahap}: {$sisaBaru} dari " . Order::MAX_REVISI_PER_TAHAP . '.'
        );

        return view('public.track', compact('order'));
    }

    public function storeUlasan(Request $request, string $kode_order)
    {
        $nomorWa = trim((string) $request->input('nomor_whatsapp'));

        $order = $this->findVerifiedOrder($kode_order, $nomorWa);
        if (!$order) {
            abort(404);
        }

        if (!Schema::hasTable('ulasan')) {
            return view('public.track', compact('order'))
                ->withErrors([
                    'ulasan_error' => 'Tabel ulasan belum dimigrasi. Jalankan perintah php artisan migrate terlebih dahulu.',
                ]);
        }

        if ($order->status !== Order::STATUS_SELESAI || $order->tahap !== Order::TAHAP_FINAL_FILE) {
            return view('public.track', compact('order'))
                ->withErrors([
                    'ulasan_error' => 'Ulasan hanya dapat dikirim setelah order mencapai tahap Final File dan berstatus Selesai.',
                ]);
        }

        if ($order->ulasan) {
            return view('public.track', compact('order'))
                ->withErrors([
                    'ulasan_error' => 'Ulasan untuk order ini sudah pernah dikirim sebelumnya.',
                ]);
        }

        $validator = Validator::make([
            'nama_klien' => trim((string) $request->input('nama_klien', $order->klien->nama ?? '')),
            'peran_label' => trim((string) $request->input('peran_label', '')),
            'rating' => $request->input('rating'),
            'komentar' => trim((string) $request->input('komentar')),
        ], [
            'nama_klien' => ['required', 'string', 'min:2', 'max:100'],
            'peran_label' => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'nama_klien.required' => 'Nama tampilan wajib diisi.',
            'rating.required' => 'Pilih rating bintang 1 sampai 5.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'komentar.required' => 'Ulasan wajib diisi.',
            'komentar.min' => 'Ulasan minimal 10 karakter.',
            'komentar.max' => 'Ulasan maksimal 500 karakter.',
        ]);

        if ($validator->fails()) {
            return view('public.track', compact('order'))
                ->withErrors($validator);
        }

        $validated = $validator->validated();
        $defaultPeran = 'Klien · ' . ($order->layanan->nama_layanan ?? 'Envy Studio');

        Ulasan::create([
            'order_id' => $order->id,
            'nama_klien' => $validated['nama_klien'],
            'peran_label' => $validated['peran_label'] !== '' ? $validated['peran_label'] : $defaultPeran,
            'rating' => (int) $validated['rating'],
            'komentar' => $validated['komentar'],
        ]);

        $order->load('ulasan');

        session()->flash('success', 'Terima kasih! Ulasan Anda berhasil disimpan dan otomatis tampil di bagian Testimoni halaman utama.');

        return view('public.track', compact('order'));
    }

    private function findVerifiedOrder(string $kodeOrder, string $rawWa): ?Order
    {
        $normalizedWa = Client::normalizeWhatsapp($rawWa);
        $relations = [
            'klien',
            'layanan',
            'desainer',
            'revisi' => function ($q) {
                $q->orderBy('created_at', 'desc');
            },
        ];

        if (Schema::hasTable('ulasan')) {
            $relations[] = 'ulasan';
        }

        return Order::with($relations)
            ->where('kode_order', $kodeOrder)
            ->whereHas('klien', function ($query) use ($rawWa, $normalizedWa) {
                $query->whereIn('nomor_whatsapp', array_values(array_unique(array_filter([$rawWa, $normalizedWa]))));
            })
            ->first();
    }
}
