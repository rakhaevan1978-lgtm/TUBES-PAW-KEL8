@extends('layouts.app')

@section('title', "Riwayat Order {$client->nama} — Envy Studio")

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
      <span class="inline-block px-3 py-1 rounded-full glass-pill text-[11px] text-sky-300 mb-2">Profil &amp; Riwayat Order Klien</span>
      <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.02em]">{{ $client->nama }}</h1>
      <p class="text-sm text-white/65 mt-1 font-mono">{{ $client->nomor_whatsapp }} @if($client->email) · {{ $client->email }} @endif</p>
    </div>

    <div class="flex flex-wrap items-center gap-2 self-start">
      @if(Route::has('orders.create'))
        <a href="{{ route('orders.create', ['klien_id' => $client->id]) }}" class="px-4 py-2 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs font-semibold transition">
          + Buat Order Repeat
        </a>
      @endif
      <a href="{{ route('clients.edit', $client) }}" class="px-4 py-2 rounded-full glass-pill text-xs font-medium text-sky-300 hover:bg-white/15 transition">
        Edit Klien
      </a>
      <a href="{{ route('clients.index') }}" class="px-4 py-2 rounded-full glass-pill text-xs font-medium text-white/80 hover:text-white transition">
        ← Data Klien
      </a>
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="glass-card rounded-2xl p-5 border border-white/10">
      <div class="text-xs text-white/55">Total Order</div>
      <div class="text-2xl font-bold text-white mt-1">{{ $orders->count() }}</div>
    </div>
    <div class="glass-card rounded-2xl p-5 border border-white/10">
      <div class="text-xs text-white/55">Estimasi Total Nilai Order</div>
      <div class="text-2xl font-bold text-sky-300 mt-1">Rp {{ number_format((float) $totalNilai, 0, ',', '.') }}</div>
    </div>
    <div class="glass-card rounded-2xl p-5 border border-white/10">
      <div class="text-xs text-white/55">Catatan Klien</div>
      <div class="text-sm text-white/85 mt-1">{{ $client->catatan ?: 'Tidak ada catatan' }}</div>
    </div>
  </div>

  <div class="glass-card rounded-2xl border border-white/10 overflow-hidden">
    <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
      <h2 class="text-base font-semibold text-white">Riwayat Order Klien</h2>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs sm:text-sm">
        <thead class="bg-white/5 border-b border-white/10 text-[11px] uppercase tracking-wider text-white/60">
          <tr>
            <th class="px-5 py-3.5">Order ID</th>
            <th class="px-5 py-3.5">Layanan &amp; Judul</th>
            <th class="px-5 py-3.5">Desainer</th>
            <th class="px-5 py-3.5">Harga</th>
            <th class="px-5 py-3.5">Deadline</th>
            <th class="px-5 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
          @forelse($orders as $order)
            <tr class="hover:bg-white/[0.03] transition">
              <td class="px-5 py-4 font-mono font-semibold text-sky-300">
                @if(Route::has('orders.show'))
                  <a href="{{ route('orders.show', $order) }}" class="hover:underline">{{ $order->kode_order }}</a>
                @else
                  {{ $order->kode_order }}
                @endif
              </td>
              <td class="px-5 py-4">
                <div class="font-medium text-white">{{ $order->judul }}</div>
                <div class="text-xs text-white/55">{{ $order->layanan?->nama_layanan }}</div>
              </td>
              <td class="px-5 py-4 text-xs text-white/80">{{ $order->desainer?->name ?? 'Belum ditugaskan' }}</td>
              <td class="px-5 py-4 text-xs font-semibold text-white">
                Rp {{ number_format((float) ($order->harga_final ?? $order->harga_standar ?? 0), 0, ',', '.') }}
              </td>
              <td class="px-5 py-4 text-xs text-white/75">{{ $order->deadline?->format('d M Y') }}</td>
              <td class="px-5 py-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium border {{ $statusBadge[$order->status] ?? 'bg-white/10 text-white border-white/20' }}">
                  {{ \App\Models\Order::STATUS_LABELS[$order->status] ?? $order->status }}
                </span>
              </td>
              <td class="px-5 py-4 text-right">
                @if(Route::has('orders.show'))
                  <a href="{{ route('orders.show', $order) }}" class="px-3 py-1.5 rounded-full glass-pill text-xs text-white/85 hover:bg-white/15 transition">Detail</a>
                @else
                  <span class="text-xs text-white/40">—</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-5 py-10 text-center text-sm text-white/55">Klien ini belum memiliki riwayat order.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection