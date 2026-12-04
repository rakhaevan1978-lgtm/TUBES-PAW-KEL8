<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'klien_id', 'status', 'layanan_id', 'desainer_id', 'bulan']);

        $orders = Order::with(['klien', 'layanan', 'desainer'])
            ->filter($filters)
            ->sortBy($request->query('sort'))
            ->paginate(12)
            ->withQueryString();

        $ringkasan = [
            'antrian' => Order::where('status', Order::STATUS_ANTRIAN)->count(),
            'dikerjakan' => Order::where('status', Order::STATUS_DIKERJAKAN)->count(),
            'revisi' => Order::where('status', Order::STATUS_REVISI)->count(),
            'selesai' => Order::where('status', Order::STATUS_SELESAI)->count(),
        ];

        return view('assignments.index', [
            'orders' => $orders,
            'ringkasan' => $ringkasan,
            'desainers' => User::desainers()->active()->orderBy('name')->get(),
            'clients' => Client::orderBy('nama')->get(),
            'services' => Service::orderBy('nama_layanan')->get(),
        ]);
    }

    public function assign(Request $request, Order $order): RedirectResponse
    {
        if ($order->status === Order::STATUS_MENUNGGU_PEMBAYARAN) {
            return back()->with('error', "Order {$order->kode_order} masih menunggu pembayaran dan belum masuk antrian.");
        }

        if ($order->status === Order::STATUS_SELESAI) {
            return back()->with('error', "Order {$order->kode_order} sudah selesai sehingga penugasan tidak dapat diubah.");
        }

        $validated = $request->validate([
            'desainer_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($q) => $q
                    ->where('role', User::ROLE_DESAINER)
                    ->where('is_active', true)),
            ],
        ], [
            'desainer_id.required' => 'Pilih desainer terlebih dahulu.',
            'desainer_id.exists' => 'Desainer tidak ditemukan atau sedang nonaktif.',
        ]);

        $previousDesainer = $order->desainer;
        $newDesainer = User::findOrFail($validated['desainer_id']);

        if ($previousDesainer && $previousDesainer->id === $newDesainer->id) {
            return back()->with('error', "Order {$order->kode_order} sudah ditugaskan kepada {$newDesainer->name}.");
        }

        $updates = ['desainer_id' => $newDesainer->id];

        if ($order->status === Order::STATUS_ANTRIAN) {
            $updates['status'] = Order::STATUS_DIKERJAKAN;
            $updates['tahap'] = $order->tahap ?? Order::TAHAP_SKETSA;
        }

        $order->update($updates);

        $message = $previousDesainer
            ? "Order {$order->kode_order} berhasil dialihkan dari {$previousDesainer->name} ke {$newDesainer->name}."
            : "Order {$order->kode_order} berhasil ditugaskan kepada {$newDesainer->name}.";

        return back()->with('success', $message);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUS_LABELS))],
            'tahap' => ['nullable', Rule::in(array_keys(Order::TAHAP_LABELS))],
        ], [
            'status.required' => 'Status order wajib dipilih.',
            'status.in' => 'Status order tidak valid.',
            'tahap.in' => 'Tahap pengerjaan tidak valid.',
        ]);

        $error = $order->applyProgressUpdate(
            $validated['status'],
            $validated['tahap'] ?? null
        );

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return back()->with('success', "Status dan tahap order {$order->kode_order} berhasil diperbarui.");
    }
}
