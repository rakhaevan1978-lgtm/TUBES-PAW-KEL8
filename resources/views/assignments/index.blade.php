@extends('layouts.app')

@section('title', 'Penugasan Desainer — Envy Studio')

@section('content')
@php
  $inp = 'rounded-xl bg-white/5 border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-white placeholder-white/40 focus:outline-none focus:border-sky-400';
  $sel = 'rounded-xl bg-[#071126] border border-white/15 px-3 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-sky-400';
  $statusBadge = [
    'menunggu_pembayaran' => 'bg-slate-500/20 text-slate-200 border-slate-400/30',
    'antrian' => 'bg-amber-500/20 text-amber-200 border-amber-400/35',
    'dikerjakan' => 'bg-sky-500/20 text-sky-200 border-sky-400/35',
    'revisi' => 'bg-rose-500/20 text-rose-200 border-rose-400/35',
    'selesai' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/35',
  ];
@endphp

<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.02em] text-white">Penugasan &amp; Tahapan Order</h1>
      <p class="text-sm text-white/65 mt-1">Tugaskan order ke desainer aktif, alihkan penugasan jika berhalangan, dan pantau status serta tahap pengerjaan.</p>
    </div>
    @if(request()->hasAny(['q', 'klien_id', 'status', 'layanan_id', 'desainer_id', 'bulan', 'sort']))
      <a href="{{ route('assignments.index') }}" class="self-start px-4 py-2 rounded-full glass-pill text-xs font-semibold text-white/80 hover:text-white transition">
        Reset Filter
      </a>
    @endif
  </div>

  <!-- Ringkasan Status -->
  <div class="glass-card rounded-2xl border border-white/12 grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/10">
    <div class="p-5">
      <div class="text-xs text-white/55">Dalam Antrian</div>
      <div class="text-2xl sm:text-3xl font-semibold text-amber-300 mt-1.5 tabular-nums">{{ $ringkasan['antrian'] }}</div>
    </div>
    <div class="p-5">
      <div class="text-xs text-white/55">Sedang Dikerjakan</div>
      <div class="text-2xl sm:text-3xl font-semibold text-sky-300 mt-1.5 tabular-nums">{{ $ringkasan['dikerjakan'] }}</div>
    </div>
    <div class="p-5">
      <div class="text-xs text-white/55">Revisi</div>
      <div class="text-2xl sm:text-3xl font-semibold text-rose-300 mt-1.5 tabular-nums">{{ $ringkasan['revisi'] }}</div>
    </div>
    <div class="p-5">
      <div class="text-xs text-white/55">Selesai</div>
      <div class="text-2xl sm:text-3xl font-semibold text-emerald-300 mt-1.5 tabular-nums">{{ $ringkasan['selesai'] }}</div>
    </div>
  </div>

  <!-- Pencarian, Filter, dan Pengurutan (KF-08) -->
  <form method="GET" action="{{ route('assignments.index') }}" class="glass-card rounded-2xl p-4 border border-white/10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode order, judul, atau klien..." class="{{ $inp }}">

    <select name="klien_id" class="{{ $sel }}">
      <option value="">Semua Klien</option>
      @foreach($clients as $c)
        <option value="{{ $c->id }}" @selected((string) request('klien_id') === (string) $c->id)>{{ $c->nama }}</option>
      @endforeach
    </select>

    <select name="layanan_id" class="{{ $sel }}">
      <option value="">Semua Layanan</option>
      @foreach($services as $s)
        <option value="{{ $s->id }}" @selected((string) request('layanan_id') === (string) $s->id)>{{ $s->nama_layanan }}</option>
      @endforeach
    </select>

    <select name="status" class="{{ $sel }}">
      <option value="">Semua Status</option>
      @foreach(\App\Models\Order::STATUS_LABELS as $key => $label)
        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
      @endforeach
    </select>

    <select name="desainer_id" class="{{ $sel }}">
      <option value="">Semua Desainer</option>
      <option value="unassigned" @selected(request('desainer_id') === 'unassigned')>Belum Ditugaskan</option>
      @foreach($desainers as $d)
        <option value="{{ $d->id }}" @selected((string) request('desainer_id') === (string) $d->id)>{{ $d->name }}</option>
      @endforeach
    </select>

    <select name="bulan" class="{{ $sel }}">
      <option value="">Semua Bulan</option>
      @for($i = 0; $i < 12; $i++)
        @php $m = now()->startOfMonth()->subMonths($i); @endphp
        <option value="{{ $m->format('Y-m') }}" @selected(request('bulan') === $m->format('Y-m'))>{{ $m->locale('id')->translatedFormat('F Y') }}</option>
      @endfor
    </select>

    <select name="sort" class="{{ $sel }}">
      <option value="deadline_asc" @selected(request('sort', 'deadline_asc') === 'deadline_asc')>Urutkan: Deadline Terdekat</option>
      <option value="deadline_desc" @selected(request('sort') === 'deadline_desc')>Urutkan: Deadline Terjauh</option>
      <option value="terbaru" @selected(request('sort') === 'terbaru')>Urutkan: Order Terbaru</option>
      <option value="terlama" @selected(request('sort') === 'terlama')>Urutkan: Order Terlama</option>
      <option value="status" @selected(request('sort') === 'status')>Urutkan: Status</option>
    </select>

    <button type="submit" class="px-4 py-2 rounded-xl bg-[#1d8ff2] hover:bg-[#167bd4] text-xs sm:text-sm font-semibold text-white transition">
      Terapkan Filter
    </button>
  </form>

  <!-- Tabel Penugasan & Status Order -->
  <div class="glass-card rounded-2xl border border-white/10 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs sm:text-sm">
        <thead class="bg-white/5 border-b border-white/10 text-[11px] uppercase tracking-wider text-white/60">
          <tr>
            <th class="px-4 py-3.5">Order &amp; Klien</th>
            <th class="px-4 py-3.5">Layanan &amp; Deadline</th>
            <th class="px-4 py-3.5">Status &amp; Tahap</th>
            <th class="px-4 py-3.5">Penugasan / Alihkan Desainer</th>
            <th class="px-4 py-3.5">Perbarui Status &amp; Tahap</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
          @forelse($orders as $order)
            <tr class="hover:bg-white/[0.03] transition align-top">
              <td class="px-4 py-4 space-y-1">
                <div class="font-semibold text-sky-200">{{ $order->kode_order }}</div>
                <div class="font-medium text-white">{{ $order->judul }}</div>
                <div class="text-xs text-white/60">Klien: {{ $order->klien?->nama ?? '—' }}</div>
              </td>

              <td class="px-4 py-4 space-y-1">
                <div class="text-white/90">{{ $order->layanan?->nama_layanan ?? '—' }}</div>
                <div class="text-xs {{ $order->isOverdue() ? 'text-rose-300 font-semibold' : 'text-white/65' }}">
                  Deadline: {{ $order->deadline?->translatedFormat('d M Y') ?? '—' }}
                  @if($order->isOverdue())
                    <span class="ml-1 px-1.5 py-0.5 rounded bg-rose-500/20 border border-rose-400/30 text-[10px]">Terlambat</span>
                  @endif
                </div>
                @if($order->link_preview)
                  <div>
                    <a href="{{ $order->link_preview }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] text-indigo-300 hover:underline">
                      <i data-lucide="eye" class="w-3 h-3"></i> Lihat Pratinjau
                    </a>
                  </div>
                @endif
                @if($order->link_hasil)
                  <a href="{{ $order->link_hasil }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] text-sky-300 hover:underline">
                    <i data-lucide="external-link" class="w-3 h-3"></i> Lihat Link Hasil
                  </a>
                @endif
              </td>

              <td class="px-4 py-4 space-y-2">
                <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $statusBadge[$order->status] ?? 'bg-white/10 text-white border-white/20' }}">
                  {{ \App\Models\Order::STATUS_LABELS[$order->status] ?? $order->status }}
                </span>
                <div class="text-xs text-white/70">
                  Tahap: <span class="font-medium text-white">{{ \App\Models\Order::TAHAP_LABELS[$order->tahap] ?? 'Belum dimulai' }}</span>
                </div>
                <div class="text-xs text-white/65">
                  Desainer: <span class="font-medium text-white">{{ $order->desainer?->name ?? 'Belum ditugaskan' }}</span>
                </div>
              </td>

              <!-- Form Penugasan / Pengalihan Desainer -->
              <td class="px-4 py-4 min-w-[230px]">
                @if($order->status === \App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN)
                  <span class="text-xs text-white/45 italic">Menunggu verifikasi pembayaran</span>
                @elseif($order->status === \App\Models\Order::STATUS_SELESAI)
                  <span class="text-xs text-emerald-300/80">Selesai ({{ $order->desainer?->name ?? '—' }})</span>
                @else
                  <form method="POST" action="{{ route('assignments.assign', $order) }}" class="flex flex-col gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="desainer_id" class="{{ $sel }} w-full text-xs" required>
                      <option value="">-- Pilih Desainer --</option>
                      @foreach($desainers as $d)
                        <option value="{{ $d->id }}" @selected($order->desainer_id === $d->id)>
                          {{ $d->name }}
                        </option>
                      @endforeach
                    </select>
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">
                      {{ $order->desainer_id ? 'Alihkan Desainer' : 'Tugaskan' }}
                    </button>
                  </form>
                @endif
              </td>

              <!-- Form Update Status & Tahap -->
              <td class="px-4 py-4 min-w-[230px]">
                <form method="POST" action="{{ route('assignments.status', $order) }}" class="flex flex-col gap-2">
                  @csrf
                  @method('PATCH')
                  <select name="status" class="{{ $sel }} w-full text-xs" required>
                    @foreach(\App\Models\Order::STATUS_LABELS as $key => $label)
                      <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                    @endforeach
                  </select>
                  <select name="tahap" class="{{ $sel }} w-full text-xs">
                    <option value="">-- Tahap (Opsional) --</option>
                    @foreach(\App\Models\Order::TAHAP_LABELS as $key => $label)
                      <option value="{{ $key }}" @selected($order->tahap === $key)>{{ $label }}</option>
                    @endforeach
                  </select>
                  <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#1d8ff2]/85 hover:bg-[#1d8ff2] text-white text-xs font-semibold transition">
                    Simpan Status
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-5 py-10 text-center text-white/55">Belum ada order yang sesuai dengan filter.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="text-xs">{{ $orders->links() }}</div>
</div>
@endsection
