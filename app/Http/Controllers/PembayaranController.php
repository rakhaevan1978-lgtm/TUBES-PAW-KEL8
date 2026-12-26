<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    private function ringkasan(): array
    {
        $perDesainer = Order::selectRaw('desainer_id, COUNT(*) as total')
            ->whereNotNull('desainer_id')->groupBy('desainer_id')->get();
        $nama = User::whereIn('id', $perDesainer->pluck('desainer_id'))->pluck('name', 'id');
        $perDesainer->each(fn ($d) => $d->nama = $nama[$d->desainer_id] ?? ('Desainer #' . $d->desainer_id));

        return [
            'total_masuk' => (float) Pembayaran::where('status', 'lunas')->sum('nominal_diterima'),
            'menunggu' => Pembayaran::where('status', 'menunggu_verifikasi')->count(),
            'lunas' => Pembayaran::where('status', 'lunas')->distinct('order_id')->count('order_id'),
            'piutang' => (float) $this->piutangPengecualian()->sum('sisa'),
            'per_desainer' => $perDesainer,
        ];
    }

    // Daftar order pengecualian beserta sisa tagihan (piutang)
    private function piutangPengecualian()
    {
        return Pembayaran::where('is_pengecualian', true)->with('order.klien', 'order.layanan')->get()
            ->groupBy('order_id')
            ->map(function ($rows) {
                $p = $rows->first();
                $dibayar = (float) $rows->where('status', 'lunas')->sum('nominal_diterima');
                return (object) [
                    'pembayaran' => $p,
                    'kode' => $p->kode_order,
                    'klien' => $p->order?->klien?->nama,
                    'harga_final' => $p->harga_final,
                    'dibayar' => $dibayar,
                    'sisa' => max($p->harga_final - $dibayar, 0),
                    'alasan' => $p->alasan_pengecualian,
                ];
            })->values();
    }

    public function index(Request $r)
    {
        $q = Pembayaran::with('order.klien', 'order.layanan')->latest();

        if ($r->filled('status')) {
            $r->status === 'pengecualian' ? $q->where('is_pengecualian', true) : $q->where('status', $r->status);
        }
        if ($r->filled('metode')) $q->where('metode', $r->metode);
        if ($r->filled('bulan') && preg_match('/^\d{4}-\d{2}$/', $r->bulan)) {
            [$y, $m] = explode('-', $r->bulan);
            $q->whereYear('tanggal_bayar', $y)->whereMonth('tanggal_bayar', $m);
        }
        if ($r->filled('q')) {
            $kata = $r->q;
            $q->whereHas('order', fn ($o) => $o->where('kode_order', 'like', "%{$kata}%"));
        }

        return view('payments.index', [
            'pembayaran' => $q->paginate(10)->withQueryString(),
            'ringkasan' => $this->ringkasan(),
        ]);
    }

    public function create(Request $r)
    {
        return view('payments.create', [
            'orders' => Order::with('klien', 'layanan')->orderByDesc('id')->get(),
            'order_id' => $r->query('order_id'),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'nominal_diterima' => ['required', 'numeric', 'min:0'],
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today'],
            'metode' => ['required', 'in:qris,transfer,ewallet'],
            'bukti_catatan' => ['nullable', 'string', 'max:255'],
            'alasan_pengecualian' => ['required_if:is_pengecualian,1', 'nullable', 'string', 'max:255'],
        ], [
            'order_id.required' => 'Pilih order terlebih dahulu.',
            'order_id.exists' => 'Order tidak ditemukan.',
            'nominal_diterima.required' => 'Nominal diterima wajib diisi.',
            'nominal_diterima.numeric' => 'Nominal harus berupa angka.',
            'nominal_diterima.min' => 'Nominal tidak boleh negatif.',
            'tanggal_bayar.required' => 'Tanggal bayar wajib diisi.',
            'tanggal_bayar.before_or_equal' => 'Tanggal bayar tidak boleh di masa depan.',
            'metode.required' => 'Pilih metode pembayaran.',
            'bukti_catatan.max' => 'Catatan bukti maksimal 255 karakter.',
            'alasan_pengecualian.required_if' => 'Alasan wajib diisi jika pengecualian dicentang.',
        ]);

        $data['is_pengecualian'] = $r->boolean('is_pengecualian');
        if (!$data['is_pengecualian']) $data['alasan_pengecualian'] = null;

        $order = Order::with('layanan')->findOrFail($data['order_id']);
        $hargaFinal = (float) ($order->harga_final ?? $order->harga_standar ?? $order->layanan?->harga_standar ?? 0);
        $sudahLunas = (float) Pembayaran::where('order_id', $order->id)
            ->where('status', 'lunas')
            ->sum('nominal_diterima');
        $sisaTagihan = max($hargaFinal - $sudahLunas, 0);
        $nominal = (float) $data['nominal_diterima'];

        if (!$data['is_pengecualian'] && $nominal <= 0) {
            return back()->withInput()->withErrors([
                'nominal_diterima' => 'Nominal pembayaran harus lebih dari Rp 0 untuk pembayaran non-pengecualian.',
            ]);
        }

        if ($hargaFinal > 0 && $nominal > $sisaTagihan) {
            return back()->withInput()->withErrors([
                'nominal_diterima' => 'Nominal pembayaran melebihi sisa tagihan order (Rp '
                    . number_format($sisaTagihan, 0, ',', '.') . ').',
            ]);
        }

        $data['status'] = $data['is_pengecualian'] ? 'belum_bayar' : 'menunggu_verifikasi';

        $p = DB::transaction(function () use ($data) {
            $p = Pembayaran::create($data);
            if ($p->is_pengecualian) $this->keAntrian($p); // pengecualian langsung antrian
            return $p;
        });

        return redirect()->route('payments.show', $p)->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load('order.klien', 'order.layanan', 'verifikator');
        $riwayat = Pembayaran::where('order_id', $pembayaran->order_id)->orderBy('created_at')->get();
        $totalMasuk = (float) $riwayat->where('status', 'lunas')->sum('nominal_diterima');

        return view('payments.show', [
            'p' => $pembayaran,
            'riwayat' => $riwayat,
            'totalMasuk' => $totalMasuk,
            'sisa' => max($pembayaran->harga_final - $totalMasuk, 0),
        ]);
    }

    public function verifikasi(Request $r, Pembayaran $pembayaran)
    {
        $r->validate(['keputusan' => ['required', 'in:lunas,ditahan']], [
            'keputusan.required' => 'Pilih keputusan verifikasi.',
        ]);

        $pesanStatus = 'ditahan.';

        DB::transaction(function () use ($r, $pembayaran, &$pesanStatus) {
            $pembayaran->update([
                'status' => $r->keputusan,
                'diverifikasi_oleh' => auth()->id(),
                'diverifikasi_pada' => now(),
            ]);

            if ($r->keputusan === 'lunas') {
                $totalLunas = (float) Pembayaran::where('order_id', $pembayaran->order_id)
                    ->where('status', 'lunas')
                    ->sum('nominal_diterima');
                $hargaFinal = $pembayaran->harga_final;

                if ($pembayaran->is_pengecualian || $hargaFinal <= 0 || $totalLunas >= $hargaFinal) {
                    $this->keAntrian($pembayaran);
                    $pesanStatus = 'lunas. Order siap masuk antrian.';
                } else {
                    $sisa = number_format(max($hargaFinal - $totalLunas, 0), 0, ',', '.');
                    $pesanStatus = "lunas (pembayaran sebagian). Order belum masuk antrian karena masih ada sisa tagihan Rp {$sisa}.";
                }
            }
        });

        return back()->with('success', 'Pembayaran ditandai ' . $pesanStatus);
    }

    // Hapus catatan pembayaran (hanya Owner, lewat middleware role pada route)
    public function destroy(Pembayaran $pembayaran)
    {
        $order = $pembayaran->order;
        $kode = $pembayaran->kode_order ?? ('#' . $pembayaran->order_id);

        // Pembayaran "sah" = lunas atau pengecualian; itulah dasar order boleh masuk antrian
        $sah = $pembayaran->status === 'lunas' || $pembayaran->is_pengecualian;
        $sahLain = Pembayaran::where('order_id', $pembayaran->order_id)
            ->where('id', '!=', $pembayaran->id)
            ->where(fn ($q) => $q->where('status', 'lunas')->orWhere('is_pengecualian', true))
            ->exists();

        // Order yang sudah dikerjakan tidak boleh kehilangan dasar pembayarannya
        if ($sah && ! $sahLain && $order
            && ! in_array($order->status, [Pembayaran::ORDER_MENUNGGU_BAYAR, Pembayaran::ORDER_ANTRIAN], true)) {
            return back()->with('error', "Pembayaran order {$kode} tidak bisa dihapus karena order sudah berstatus "
                . str_replace('_', ' ', $order->status) . '.');
        }

        DB::transaction(function () use ($pembayaran, $order, $sah, $sahLain) {
            $pembayaran->delete();
            // Jika yang dihapus satu-satunya dasar pembayaran, order kembali menunggu pembayaran
            if ($sah && ! $sahLain && $order && $order->status === Pembayaran::ORDER_ANTRIAN) {
                $order->update(['status' => Pembayaran::ORDER_MENUNGGU_BAYAR]);
            }
        });

        return redirect()->route('payments.index')->with('success', "Pembayaran order {$kode} berhasil dihapus.");
    }

    public function rekap(Request $r)
    {
        $bulan = preg_match('/^\d{4}-\d{2}$/', (string) $r->query('bulan')) ? $r->query('bulan') : now()->format('Y-m');
        [$y, $m] = explode('-', $bulan);

        $perBulan = Pembayaran::where('status', 'lunas')->whereNotNull('tanggal_bayar')->get()
            ->groupBy(fn ($p) => $p->tanggal_bayar->format('Y-m'))
            ->map(fn ($rows, $key) => (object) [
                'bulan' => $key,
                'order_lunas' => $rows->pluck('order_id')->unique()->count(),
                'total' => (float) $rows->sum('nominal_diterima'),
            ])->sortKeysDesc()->values();

        return view('payments.rekap', [
            'bulan' => $bulan,
            'piutang' => $this->piutangPengecualian(),
            'perBulan' => $perBulan,
            'ringkasan' => $this->ringkasan(),
            'totalBulanIni' => (float) Pembayaran::where('status', 'lunas')
                ->whereYear('tanggal_bayar', $y)->whereMonth('tanggal_bayar', $m)->sum('nominal_diterima'),
        ]);
    }

    // Koordinasi dengan modul Alur Order: setelah lunas / pengecualian, order masuk antrian
    private function keAntrian(Pembayaran $p): void
    {
        $order = $p->order;
        if ($order && $order->status === Pembayaran::ORDER_MENUNGGU_BAYAR) {
            $order->update(['status' => Pembayaran::ORDER_ANTRIAN]);
        }
    }
}
