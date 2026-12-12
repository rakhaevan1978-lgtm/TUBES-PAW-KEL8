@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran — Envy Studio')

@section('content')
@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); @endphp
<div class="space-y-6">
  <div>
    <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.02em]">Verifikasi Pembayaran</h1>
    <p class="text-sm text-white/65 mt-1">Detail order, riwayat pembayaran, dan keputusan verifikasi oleh Owner.</p>
  </div>

  @if ($errors->any())
    <div class="rounded-2xl bg-rose-500/15 border border-rose-400/35 px-4 py-3 text-sm text-rose-200">{{ $errors->first() }}</div>
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <section class="glass-card rounded-2xl border border-white/10 p-5 space-y-3 text-sm">
      <h3 class="font-semibold text-sky-300">Detail Order</h3>
      <dl class="space-y-2 text-white/85">
        <div class="flex justify-between"><dt class="text-white/55">Order</dt><dd class="font-semibold">{{ $p->kode_order ?? '#'.$p->order_id }}</dd></div>
        <div class="flex justify-between"><dt class="text-white/55">Klien</dt><dd>{{ $p->order?->klien?->nama ?? '—' }}</dd></div>
        <div class="flex justify-between"><dt class="text-white/55">Layanan</dt><dd>{{ $p->order?->layanan?->nama_layanan ?? '—' }}</dd></div>
        <div class="flex justify-between"><dt class="text-white/55">Judul</dt><dd class="text-right">{{ $p->order?->judul ?? '—' }}</dd></div>
        <div class="flex justify-between"><dt class="text-white/55">Status Order</dt><dd>{{ str_replace('_', ' ', $p->order?->status ?? '—') }}</dd></div>
      </dl>
    </section>

    <section class="glass-card rounded-2xl border border-white/10 p-5 space-y-4 text-sm">
      <h3 class="font-semibold text-sky-300">Riwayat Pembayaran</h3>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="text-[11px] uppercase tracking-wider text-white/55 border-b border-white/10">
            <tr><th class="py-2 pr-2">Tanggal</th><th class="pr-2">Nominal</th><th class="pr-2">Metode</th><th class="pr-2">Bukti</th><th>Status</th></tr>
          </thead>
          <tbody class="divide-y divide-white/10">
            @foreach ($riwayat as $r)
              <tr>
                <td class="py-2 pr-2">{{ $r->tanggal_bayar?->format('d/m/Y') ?? '—' }}</td>
                <td class="pr-2">{{ $rp($r->nominal_diterima) }}</td>
                <td class="pr-2">{{ \App\Models\Pembayaran::METODE[$r->metode] ?? '—' }}</td>
                <td class="pr-2">
                  @if ($r->bukti_catatan && filter_var($r->bukti_catatan, FILTER_VALIDATE_URL))
                    <a href="{{ $r->bukti_catatan }}" target="_blank" rel="noopener" class="text-sky-300 underline">Lihat</a>
                  @else {{ $r->bukti_catatan ?? '—' }} @endif
                </td>
                <td>@include('payments._status', ['p' => $r])</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <h3 class="font-semibold text-sky-300 pt-1">Perhitungan Otomatis</h3>
      <dl class="space-y-1.5 text-white/85">
        <div class="flex justify-between"><dt class="text-white/55">Harga Standar</dt><dd>{{ $rp($p->harga_standar) }}</dd></div>
        <div class="flex justify-between"><dt class="text-white/55">Harga Final</dt><dd>{{ $rp($p->harga_final) }}</dd></div>
        <div class="flex justify-between"><dt class="text-white/55">Selisih (Final − Standar)</dt><dd>{{ $rp($p->selisih) }}</dd></div>
        <div class="flex justify-between"><dt class="text-white/55">Total Masuk (lunas)</dt><dd>{{ $rp($totalMasuk) }}</dd></div>
        <div class="flex justify-between"><dt class="text-white/55">Sisa / Piutang</dt><dd class="font-semibold">{{ $rp($sisa) }}</dd></div>
        <div class="flex justify-between"><dt class="text-white/55">Pengecualian</dt><dd>{{ $p->is_pengecualian ? 'Ya — '.$p->alasan_pengecualian : 'Tidak' }}</dd></div>
      </dl>
    </section>

    <section class="glass-card rounded-2xl border border-white/10 p-5 space-y-4 text-sm">
      <h3 class="font-semibold text-sky-300">Verifikasi Owner</h3>
      <div class="flex items-center gap-2"><span class="text-white/55">Status:</span> @include('payments._status', ['p' => $p])</div>
      @if ($p->diverifikasi_pada)
        <p class="text-xs text-white/55">Diverifikasi {{ $p->verifikator?->name }} pada {{ $p->diverifikasi_pada->format('d/m/Y H:i') }}</p>
      @endif

      @if ($p->is_pengecualian)
        <p class="text-xs text-white/65 leading-relaxed">Order pengecualian langsung masuk antrian, sisa tagihan dihitung sebagai piutang.</p>
      @else
        <form method="POST" action="{{ route('payments.verifikasi', $p) }}" class="space-y-2.5">
          @csrf
          <button type="submit" name="keputusan" value="lunas" class="w-full px-4 py-2.5 rounded-full bg-emerald-500/80 hover:bg-emerald-500 text-white text-sm font-semibold transition">Verifikasi: Lunas</button>
          <button type="submit" name="keputusan" value="ditahan" class="w-full px-4 py-2.5 rounded-full bg-rose-500/20 border border-rose-400/40 text-rose-200 hover:bg-rose-500/35 text-sm font-semibold transition">Tahan: Nominal Belum Sesuai</button>
        </form>
        <p class="text-[11px] text-white/45 leading-relaxed">Setelah Lunas, status order otomatis pindah ke Antrian.</p>
      @endif

      <form method="POST" action="{{ route('payments.destroy', $p) }}" class="pt-3 border-t border-white/10"
            onsubmit="return confirm('Hapus pembayaran {{ $p->kode_order ?? '#'.$p->order_id }} sebesar Rp {{ number_format($p->nominal_diterima, 0, ',', '.') }}? Tindakan ini tidak bisa dibatalkan.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="w-full px-4 py-2.5 rounded-full bg-transparent border border-rose-400/40 text-rose-300 hover:bg-rose-500/20 text-sm font-semibold transition">Hapus Pembayaran</button>
      </form>
    </section>
  </div>

  <a href="{{ route('payments.index') }}" class="inline-block text-xs text-white/65 hover:text-white">← Kembali ke daftar</a>
</div>
@endsection
