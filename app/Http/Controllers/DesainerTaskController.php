<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DesainerTaskController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'status', 'layanan_id', 'bulan']);

        $baseQuery = Order::where('desainer_id', auth()->id());

        $ringkasan = [
            'total' => (clone $baseQuery)->count(),
            'dikerjakan' => (clone $baseQuery)->where('status', Order::STATUS_DIKERJAKAN)->count(),
            'revisi' => (clone $baseQuery)->where('status', Order::STATUS_REVISI)->count(),
            'selesai' => (clone $baseQuery)->where('status', Order::STATUS_SELESAI)->count(),
        ];

        $orders = (clone $baseQuery)
            ->with(['klien', 'layanan'])
            ->filter($filters)
            ->when($request->filled('tahap'), fn ($q) => $q->where('tahap', $request->tahap))
            ->sortBy($request->query('sort'))
            ->paginate(10)
            ->withQueryString();

        return view('desainer.tasks', [
            'orders' => $orders,
            'ringkasan' => $ringkasan,
            'services' => Service::orderBy('nama_layanan')->get(),
        ]);
    }

    public function updateProgress(Request $request, Order $order): RedirectResponse
    {
        abort_if($order->desainer_id !== auth()->id(), 403, 'Anda tidak memiliki akses ke tugas ini.');

        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Order::STATUS_ANTRIAN,
                Order::STATUS_DIKERJAKAN,
                Order::STATUS_REVISI,
                Order::STATUS_SELESAI,
            ])],
            'tahap' => ['nullable', Rule::in(array_keys(Order::TAHAP_LABELS))],
            'link_preview' => ['nullable', 'url:http,https', 'max:2048'],
            'link_hasil' => ['nullable', 'url:http,https', 'max:2048'],
        ], [
            'status.required' => 'Status order wajib dipilih.',
            'status.in' => 'Status order tidak valid untuk desainer.',
            'tahap.in' => 'Tahap pengerjaan tidak valid.',
            'link_preview.url' => 'Link pratinjau harus berupa alamat http atau https yang valid.',
            'link_preview.max' => 'Link pratinjau maksimal 2048 karakter.',
            'link_hasil.url' => 'Link hasil harus berupa alamat http atau https yang valid.',
        ]);

        $error = $order->applyProgressUpdate(
            $validated['status'],
            $validated['tahap'] ?? null,
            $request->has('link_hasil') ? (string) ($validated['link_hasil'] ?? '') : null,
            $request->has('link_preview') ? (string) ($validated['link_preview'] ?? '') : null
        );

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return back()->with('success', "Progres tugas {$order->kode_order} berhasil diperbarui.");
    }
}
