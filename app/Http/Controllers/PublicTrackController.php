<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Revisi;
use Illuminate\Http\Request;
use App\Models\Client;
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

        $rawWa = trim($validated['nomor_whatsapp']);
        $normalizedWa = Client::normalizeWhatsapp($rawWa);

        $order = Order::with(['klien', 'layanan', 'desainer', 'revisi' => function ($q) {
                $q->orderBy('created_at', 'desc');
            }])
            ->where('kode_order', trim($validated['kode_order']))
            ->whereHas('klien', function ($query) use ($rawWa, $normalizedWa) {
                $query->whereIn('nomor_whatsapp', array_values(array_unique(array_filter([$rawWa, $normalizedWa]))));
            })
            ->first();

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

        $rawWa = trim((string) $request->input('nomor_whatsapp'));
        $normalizedWa = Client::normalizeWhatsapp($rawWa);

        $order = Order::with(['klien', 'layanan', 'desainer', 'revisi' => function ($q) {
                $q->orderBy('created_at', 'desc');
            }])
            ->where('kode_order', $kode_order)
            ->whereHas('klien', function ($query) use ($rawWa, $normalizedWa) {
                $query->whereIn('nomor_whatsapp', array_values(array_unique(array_filter([$rawWa, $normalizedWa]))));
            })
            ->firstOrFail();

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

        // Pengecekan status & tahap agar revisi hanya dikirim saat pengerjaan/revisi (dengan pratinjau) atau masa garansi selesai
        if (!in_array($order->status, [Order::STATUS_DIKERJAKAN, Order::STATUS_REVISI, Order::STATUS_SELESAI], true)) {
            return view('public.track', compact('order'))
                ->withErrors([
                    'revisi_error' => 'Revisi hanya dapat dikirim saat order sedang dikerjakan, direvisi, atau dalam masa garansi selesai.'
                ]);
        }

        if ($order->status === Order::STATUS_SELESAI) {
            $batasGaransi = $order->selesai_pada?->copy()->addDays(7);
            if (!$batasGaransi || $batasGaransi->isPast()) {
                return view('public.track', compact('order'))
                    ->withErrors([
                        'revisi_error' => 'Masa garansi revisi akhir (7 hari sejak order selesai) telah berakhir.'
                    ]);
            }
        }

        if (!in_array($order->tahap, ['sketsa', 'finishing', 'final_file'], true)) {
            return view('public.track', compact('order'))
                ->withErrors([
                    'revisi_error' => 'Revisi hanya dapat dikirim jika tahap pengerjaan order sudah berjalan.'
                ]);
        }

        if (in_array($order->status, [Order::STATUS_DIKERJAKAN, Order::STATUS_REVISI], true)) {
            $adaPratinjau = !empty(trim((string) ($order->link_preview ?? '')))
                || ($order->tahap === Order::TAHAP_FINAL_FILE && !empty(trim((string) ($order->link_hasil ?? ''))));

            if (!$adaPratinjau) {
                return view('public.track', compact('order'))
                    ->withErrors([
                        'revisi_error' => 'Revisi belum dapat dikirim karena tautan pratinjau desain belum tersedia.'
                    ]);
            }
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

        session()->flash('success', "Revisi untuk order {$order->kode_order} berhasil dikirim dan menunggu verifikasi Owner.");

        return view('public.track', compact('order'));
    }
}