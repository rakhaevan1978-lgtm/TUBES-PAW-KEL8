@extends('layouts.app')

@section('title', 'Pembayaran — Envy Studio')

@section('content')
@php
  $inp = 'rounded-xl bg-white/5 border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-white placeholder-white/40 focus:outline-none focus:border-sky-400';
  $sel = 'rounded-xl bg-[#071126] border border-white/15 px-3 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-sky-400';
  $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp
<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.02em] text-white">Pembayaran &amp; Verifikasi Transfer</h1>
      <p class="text-sm text-white/65 mt-1">Pencatatan pembayaran di muka (QRIS/transfer), verifikasi, dan perhitungan total.</p>
    </div>
    <div class="flex gap-2 self-start">
      <a href="{{ route('payments.rekap') }}" class="px-4 py-2.5 rounded-full glass-pill text-white/85 hover:text-white text-xs sm:text-sm font-semibold transition">Rekap &amp; Piutang</a>
      <a href="{{ route('payments.create') }}" class="px-5 py-2.5 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs sm:text-sm font-semibold transition">+ Catat Pembayaran</a>
    </div>
  </div>

  <div class="glass-card rounded-2xl border border-white/12 grid grid-cols-2 lg:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-white/10">
  <div class="p-4 sm:p-5">
    <div class="text-xs text-white/55">Total Pembayaran Masuk</div>
    <div class="text-xl font-semibold text-emerald-300 mt-1.5 tabular-nums">{{ $rp($ringkasan['total_masuk']) }}</div>
  </div>
  <div class="p-4 sm:p-5">
    <div class="text-xs text-white/55">Menunggu Verifikasi</div>
    <div class="text-xl font-semibold text-amber-300 mt-1.5 tabular-nums">{{ $ringkasan['menunggu'] }} pembayaran</div>
  </div>
  <div class="p-4 sm:p-5">
    <div class="text-xs text-white/55">Piutang Pengecualian</div>
    <div class="text-xl font-semibold text-violet-300 mt-1.5 tabular-nums">{{ $rp($ringkasan['piutang']) }}</div>
  </div>
  <div class="p-4 sm:p-5">
    <div class="text-xs text-white/55">Order Lunas</div>
    <div class="text-xl font-semibold text-sky-300 mt-1.5 tabular-nums">{{ $ringkasan['lunas'] }} order</div>
  </div>
  <div class="p-4 sm:p-5 col-span-2 lg:col-span-1">
    <div class="text-xs text-white/55 mb-1.5">Order per Desainer</div>
    @forelse ($ringkasan['per_desainer'] as $d)
      <div class="flex justify-between text-xs text-white/80 tabular-nums">
        <span>{{ $d->nama }}</span><span class="font-semibold text-white">{{ $d->total }}</span>
      </div>
    @empty
      <div class="text-xs text-white/45">Belum ada penugasan</div>
    @endforelse
  </div>
</div>

  <form method="GET" action="{{ route('payments.index') }}" class="glass-card rounded-2xl p-4 border border-white/10 grid grid-cols-1 sm:grid-cols-5 gap-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode order..." class="sm:col-span-2 {{ $inp }}">
    <select name="status" class="{{ $sel }}">
      <option value="">Semua Status</option>
      @foreach (\App\Models\Pembayaran::STATUS as $k => $v)
        <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
      @endforeach
      <option value="pengecualian" @selected(request('status') === 'pengecualian')>Pengecualian</option>
    </select>
    <select name="metode" class="{{ $sel }}">
      <option value="">Semua Metode</option>
      @foreach (\App\Models\Pembayaran::METODE as $k => $v)
        <option value="{{ $k }}" @selected(request('metode') === $k)>{{ $v }}</option>
      @endforeach
    </select>
    <div class="flex gap-2">
      <select name="bulan" class="flex-1 {{ $sel }}">
        <option value="">Semua Bulan</option>
        @for ($i = 0; $i < 12; $i++)
          @php $m = now()->startOfMonth()->subMonths($i); @endphp
          <option value="{{ $m->format('Y-m') }}" @selected(request('bulan') === $m->format('Y-m'))>{{ $m->locale('id')->translatedFormat('F Y') }}</option>
        @endfor
      </select>
      <button type="submit" class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-semibold text-white transition">Filter</button>
    </div>
  </form>

  <div class="glass-card rounded-2xl border border-white/12 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs sm:text-sm tabular-nums">
        <thead class="bg-white/5 border-b border-white/10 text-[11px] uppercase tracking-wider text-white/60">
          <tr>
            <th class="px-4 py-3.5">Order</th><th class="px-4 py-3.5">Klien</th><th class="px-4 py-3.5">Layanan</th>
            <th class="px-4 py-3.5 text-right">Standar</th><th class="px-4 py-3.5 text-right">Final</th>
            <th class="px-4 py-3.5 text-right">Selisih</th><th class="px-4 py-3.5 text-right">Diterima</th>
            <th class="px-4 py-3.5">Metode</th><th class="px-4 py-3.5">Status</th><th class="px-4 py-3.5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
          @forelse ($pembayaran as $p)
            <tr class="hover:bg-white/[0.03] transition">
              <td class="px-4 py-3.5 font-semibold text-sky-200">{{ $p->kode_order ?? '#'.$p->order_id }}</td>
              <td class="px-4 py-3.5">{{ $p->order?->klien?->nama ?? '—' }}</td>
              <td class="px-4 py-3.5">{{ $p->order?->layanan?->nama_layanan ?? '—' }}</td>
              <td class="px-4 py-3.5 text-right">{{ number_format($p->harga_standar, 0, ',', '.') }}</td>
              <td class="px-4 py-3.5 text-right">{{ number_format($p->harga_final, 0, ',', '.') }}</td>
              <td class="px-4 py-3.5 text-right {{ $p->selisih < 0 ? 'text-rose-300' : '' }}">{{ number_format($p->selisih, 0, ',', '.') }}</td>
              <td class="px-4 py-3.5 text-right">{{ number_format($p->nominal_diterima, 0, ',', '.') }}</td>
              <td class="px-4 py-3.5">{{ \App\Models\Pembayaran::METODE[$p->metode] ?? '—' }}</td>
              <td class="px-4 py-3.5">@include('payments._status', ['p' => $p])</td>
              <td class="px-4 py-3.5 text-right whitespace-nowrap">
                <div class="inline-flex items-center justify-end gap-1.5">
                  @if (in_array($p->status, ['menunggu_verifikasi', 'ditahan']) && ! $p->is_pengecualian)
                    <a href="{{ route('payments.show', $p) }}" class="px-3 py-1.5 rounded-full bg-[#1d8ff2]/80 hover:bg-[#1d8ff2] text-white text-[11px] font-semibold transition">Verifikasi</a>
                  @elseif ($p->status === 'belum_bayar' && ! $p->is_pengecualian)
                    <a href="{{ route('payments.create', ['order_id' => $p->order_id]) }}" class="px-3 py-1.5 rounded-full glass-pill text-white/85 text-[11px] font-semibold">Catat</a>
                  @else
                    <a href="{{ route('payments.show', $p) }}" class="px-3 py-1.5 rounded-full glass-pill text-white/85 text-[11px] font-semibold">Detail</a>
                  @endif
                  <form method="POST" action="{{ route('payments.destroy', $p) }}" class="inline"
                        onsubmit="return confirm('Hapus pembayaran {{ $p->kode_order ?? '#'.$p->order_id }} sebesar Rp {{ number_format($p->nominal_diterima, 0, ',', '.') }}? Tindakan ini tidak bisa dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ml-1 px-3 py-1.5 rounded-full bg-rose-500/20 border border-rose-400/40 text-rose-200 hover:bg-rose-500/35 text-[11px] font-semibold transition">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="10" class="px-5 py-10 text-center text-white/50">Belum ada data pembayaran.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="text-xs">{{ $pembayaran->links() }}</div>
</div>
@endsection
