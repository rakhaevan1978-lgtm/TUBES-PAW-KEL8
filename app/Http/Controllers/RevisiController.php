<?php

namespace App\Http\Controllers;

use App\Models\Revisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RevisiController extends Controller
{
    /**
     * Panel Owner (/owner/revisi): Menampilkan seluruh revisi & filter status keputusan.
     */
    public function ownerIndex(Request $request)
    {
        $keputusan = $request->query('keputusan');

        $query = Revisi::with(['order.klien', 'order.layanan', 'order.desainer'])
            ->latest();

        if (in_array($keputusan, ['menunggu', 'diterima', 'ditolak'], true)) {
            $query->where('keputusan', $keputusan);
        }

        $revisis = $query->get();

        $counts = [
            'semua' => Revisi::count(),
            'menunggu' => Revisi::where('keputusan', 'menunggu')->count(),
            'diterima' => Revisi::where('keputusan', 'diterima')->count(),
            'ditolak' => Revisi::where('keputusan', 'ditolak')->count(),
        ];

        return view('revisions.owner', compact('revisis', 'keputusan', 'counts'));
    }

    /**
     * Owner memberikan klasifikasi jenis revisi, keputusan, dan catatan.
     */
    public function ownerUpdate(Request $request, Revisi $revisi)
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:kecil,perubahan_konsep'],
            'keputusan' => ['required', 'in:menunggu,diterima,ditolak'],
            'catatan_owner' => ['nullable', 'string', 'max:1000'],
        ], [
            'jenis.required' => 'Klasifikasi jenis revisi wajib dipilih.',
            'keputusan.required' => 'Keputusan revisi wajib dipilih.',
        ]);

        $revisi->update([
            'jenis' => $validated['jenis'],
            'keputusan' => $validated['keputusan'],
            'catatan_owner' => $validated['catatan_owner'] ? trim($validated['catatan_owner']) : null,
        ]);

        // Sinkronkan status order berdasarkan keputusan Owner
        if ($validated['keputusan'] === 'diterima') {
            $revisi->order()->update(['status' => 'revisi']);
        } elseif ($validated['keputusan'] === 'ditolak') {
            $hasOtherAccepted = Revisi::where('order_id', $revisi->order_id)
                ->where('id', '!=', $revisi->id)
                ->where('keputusan', 'diterima')
                ->exists();

            if (!$hasOtherAccepted && $revisi->order->status === 'revisi') {
                $revisi->order()->update(['status' => 'dikerjakan']);
            }
        }

        return back()->with('success', "Keputusan revisi untuk order {$revisi->order->kode_order} berhasil disimpan.");
    }

    /**
     * Panel Desainer (/desainer/revisi): Menampilkan revisi yang sudah diterima Owner pada order milik desainer.
     */
    public function desainerIndex(Request $request)
    {
        $desainerId = Auth::id();
        $filterBaca = $request->query('status_baca');

        $query = Revisi::with(['order.klien', 'order.layanan'])
            ->where('keputusan', 'diterima')
            ->whereHas('order', function ($q) use ($desainerId) {
                $q->where('desainer_id', $desainerId);
            })
            ->latest();

        if ($filterBaca === 'belum_dibaca') {
            $query->whereNull('dibaca_pada');
        } elseif ($filterBaca === 'sudah_dibaca') {
            $query->whereNotNull('dibaca_pada');
        }

        $revisis = $query->get();

        return view('desainer.revisions', compact('revisis', 'filterBaca'));
    }

    /**
     * Desainer menandai catatan revisi telah dibaca.
     */
    public function markAsRead(Revisi $revisi)
    {
        if ($revisi->order->desainer_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke revisi order ini.');
        }

        if (is_null($revisi->dibaca_pada)) {
            $revisi->update(['dibaca_pada' => now()]);
        }

        return back()->with('success', "Revisi pada order {$revisi->order->kode_order} telah ditandai sudah dibaca.");
    }
}