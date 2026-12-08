<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $clients = Client::withCount('orders')
            ->when($search !== '', function ($query) use ($search) {
                $normalizedSearch = Client::normalizeWhatsapp($search);
                $query->where(function ($q) use ($search, $normalizedSearch) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nomor_whatsapp', 'like', "%{$search}%");
                    if ($normalizedSearch !== '' && $normalizedSearch !== $search) {
                        $q->orWhere('nomor_whatsapp', 'like', "%{$normalizedSearch}%");
                    }
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('clients.index', compact('clients', 'search'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $normalizedWa = Client::normalizeWhatsapp((string) $request->input('nomor_whatsapp', ''));
        $request->merge(['nomor_whatsapp_normalized' => $normalizedWa]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nomor_whatsapp' => ['required', 'string', 'max:20'],
            'nomor_whatsapp_normalized' => ['required', 'regex:/^08[0-9]{8,13}$/', 'unique:clients,nomor_whatsapp'],
            'email' => ['nullable', 'email', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'nama.required' => 'Nama klien wajib diisi.',
            'nama.max' => 'Nama klien maksimal 100 karakter.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_whatsapp_normalized.regex' => 'Format nomor WhatsApp harus diawali 08 atau +628 (10–15 digit).',
            'nomor_whatsapp_normalized.unique' => 'Nomor WhatsApp ini sudah terdaftar pada klien lain.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $client = Client::create([
            'nama' => trim($validated['nama']),
            'nomor_whatsapp' => $normalizedWa,
            'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
            'catatan' => ! empty($validated['catatan']) ? trim($validated['catatan']) : null,
        ]);

        return redirect()
            ->route('clients.show', $client)
            ->with('success', "Data klien {$client->nama} berhasil ditambahkan.");
    }

    public function show(Client $client)
    {
        $orders = $client->orders()
            ->with(['layanan', 'desainer', 'pembayaran'])
            ->latest()
            ->get();

        $totalNilai = $orders->sum(fn ($o) => (float) ($o->harga_final ?? $o->harga_standar ?? 0));

        return view('clients.show', compact('client', 'orders', 'totalNilai'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $normalizedWa = Client::normalizeWhatsapp((string) $request->input('nomor_whatsapp', ''));
        $request->merge(['nomor_whatsapp_normalized' => $normalizedWa]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nomor_whatsapp' => ['required', 'string', 'max:20'],
            'nomor_whatsapp_normalized' => [
                'required',
                'regex:/^08[0-9]{8,13}$/',
                Rule::unique('clients', 'nomor_whatsapp')->ignore($client->id),
            ],
            'email' => ['nullable', 'email', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ], [
            'nama.required' => 'Nama klien wajib diisi.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'nomor_whatsapp_normalized.regex' => 'Format nomor WhatsApp harus diawali 08 atau +628 (10–15 digit).',
            'nomor_whatsapp_normalized.unique' => 'Nomor WhatsApp ini sudah terdaftar pada klien lain.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $client->update([
            'nama' => trim($validated['nama']),
            'nomor_whatsapp' => $normalizedWa,
            'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
            'catatan' => ! empty($validated['catatan']) ? trim($validated['catatan']) : null,
        ]);

        return redirect()
            ->route('clients.show', $client)
            ->with('success', "Data klien {$client->nama} berhasil diperbarui.");
    }

    public function destroy(Client $client)
    {
        if ($client->orders()->exists()) {
            return back()->with('error', "Klien {$client->nama} tidak dapat dihapus karena sudah memiliki riwayat order.");
        }

        $nama = $client->nama;
        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', "Data klien {$nama} berhasil dihapus.");
    }
}