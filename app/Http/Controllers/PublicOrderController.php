<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicOrderController extends Controller
{
    public function create(Request $request)
    {
        $services = Service::aktif()
            ->orderBy('harga_standar')
            ->orderBy('nama_layanan')
            ->get();

        $selectedServiceId = $request->integer('layanan') ?: old('layanan_id');

        return view('public.order', compact('services', 'selectedServiceId'));
    }

    public function store(Request $request)
    {
        $normalizedWa = Client::normalizeWhatsapp((string) $request->input('nomor_whatsapp', ''));

        $request->merge([
            'nomor_whatsapp_normalized' => $normalizedWa,
        ]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nomor_whatsapp' => ['required', 'string', 'max:20'],
            'nomor_whatsapp_normalized' => ['required', 'regex:/^08[0-9]{8,13}$/'],
            'email' => ['nullable', 'email', 'max:100'],
            'layanan_id' => ['required', 'exists:services,id'],
            'judul' => ['required', 'string', 'max:150'],
            'subjudul' => ['nullable', 'string', 'max:255'],
            'warna_tema' => ['required', 'string', 'max:100'],
            'referensi' => ['nullable', 'url', 'max:1000'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'catatan' => ['required', 'string', 'max:2000'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap maksimal 100 karakter.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_whatsapp_normalized.required' => 'Nomor WhatsApp tidak valid.',
            'nomor_whatsapp_normalized.regex' => 'Format nomor WhatsApp harus diawali 08 atau +628 (10–15 digit).',
            'email.email' => 'Format email tidak valid.',
            'layanan_id.required' => 'Silakan pilih layanan desain terlebih dahulu.',
            'layanan_id.exists' => 'Layanan yang dipilih tidak ditemukan.',
            'judul.required' => 'Judul desain / proyek wajib diisi.',
            'judul.max' => 'Judul desain maksimal 150 karakter.',
            'subjudul.max' => 'Subjudul maksimal 255 karakter.',
            'warna_tema.max' => 'Warna tema maksimal 100 karakter.',
            'referensi.url' => 'Referensi harus berupa tautan URL yang valid (misalnya https://...).',
            'deadline.required' => 'Tanggal deadline wajib ditentukan.',
            'deadline.date' => 'Format tanggal deadline tidak valid.',
            'deadline.after_or_equal' => 'Deadline minimal hari ini atau tanggal setelahnya.',
        ]);

        $service = Service::aktif()->find($validated['layanan_id']);
        if (! $service) {
            return back()
                ->withInput()
                ->withErrors(['layanan_id' => 'Layanan yang dipilih sedang tidak aktif. Silakan pilih layanan lain.']);
        }

        $order = DB::transaction(function () use ($validated, $normalizedWa, $service) {
            $client = Client::where('nomor_whatsapp', $normalizedWa)->first();

            if ($client) {
                if (empty($client->email) && ! empty($validated['email'])) {
                    $client->update(['email' => trim($validated['email'])]);
                }
            } else {
                $client = Client::create([
                    'nama' => trim($validated['nama']),
                    'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
                    'nomor_whatsapp' => $normalizedWa,
                    'catatan' => null,
                ]);
            }

            $order = Order::create([
                'kode_order' => Order::generateKodeOrder(),
                'klien_id' => $client->id,
                'layanan_id' => $service->id,
                'desainer_id' => null,
                'judul' => trim($validated['judul']),
                'subjudul' => ! empty($validated['subjudul']) ? trim($validated['subjudul']) : null,
                'warna_tema' => ! empty($validated['warna_tema']) ? trim($validated['warna_tema']) : null,
                'referensi' => ! empty($validated['referensi']) ? trim($validated['referensi']) : null,
                'deadline' => $validated['deadline'],
                'catatan' => ! empty($validated['catatan']) ? trim($validated['catatan']) : null,
                'harga_standar' => $service->harga_standar,
                'harga_final' => null,
                'status' => Order::STATUS_MENUNGGU_PEMBAYARAN,
                'tahap' => null,
                'link_hasil' => null,
                'dibuat_oleh' => null,
                'selesai_pada' => null,
            ]);

            Pembayaran::create([
                'order_id' => $order->id,
                'nominal_diterima' => 0,
                'tanggal_bayar' => null,
                'metode' => null,
                'status' => 'belum_bayar',
                'is_pengecualian' => false,
                'alasan_pengecualian' => null,
                'bukti_catatan' => null,
            ]);

            return $order;
        });

        $order->load(['klien', 'layanan']);

        return redirect()
            ->route('public.order')
            ->with('order_created', [
                'kode_order' => $order->kode_order,
                'nama_klien' => $order->klien->nama,
                'nomor_whatsapp' => $order->klien->nomor_whatsapp,
                'layanan' => $order->layanan->nama_layanan,
                'judul' => $order->judul,
                'deadline' => $order->deadline->translatedFormat('d M Y'),
                'harga_standar' => $order->harga_standar,
            ]);
    }
}