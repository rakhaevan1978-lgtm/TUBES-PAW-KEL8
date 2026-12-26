<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'status', 'layanan_id', 'klien_id', 'sort']);

        $orders = Order::with(['klien', 'layanan', 'desainer', 'pembayaran'])
            ->filter($filters)
            ->sortBy($filters['sort'] ?? 'terbaru')
            ->paginate(12)
            ->withQueryString();

        $services = Service::orderBy('nama_layanan')->get();
        $clients = Client::orderBy('nama')->get();
        $statuses = Order::STATUS_LABELS;

        $summary = [
            'total' => Order::count(),
            'menunggu_pembayaran' => Order::where('status', Order::STATUS_MENUNGGU_PEMBAYARAN)->count(),
            'aktif' => Order::whereIn('status', [Order::STATUS_ANTRIAN, Order::STATUS_DIKERJAKAN, Order::STATUS_REVISI])->count(),
            'selesai' => Order::where('status', Order::STATUS_SELESAI)->count(),
        ];

        return view('orders.index', compact('orders', 'services', 'clients', 'statuses', 'filters', 'summary'));
    }

    public function create(Request $request)
    {
        $clients = Client::orderBy('nama')->get();
        $services = Service::aktif()->orderBy('nama_layanan')->get();
        $selectedClientId = $request->integer('klien_id') ?: old('klien_id');

        return view('orders.create', compact('clients', 'services', 'selectedClientId'));
    }

    public function store(Request $request)
    {
        $clientMode = $request->input('client_mode', 'existing');

        $rules = [
            'client_mode' => ['required', 'in:existing,new'],
            'layanan_id' => ['required', 'exists:services,id'],
            'judul' => ['required', 'string', 'max:150'],
            'subjudul' => ['nullable', 'string', 'max:255'],
            'warna_tema' => ['required', 'string', 'max:100'],
            'referensi' => ['nullable', 'url', 'max:1000'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'catatan' => ['required', 'string', 'max:2000'],
            'harga_final' => ['nullable', 'numeric', 'min:0'],
        ];

        $messages = [
            'klien_id.required' => 'Silakan pilih klien yang terdaftar.',
            'klien_id.exists' => 'Data klien tidak ditemukan.',
            'nama.required' => 'Nama klien baru wajib diisi.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp klien baru wajib diisi.',
            'nomor_whatsapp_normalized.regex' => 'Format nomor WhatsApp harus diawali 08 atau +628 (10–15 digit).',
            'email.email' => 'Format email klien tidak valid.',
            'layanan_id.required' => 'Layanan desain wajib dipilih.',
            'layanan_id.exists' => 'Layanan tidak ditemukan.',
            'judul.required' => 'Judul brief order wajib diisi.',
            'referensi.url' => 'Referensi harus berupa tautan URL yang valid (misalnya https://...).',
            'deadline.required' => 'Tanggal deadline wajib diisi.',
            'deadline.after_or_equal' => 'Deadline minimal hari ini atau tanggal setelahnya.',
            'harga_final.numeric' => 'Harga final harus berupa angka.',
            'harga_final.min' => 'Harga final tidak boleh kurang dari 0.',
            'warna_tema.required' => 'Warna tema wajib diisi.',
            'warna_tema.max' => 'Warna tema maksimal 100 karakter.',
            'catatan.required' => 'Catatan konsep dan detail brief wajib diisi.',
            'catatan.min' => 'Catatan konsep minimal 10 karakter agar arahan desain jelas.',
            'catatan.max' => 'Catatan konsep maksimal 2000 karakter.',
        ];

        if ($clientMode === 'existing') {
            $rules['klien_id'] = ['required', 'exists:clients,id'];
        } else {
            $normalizedWa = Client::normalizeWhatsapp((string) $request->input('nomor_whatsapp', ''));
            $request->merge(['nomor_whatsapp_normalized' => $normalizedWa]);
            $rules['nama'] = ['required', 'string', 'max:100'];
            $rules['nomor_whatsapp'] = ['required', 'string', 'max:20'];
            $rules['nomor_whatsapp_normalized'] = ['required', 'regex:/^08[0-9]{8,13}$/'];
            $rules['email'] = ['nullable', 'email', 'max:100'];
            $rules['catatan_klien'] = ['nullable', 'string', 'max:1000'];
        }

        $validated = $request->validate($rules, $messages);

        $service = Service::aktif()->find($validated['layanan_id']);
        if (! $service) {
            return back()
                ->withInput()
                ->withErrors(['layanan_id' => 'Layanan yang dipilih sedang nonaktif.']);
        }

        $order = DB::transaction(function () use ($validated, $clientMode, $service, $request) {
            if ($clientMode === 'existing') {
                $client = Client::findOrFail($validated['klien_id']);
            } else {
                $normalizedWa = $request->input('nomor_whatsapp_normalized');
                $client = Client::where('nomor_whatsapp', $normalizedWa)->first();

                if (! $client) {
                    $client = Client::create([
                        'nama' => trim($validated['nama']),
                        'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
                        'nomor_whatsapp' => $normalizedWa,
                        'catatan' => ! empty($validated['catatan_klien']) ? trim($validated['catatan_klien']) : null,
                    ]);
                }
            }

            $hargaFinal = isset($validated['harga_final']) && $validated['harga_final'] !== ''
                ? $validated['harga_final']
                : $service->harga_standar;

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
                'harga_final' => $hargaFinal,
                'status' => Order::STATUS_MENUNGGU_PEMBAYARAN,
                'tahap' => null,
                'link_hasil' => null,
                'dibuat_oleh' => auth()->id(),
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

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order manual {$order->kode_order} berhasil dibuat.");
    }

    public function show(Order $order)
    {
        $order->load([
            'klien.orders' => fn ($q) => $q->with('layanan')->latest(),
            'layanan',
            'desainer',
            'pembuat',
            'pembayaran',
            'revisi' => fn ($q) => $q->latest(),
        ]);

        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $services = Service::where('status', Service::STATUS_AKTIF)
            ->orWhere('id', $order->layanan_id)
            ->orderBy('nama_layanan')
            ->get();

        $clients = Client::orderBy('nama')->get();

        return view('orders.edit', compact('order', 'services', 'clients'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'klien_id' => ['required', 'exists:clients,id'],
            'layanan_id' => ['required', 'exists:services,id'],
            'judul' => ['required', 'string', 'max:150'],
            'subjudul' => ['nullable', 'string', 'max:255'],
            'warna_tema' => ['nullable', 'string', 'max:100'],
            'referensi' => ['nullable', 'url', 'max:1000'],
            'deadline' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'harga_final' => ['nullable', 'numeric', 'min:0'],
        ], [
            'klien_id.required' => 'Klien wajib dipilih.',
            'layanan_id.required' => 'Layanan wajib dipilih.',
            'judul.required' => 'Judul brief order wajib diisi.',
            'referensi.url' => 'Referensi harus berupa tautan URL yang valid.',
            'deadline.required' => 'Deadline wajib diisi.',
            'harga_final.numeric' => 'Harga final harus berupa angka.',
            'harga_final.min' => 'Harga final tidak boleh negatif.',
        ]);

        $hargaFinalBaru = isset($validated['harga_final']) && $validated['harga_final'] !== ''
            ? (float) $validated['harga_final']
            : null;

        if ($order->status === Order::STATUS_SELESAI) {
            if ((int) $validated['layanan_id'] !== (int) $order->layanan_id) {
                return back()->withInput()->withErrors([
                    'layanan_id' => 'Layanan tidak dapat diubah karena order sudah berstatus Selesai.',
                ]);
            }

            $hargaFinalLama = $order->harga_final !== null ? (float) $order->harga_final : null;
            if ($hargaFinalBaru !== $hargaFinalLama) {
                return back()->withInput()->withErrors([
                    'harga_final' => 'Harga final tidak dapat diubah karena order sudah berstatus Selesai.',
                ]);
            }
        }

        if ($hargaFinalBaru !== null) {
            $totalLunas = (float) Pembayaran::where('order_id', $order->id)
                ->where('status', 'lunas')
                ->sum('nominal_diterima');

            if ($totalLunas > 0 && $hargaFinalBaru < $totalLunas) {
                return back()->withInput()->withErrors([
                    'harga_final' => 'Harga final tidak boleh lebih kecil dari pembayaran yang sudah lunas (Rp '
                        . number_format($totalLunas, 0, ',', '.') . ').',
                ]);
            }
        }

        $order->update([
            'klien_id' => $validated['klien_id'],
            'layanan_id' => $validated['layanan_id'],
            'judul' => trim($validated['judul']),
            'subjudul' => ! empty($validated['subjudul']) ? trim($validated['subjudul']) : null,
            'warna_tema' => ! empty($validated['warna_tema']) ? trim($validated['warna_tema']) : null,
            'referensi' => ! empty($validated['referensi']) ? trim($validated['referensi']) : null,
            'deadline' => $validated['deadline'],
            'catatan' => ! empty($validated['catatan']) ? trim($validated['catatan']) : null,
            'harga_final' => $hargaFinalBaru,
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Detail & brief order {$order->kode_order} berhasil diperbarui.");
    }

    public function destroy(Order $order)
    {
        if ($order->status !== Order::STATUS_MENUNGGU_PEMBAYARAN) {
            return back()->with('error', 'Order yang sudah masuk antrian atau sedang dikerjakan tidak dapat dihapus.');
        }

        if ($order->pembayaran && $order->pembayaran->status !== 'belum_bayar') {
            return back()->with('error', 'Order yang sudah memiliki catatan pembayaran tidak dapat dihapus.');
        }

        $kode = $order->kode_order;

        DB::transaction(function () use ($order) {
            $order->pembayaran()?->delete();
            $order->delete();
        });

        return redirect()
            ->route('orders.index')
            ->with('success', "Order {$kode} berhasil dihapus.");
    }
}