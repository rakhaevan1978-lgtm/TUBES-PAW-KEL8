@extends('layouts.app')

@section('title', 'Rekap & Piutang — Envy Studio')

@section('content')
@php
  $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
  $th = 'bg-white/5 border-b border-white/10 text-[11px] uppercase tracking-wider text-white/60';
@endphp
<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.02em]">Rekap &amp; Piutang Pembayaran</h1>
      <p class="text-sm text-white/65 mt-1">Rekap pembayaran masuk, piutang pengecualian, dan jumlah order per desainer.</p>
    </div>
    <form method="GET" action="{{ route('payments.rekap') }}" class="flex gap-2 self-start">
      <select name="bulan" class="rounded-xl bg-[#071126] border border-white/15 px-3 py-2 text-xs text-white focus:outline-none focus:border-sky-400">
        @for ($i = 0; $i < 12; $i++)
          @php $m = now()->startOfMonth()->subMonths($i); @endphp
          <option value="{{ $m->format('Y-m') }}" @selected($bulan === $m->format('Y-m'))>{{ $m->locale('id')->translatedFormat('F Y') }}</option>
        @endfor
      </select>
      <button type="submit" class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-semibold text-white transition">Terapkan</button>
    </form>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <section class="glass-card rounded-2xl border border-white/10 overflow-hidden lg:col-span-2">
      <div class="px-5 py-4 font-semibold text-sky-300 text-sm">Piutang Pengecualian</div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="{{ $th }}"><tr>
            <th class="px-5 py-3">Order</th><th class="px-3">Klien</th><th class="px-3 text-right">Final</th>
            <th class="px-3 text-right">Dibayar</th><th class="px-3 text-right">Sisa</th><th class="px-5">Alasan</th>
          </tr></thead>
          <tbody class="divide-y divide-white/10">
            @forelse ($piutang as $row)
              <tr>
                <td class="px-5 py-3"><a href="{{ route('payments.show', $row->pembayaran) }}" class="text-sky-200 font-semibold">{{ $row->kode ?? '#'.$row->pembayaran->order_id }}</a></td>
                <td class="px-3">{{ $row->klien ?? '—' }}</td>
                <td class="px-3 text-right">{{ number_format($row->harga_final, 0, ',', '.') }}</td>
                <td class="px-3 text-right">{{ number_format($row->dibayar, 0, ',', '.') }}</td>
                <td class="px-3 text-right font-semibold">{{ number_format($row->sisa, 0, ',', '.') }}</td>
                <td class="px-5">{{ $row->alasan }}</td>
              </tr>
            @empty
              <tr><td colspan="6" class="px-5 py-8 text-center text-white/50">Tidak ada order pengecualian.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="px-5 py-4 border-t border-white/10 text-sm flex justify-between">
        <span class="text-white/65">Total Piutang Pengecualian</span>
        <span class="font-semibold text-violet-300">{{ $rp($ringkasan['piutang']) }}</span>
      </div>
    </section>

    <section class="glass-card rounded-2xl border border-white/10 overflow-hidden">
      <div class="px-5 py-4 font-semibold text-sky-300 text-sm">Jumlah Order per Desainer</div>
      <table class="w-full text-left text-xs sm:text-sm">
        <thead class="{{ $th }}"><tr><th class="px-5 py-3">Desainer</th><th class="px-5 text-right">Jumlah Order</th></tr></thead>
        <tbody class="divide-y divide-white/10">
          @forelse ($ringkasan['per_desainer'] as $d)
            <tr><td class="px-5 py-3">{{ $d->nama }}</td><td class="px-5 text-right font-semibold">{{ $d->total }}</td></tr>
          @empty
            <tr><td colspan="2" class="px-5 py-8 text-center text-white/50">Belum ada penugasan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </section>
  </div>

  <section class="glass-card rounded-2xl border border-white/10 overflow-hidden">
    <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
      <div class="font-semibold text-sky-300 text-sm">Total Pembayaran Masuk per Bulan</div>
      <div class="text-sm text-white/75">Bulan {{ $bulan }}: <span class="font-semibold text-emerald-300">{{ $rp($totalBulanIni) }}</span></div>
    </div>
    <table class="w-full text-left text-xs sm:text-sm">
      <thead class="{{ $th }}"><tr><th class="px-5 py-3">Bulan</th><th class="px-5">Order Lunas</th><th class="px-5 text-right">Total Masuk</th></tr></thead>
      <tbody class="divide-y divide-white/10">
        @forelse ($perBulan as $b)
          <tr><td class="px-5 py-3">{{ $b->bulan }}</td><td class="px-5">{{ $b->order_lunas }}</td><td class="px-5 text-right">{{ $rp($b->total) }}</td></tr>
        @empty
          <tr><td colspan="3" class="px-5 py-8 text-center text-white/50">Belum ada pembayaran lunas.</td></tr>
        @endforelse
      </tbody>
    </table>
    <div class="px-5 py-3 text-[11px] text-white/45 border-t border-white/10">Hanya pembayaran berstatus Lunas yang dihitung sebagai pembayaran masuk.</div>
  </section>

  <a href="{{ route('payments.index') }}" class="inline-block text-xs text-white/65 hover:text-white">← Kembali ke daftar</a>
</div>
@endsection
