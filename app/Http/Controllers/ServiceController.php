<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $services = Service::withCount('orders')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_layanan', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, [Service::STATUS_AKTIF, Service::STATUS_NONAKTIF], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
            ->orderBy('nama_layanan')
            ->paginate(12)
            ->withQueryString();

        return view('services.index', compact('services', 'search', 'status'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:100', 'unique:services,nama_layanan'],
            'harga_standar' => ['required', 'numeric', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:30'],
            'estimasi_hari' => ['nullable', 'integer', 'min:1', 'max:365'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in([Service::STATUS_AKTIF, Service::STATUS_NONAKTIF])],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'nama_layanan.unique' => 'Nama layanan sudah ada, gunakan nama lain.',
            'harga_standar.required' => 'Harga standar wajib diisi.',
            'harga_standar.numeric' => 'Harga standar harus berupa angka.',
            'harga_standar.min' => 'Harga standar tidak boleh kurang dari 0.',
            'estimasi_hari.integer' => 'Estimasi hari harus berupa bilangan bulat.',
            'estimasi_hari.min' => 'Estimasi hari minimal 1 hari.',
            'gambar.image' => 'File harus berupa gambar (jpg, png, webp).',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $gambarPath = $request->hasFile('gambar')
            ? $request->file('gambar')->store('services', 'public')
            : null;

        $service = Service::create([
            'nama_layanan' => trim($validated['nama_layanan']),
            'harga_standar' => $validated['harga_standar'],
            'satuan' => ! empty($validated['satuan']) ? trim($validated['satuan']) : null,
            'estimasi_hari' => $validated['estimasi_hari'] ?? null,
            'deskripsi' => ! empty($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
            'status' => $validated['status'],
            'gambar' => $gambarPath,
        ]);

        return redirect()
            ->route('services.index')
            ->with('success', "Layanan {$service->nama_layanan} berhasil ditambahkan.");
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:100', Rule::unique('services', 'nama_layanan')->ignore($service->id)],
            'harga_standar' => ['required', 'numeric', 'min:0'],
            'satuan' => ['nullable', 'string', 'max:30'],
            'estimasi_hari' => ['nullable', 'integer', 'min:1', 'max:365'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in([Service::STATUS_AKTIF, Service::STATUS_NONAKTIF])],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'nama_layanan.unique' => 'Nama layanan sudah digunakan layanan lain.',
            'harga_standar.required' => 'Harga standar wajib diisi.',
            'harga_standar.numeric' => 'Harga standar harus berupa angka.',
            'harga_standar.min' => 'Harga standar tidak boleh negatif.',
            'estimasi_hari.integer' => 'Estimasi hari harus berupa bilangan bulat.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $gambarPath = $service->gambar;
        if ($request->hasFile('gambar')) {
            if ($gambarPath && Storage::disk('public')->exists($gambarPath)) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('services', 'public');
        }

        $service->update([
            'nama_layanan' => trim($validated['nama_layanan']),
            'harga_standar' => $validated['harga_standar'],
            'satuan' => ! empty($validated['satuan']) ? trim($validated['satuan']) : null,
            'estimasi_hari' => $validated['estimasi_hari'] ?? null,
            'deskripsi' => ! empty($validated['deskripsi']) ? trim($validated['deskripsi']) : null,
            'status' => $validated['status'],
            'gambar' => $gambarPath,
        ]);

        return redirect()
            ->route('services.index')
            ->with('success', "Layanan {$service->nama_layanan} berhasil diperbarui.");
    }

    public function toggleStatus(Service $service)
    {
        $newStatus = $service->isAktif() ? Service::STATUS_NONAKTIF : Service::STATUS_AKTIF;
        $service->update(['status' => $newStatus]);

        $label = $newStatus === Service::STATUS_AKTIF ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Layanan {$service->nama_layanan} berhasil {$label}.");
    }

    public function destroy(Service $service)
    {
        if ($service->orders()->exists()) {
            return back()->with('error', "Layanan {$service->nama_layanan} sudah digunakan pada order sehingga tidak dapat dihapus. Ubah status menjadi nonaktif.");
        }

        if ($service->gambar && Storage::disk('public')->exists($service->gambar)) {
            Storage::disk('public')->delete($service->gambar);
        }

        $nama = $service->nama_layanan;
        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('success', "Layanan {$nama} berhasil dihapus.");
    }
}