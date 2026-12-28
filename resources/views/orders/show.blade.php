@extends('layouts.app')

@section('title', "Detail Order {$order->kode_order} — Envy Studio")

@section('content')
@php
  $statusBadge = [
    'menunggu_pembayaran' => 'bg-amber-500/15 text-amber-300 border-amber-400/30',
    'antrian' => 'bg-sky-500/15 text-sky-300 border-sky-400/30',
    'dikerjakan' => 'bg-indigo-500/15 text-indigo-300 border-indigo-400/30',
    'revisi' => 'bg-rose-500/15 text-rose-300 border-rose-400/30',
    'selesai' => 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30',
  ];
  $canDelete = $order->status === \App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN
    && (!$order->pembayaran || $order->pembayaran->status === 'belum_bayar');
@endphp

<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <div class="flex flex-wrap items-center gap-2 mb-2">
        <span class="px-3 py-1 rounded-full glass-pill text-xs font-mono font-semibold text-sky-300">{{ $order->kode_order }}</span>
        <span class="px-3 py-1 rounded-full text-xs font-medium border {{ $statusBadge[$order->status] ?? 'bg-white/10 text-white border-white/20' }}">
          {{ \App\Models\Order::STATUS_LABELS[$order->status] ?? $order->status }}
        </span>
        @if($order->tahap)
          <span class="px-3 py-1 rounded-full glass-pill text-xs text-white/80">Tahap: {{ \App\Models\Order::TAHAP_LABELS[$order->tahap] ?? $order->tahap }}</span>
        @endif
      </div>
      <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.02em]">{{ $order->judul }}</h1>
      @if($order->subjudul)
        <p class="text-sm text-white/65 mt-1">{{ $order->subjudul }}</p>
      @endif
    </div>

    <div class="flex flex-wrap items-center gap-2 self-start">
      <a href="{{ route('orders.edit', $order) }}" class="px-4 py-2 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs font-semibold transition">Edit Brief &amp; Harga</a>
      @if($canDelete)
        <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Hapus order {{ $order->kode_order }}?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="px-4 py-2 rounded-full bg-rose-500/20 border border-rose-400/40 text-rose-200 hover:bg-rose-500/35 text-xs font-medium transition">Hapus</button>
        </form>
      @endif
      <a href="{{ route('orders.index') }}" class="px-4 py-2 rounded-full glass-pill text-xs font-medium text-white/80 hover:text-white transition">← Daftar Order</a>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
      <div class="glass-card rounded-2xl p-6 sm:p-7 border border-white/15 space-y-5">
        <div class="flex items-center justify-between border-b border-white/10 pb-3">
          <h2 class="text-base font-semibold text-white">Brief Terstruktur</h2>
          <span class="text-xs text-white/50">Dibuat {{ $order->created_at?->format('d M Y H:i') }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
          <div class="rounded-2xl bg-white/5 p-4">
            <div class="text-xs text-white/50">Layanan</div>
            <div class="font-semibold text-white mt-1">{{ $order->layanan?->nama_layanan ?? '—' }}</div>
          </div>
          <div class="rounded-2xl bg-white/5 p-4">
            <div class="text-xs text-white/50">Deadline</div>
            <div class="font-semibold mt-1 {{ $order->isOverdue() ? 'text-rose-300' : 'text-white' }}">
              {{ $order->deadline?->format('d M Y') ?? '—' }}
              @if($order->isOverdue()) <span class="text-xs font-normal text-rose-400">(Terlambat)</span> @endif
            </div>
          </div>
          <div class="rounded-2xl bg-white/5 p-4">
            <div class="text-xs text-white/50">Warna Tema</div>
            <div class="font-medium text-white mt-1">{{ $order->warna_tema ?: 'Tidak ditentukan' }}</div>
          </div>
          <div class="rounded-2xl bg-white/5 p-4">
            <div class="text-xs text-white/50">Desainer Ditugaskan</div>
            <div class="font-medium text-white mt-1">{{ $order->desainer?->name ?? 'Belum ditugaskan' }}</div>
          </div>
        </div>

        <div class="rounded-2xl bg-white/5 p-4 space-y-1.5">
          <div class="text-xs text-white/50">Tautan Referensi</div>
          @if($order->referensi)
            <a href="{{ $order->referensi }}" target="_blank" rel="noopener noreferrer" class="text-sm text-sky-300 hover:underline break-all inline-flex items-center gap-1.5">
              <span>{{ $order->referensi }}</span>
              <i data-lucide="external-link" class="w-3.5 h-3.5 shrink-0"></i>
            </a>
          @else
            <div class="text-sm text-white/55">Tidak ada tautan referensi.</div>
          @endif
        </div>

        <div class="rounded-2xl bg-white/5 p-4 space-y-1.5">
          <div class="text-xs text-white/50">Catatan Konsep</div>
          <p class="text-sm text-white/85 whitespace-pre-line leading-relaxed">{{ $order->catatan ?: 'Tidak ada catatan tambahan.' }}</p>
        </div>

        @if($order->link_preview)
          <div class="rounded-2xl bg-sky-500/10 border border-sky-400/30 p-4 space-y-1.5">
            <div class="text-xs text-sky-300 font-semibold">Tautan Pratinjau Progres Desain</div>
            <a href="{{ $order->link_preview }}" target="_blank" rel="noopener noreferrer" class="text-sm text-sky-200 hover:underline break-all inline-flex items-center gap-1.5">
              <span>{{ $order->link_preview }}</span>
              <i data-lucide="external-link" class="w-3.5 h-3.5 shrink-0"></i>
            </a>
          </div>
        @endif

        @if($order->link_hasil)
          <div class="rounded-2xl bg-emerald-500/10 border border-emerald-400/30 p-4 space-y-1.5">
            <div class="text-xs text-emerald-300 font-semibold">Tautan Hasil Desain</div>
            <a href="{{ $order->link_hasil }}" target="_blank" rel="noopener noreferrer" class="text-sm text-emerald-200 hover:underline break-all inline-flex items-center gap-1.5">
              <span>{{ $order->link_hasil }}</span>
              <i data-lucide="external-link" class="w-3.5 h-3.5 shrink-0"></i>
            </a>
          </div>
        @endif
      </div>

      <div class="glass-card rounded-2xl p-6 sm:p-7 border border-white/15 space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-base font-semibold text-white">Riwayat Revisi ({{ $order->revisi->count() }})</h2>
          <a href="{{ route('owner.revisions') }}" class="text-xs text-sky-300 hover:underline">Kelola Revisi →</a>
        </div>
        @if($order->revisi->isEmpty())
          <p class="text-sm text-white/55">Belum ada pengajuan revisi untuk order ini.</p>
        @else
          <div class="space-y-3">
            @foreach($order->revisi as $rev)
              <div class="rounded-2xl bg-white/5 border border-white/10 p-4 space-y-2 text-xs sm:text-sm">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <span class="px-2.5 py-0.5 rounded-full glass-pill text-[11px] text-white/80">Tahap: {{ \App\Models\Order::TAHAP_LABELS[$rev->tahap_saat_ini] ?? $rev->tahap_saat_ini }}</span>
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium {{ $rev->keputusan === 'diterima' ? 'bg-emerald-500/15 text-emerald-300' : ($rev->keputusan === 'ditolak' ? 'bg-rose-500/15 text-rose-300' : 'bg-amber-500/15 text-amber-300') }}">
                    {{ ucfirst($rev->keputusan) }}
                  </span>
                </div>
                <p class="text-white/90">{{ $rev->isi_revisi }}</p>
                @if($rev->catatan_owner)
                  <div class="text-xs text-white/60">Catatan Owner: {{ $rev->catatan_owner }}</div>
                @endif
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>

    <div class="space-y-6">
      <div class="glass-card rounded-2xl p-6 border border-white/15 space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-base font-semibold text-white">Data Klien</h2>
          @if($order->klien)
            <a href="{{ route('clients.show', $order->klien) }}" class="text-xs text-sky-300 hover:underline">Riwayat Order →</a>
          @endif
        </div>
        @if($order->klien)
          <div class="space-y-2 text-sm">
            <div><div class="text-xs text-white/50">Nama</div><div class="font-semibold text-white">{{ $order->klien->nama }}</div></div>
            <div><div class="text-xs text-white/50">Nomor WhatsApp</div><div class="font-mono text-sky-300">{{ $order->klien->nomor_whatsapp }}</div></div>
            @if($order->klien->email)
              <div><div class="text-xs text-white/50">Email</div><div class="text-white/85">{{ $order->klien->email }}</div></div>
            @endif
            <div class="pt-2 border-t border-white/10 text-xs text-white/60">Total {{ $order->klien->orders->count() }} order tercatat untuk klien ini.</div>
          </div>
          <div class="pt-2">
            <a href="{{ route('orders.create', ['klien_id' => $order->klien_id]) }}" class="block w-full text-center px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 text-xs font-medium text-white transition">+ Buat Order Repeat</a>
          </div>
        @endif
      </div>

      <div class="glass-card rounded-2xl p-6 border border-white/15 space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-base font-semibold text-white">Harga &amp; Pembayaran</h2>
          @if($order->pembayaran)
            <a href="{{ route('payments.show', $order->pembayaran) }}" class="text-xs text-sky-300 hover:underline">Detail Bayar →</a>
          @endif
        </div>
        <div class="space-y-3 text-sm">
          <div class="flex justify-between"><span class="text-white/60">Harga Standar</span><span class="font-medium text-white">Rp {{ number_format((float) ($order->harga_standar ?? 0), 0, ',', '.') }}</span></div>
          <div class="flex justify-between"><span class="text-white/60">Harga Final</span><span class="font-semibold text-sky-300">{{ $order->harga_final !== null ? 'Rp ' . number_format((float) $order->harga_final, 0, ',', '.') : 'Belum ditetapkan' }}</span></div>
          @if($order->pembayaran)
            <div class="pt-3 border-t border-white/10 flex justify-between items-center"><span class="text-white/60 text-xs">Status Bayar</span><span class="px-2.5 py-0.5 rounded-full glass-pill text-xs text-white">{{ $order->pembayaran->status_label }}</span></div>
            <div class="flex justify-between text-xs"><span class="text-white/60">Nominal Diterima</span><span class="text-emerald-300 font-medium">Rp {{ number_format((float) $order->pembayaran->nominal_diterima, 0, ',', '.') }}</span></div>
          @endif
        </div>
        <div class="pt-2 flex flex-col gap-2">
          @if(Route::has('payments.create') && $order->status === \App\Models\Order::STATUS_MENUNGGU_PEMBAYARAN)
            <a href="{{ route('payments.create', ['order_id' => $order->id]) }}" class="block w-full text-center px-4 py-2 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-xs font-semibold text-white transition">
              Catat Pembayaran Order Ini
            </a>
          @endif
          <a href="{{ route('assignments.index', ['q' => $order->kode_order]) }}" class="block w-full text-center px-4 py-2 rounded-full glass-pill text-xs font-medium text-white/85 hover:text-white hover:bg-white/15 transition">
            Buka di Penugasan Desainer
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection