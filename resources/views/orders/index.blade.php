@extends('layouts.app')

@section('title', 'Data Order — Envy Studio')

@section('content')
@php
  $statusBadge = [
    'menunggu_pembayaran' => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
    'antrian' => 'bg-sky-500/15 text-sky-300 border-sky-400/30',
    'dikerjakan' => 'bg-indigo-500/15 text-indigo-300 border-indigo-400/30',
    'revisi' => 'bg-rose-500/15 text-rose-300 border-rose-400/30',
    'selesai' => 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30',
  ];
@endphp

<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <span class="inline-block px-3 py-1 rounded-full glass-pill text-[11px] text-sky-300 mb-2">Peran 2 · Data Order &amp; Klien (KF-03, KF-04, KF-05)</span>
      <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight">Daftar Order &amp; Data Klien</h1>
      <p class="text-sm text-white/65 mt-1">Kelola order masuk beserta informasi klien, brief terstruktur, dan riwayat order tiap klien.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5 self-start">
      <a href="{{ route('clients.index') }}" class="px-4 py-2.5 rounded-full glass-pill text-white/85 hover:text-white hover:bg-white/15 text-xs sm:text-sm font-medium transition inline-flex items-center gap-2">
        <i data-lucide="users" class="w-4 h-4"></i>
        <span>Kelola Klien</span>
      </a>
      <a href="{{ route('orders.create') }}" class="px-5 py-2.5 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs sm:text-sm font-semibold transition shadow-lg shadow-blue-500/20 inline-flex items-center gap-2">
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span>Order Manual</span>
      </a>
    </div>
  </div>

  <!-- Ringkasan Cepat -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="glass-card rounded-2xl p-4 border border-white/10">
      <div class="text-xs text-white/60">Total Order</div>
      <div class="text-2xl font-bold text-white mt-1">{{ $summary['total'] }}</div>
    </div>
    <div class="glass-card rounded-2xl p-4 border border-white/10">
      <div class="text-xs text-white/60">Menunggu Pembayaran</div>
      <div class="text-2xl font-bold text-amber-300 mt-1">{{ $summary['menunggu_pembayaran'] }}</div>
    </div>
    <div class="glass-card rounded-2xl p-4 border border-white/10">
      <div class="text-xs text-white/60">Dalam Proses</div>
      <div class="text-2xl font-bold text-sky-300 mt-1">{{ $summary['aktif'] }}</div>
    </div>
    <div class="glass-card rounded-2xl p-4 border border-white/10">
      <div class="text-xs text-white/60">Selesai</div>
      <div class="text-2xl font-bold text-emerald-300 mt-1">{{ $summary['selesai'] }}</div>
    </div>
  </div>

  <!-- Filter & Pencarian -->
  <form method="GET" action="{{ route('orders.index') }}" class="glass-card rounded-2xl p-4 border border-white/10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari Order ID, judul, atau klien..."
      class="lg:col-span-2 rounded-xl bg-white/5 border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-white placeholder-white/40 focus:outline-none focus:border-sky-400" />

    <select name="status" class="rounded-xl bg-[#0a1328] border border-white/15 px-3 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-sky-400">
      <option value="">Semua Status</option>
      @foreach($statuses as $key => $label)
        <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
      @endforeach
    </select>

    <select name="layanan_id" class="rounded-xl bg-[#0a1328] border border-white/15 px-3 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-sky-400">
      <option value="">Semua Layanan</option>
      @foreach($services as $svc)
        <option value="{{ $svc->id }}" @selected((string)($filters['layanan_id'] ?? '') === (string)$svc->id)>{{ $svc->nama_layanan }}</option>
      @endforeach
    </select>

    <div class="flex gap-2">
      <select name="sort" class="flex-1 rounded-xl bg-[#0a1328] border border-white/15 px-3 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-sky-400">
        <option value="terbaru" @selected(($filters['sort'] ?? 'terbaru') === 'terbaru')>Terbaru</option>
        <option value="deadline" @selected(($filters['sort'] ?? '') === 'deadline')>Deadline Terdekat</option>
        <option value="terlama" @selected(($filters['sort'] ?? '') === 'terlama')>Terlama</option>
      </select>
      <button type="submit" class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-semibold text-white transition">Filter</button>
    </div>
  </form>

  <!-- Tabel Order -->
  <div class="glass-card rounded-3xl border border-white/10 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs sm:text-sm">
        <thead class="bg-white/5 border-b border-white/10 text-[11px] uppercase tracking-wider text-white/60">
          <tr>
            <th class="px-5 py-3.5">Order ID</th>
            <th class="px-5 py-3.5">Klien (Klik untuk Riwayat)</th>
            <th class="px-5 py-3.5">Layanan &amp; Brief</th>
            <th class="px-5 py-3.5">Harga</th>
            <th class="px-5 py-3.5">Deadline</th>
            <th class="px-5 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
          @forelse($orders as $order)
            <tr class="hover:bg-white/[0.03] transition">
              <td class="px-5 py-4 align-top">
                <a href="{{ route('orders.show', $order) }}" class="font-mono font-semibold text-sky-300 hover:underline">{{ $order->kode_order }}</a>
                <div class="text-[11px] text-white/45 mt-0.5">{{ $order->dibuat_oleh ? 'Manual Owner' : 'Form Publik' }}</div>
              </td>
              <td class="px-5 py-4 align-top">
                <a href="{{ route('clients.show', $order->klien_id) }}" class="font-medium text-white hover:text-sky-300 transition">{{ $order->klien?->nama ?? '—' }}</a>
                <div class="text-xs text-white/55 font-mono">{{ $order->klien?->nomor_whatsapp }}</div>
              </td>
              <td class="px-5 py-4 align-top max-w-xs">
                <div class="font-semibold text-white">{{ $order->judul }}</div>
                <div class="text-xs text-sky-300/90 mt-0.5">{{ $order->layanan?->nama_layanan ?? '—' }}</div>
                @if($order->warna_tema)
                  <div class="text-[11px] text-white/50 mt-0.5">Tema: {{ $order->warna_tema }}</div>
                @endif
              </td>
              <td class="px-5 py-4 align-top text-xs whitespace-nowrap">
                <div class="font-semibold text-white">Rp {{ number_format((float) ($order->harga_final ?? $order->harga_standar ?? 0), 0, ',', '.') }}</div>
                @if($order->harga_final !== null && $order->harga_standar !== null && (float)$order->harga_final !== (float)$order->harga_standar)
                  <div class="text-[11px] text-white/45 line-through">Rp {{ number_format((float) $order->harga_standar, 0, ',', '.') }}</div>
                @elseif($order->harga_final === null)
                  <div class="text-[11px] text-amber-300/80">Harga standar</div>
                @endif
              </td>
              <td class="px-5 py-4 align-top text-xs whitespace-nowrap">
                <span class="{{ $order->isOverdue() ? 'text-rose-300 font-semibold' : 'text-white/80' }}">{{ $order->deadline?->format('d M Y') ?? '—' }}</span>
                @if($order->isOverdue())
                  <div class="text-[11px] text-rose-400">Terlambat</div>
                @endif
              </td>
              <td class="px-5 py-4 align-top">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium border {{ $statusBadge[$order->status] ?? 'bg-white/10 text-white/75 border-white/20' }}">
                  {{ \App\Models\Order::STATUS_LABELS[$order->status] ?? $order->status }}
                </span>
                @if($order->tahap)
                  <div class="text-[11px] text-white/55 mt-1">Tahap: {{ \App\Models\Order::TAHAP_LABELS[$order->tahap] ?? $order->tahap }}</div>
                @endif
              </td>
              <td class="px-5 py-4 align-top text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ route('orders.show', $order) }}" class="px-3 py-1.5 rounded-full glass-pill text-xs text-white/85 hover:text-white hover:bg-white/15 transition">Detail</a>
                  <a href="{{ route('orders.edit', $order) }}" class="px-3 py-1.5 rounded-full glass-pill text-xs text-sky-300 hover:bg-white/15 transition">Edit</a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-5 py-10 text-center text-sm text-white/55">Belum ada data order yang sesuai filter.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($orders->hasPages())
    <div class="pt-2">{{ $orders->links() }}</div>
  @endif
</div>
@endsection