@extends('layouts.app')

@section('title', 'Tugas Saya — Envy Studio')

@section('content')
@php
  $inp = 'rounded-xl bg-white/5 border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-white placeholder-white/40 focus:outline-none focus:border-sky-400';
  $sel = 'rounded-xl bg-[#071126] border border-white/15 px-3 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-sky-400';
  $statusBadge = [
    'antrian' => 'bg-amber-500/20 text-amber-200 border-amber-400/35',
    'dikerjakan' => 'bg-sky-500/20 text-sky-200 border-sky-400/35',
    'revisi' => 'bg-rose-500/20 text-rose-200 border-rose-400/35',
    'selesai' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/35',
  ];
@endphp

<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.02em] text-white">Tugas Saya</h1>
      <p class="text-sm text-white/65 mt-1">Daftar order yang ditugaskan kepada Anda beserta brief, referensi, deadline, dan pembaruan progres.</p>
    </div>
    @if(request()->hasAny(['q', 'status', 'tahap', 'layanan_id', 'bulan', 'sort']))
      <a href="{{ route('desainer.tasks') }}" class="self-start px-4 py-2 rounded-full glass-pill text-xs font-semibold text-white/80 hover:text-white transition">
        Reset Filter
      </a>
    @endif
  </div>

  @if($errors->any())
    <div class="rounded-2xl bg-rose-500/15 border border-rose-400/35 px-4 py-3 text-xs sm:text-sm text-rose-200 flex items-center gap-2.5">
      <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
      <span>{{ $errors->first() }}</span>
    </div>
  @endif

  <!-- Ringkasan Tugas Desainer -->
  <div class="glass-card rounded-2xl border border-white/12 grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/10">
    <div class="p-5">
      <div class="text-xs text-white/55">Total Tugas</div>
      <div class="text-2xl sm:text-3xl font-semibold text-white mt-1.5 tabular-nums">{{ $ringkasan['total'] }}</div>
    </div>
    <div class="p-5">
      <div class="text-xs text-white/55">Sedang Dikerjakan</div>
      <div class="text-2xl sm:text-3xl font-semibold text-sky-300 mt-1.5 tabular-nums">{{ $ringkasan['dikerjakan'] }}</div>
    </div>
    <div class="p-5">
      <div class="text-xs text-white/55">Perlu Revisi</div>
      <div class="text-2xl sm:text-3xl font-semibold text-rose-300 mt-1.5 tabular-nums">{{ $ringkasan['revisi'] }}</div>
    </div>
    <div class="p-5">
      <div class="text-xs text-white/55">Selesai</div>
      <div class="text-2xl sm:text-3xl font-semibold text-emerald-300 mt-1.5 tabular-nums">{{ $ringkasan['selesai'] }}</div>
    </div>
  </div>

  <!-- Filter & Pencarian Tugas -->
  <form method="GET" action="{{ route('desainer.tasks') }}" class="glass-card rounded-2xl p-4 border border-white/10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode, judul, atau klien..." class="{{ $inp }}">

    <select name="status" class="{{ $sel }}">
      <option value="">Semua Status</option>
      @foreach(['antrian' => 'Antrian', 'dikerjakan' => 'Dikerjakan', 'revisi' => 'Revisi', 'selesai' => 'Selesai'] as $key => $label)
        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
      @endforeach
    </select>

    <select name="tahap" class="{{ $sel }}">
      <option value="">Semua Tahap</option>
      @foreach(\App\Models\Order::TAHAP_LABELS as $key => $label)
        <option value="{{ $key }}" @selected(request('tahap') === $key)>{{ $label }}</option>
      @endforeach
    </select>

    <select name="layanan_id" class="{{ $sel }}">
      <option value="">Semua Layanan</option>
      @foreach($services as $s)
        <option value="{{ $s->id }}" @selected((string) request('layanan_id') === (string) $s->id)>{{ $s->nama_layanan }}</option>
      @endforeach
    </select>

    <div class="flex gap-2">
      <select name="sort" class="flex-1 {{ $sel }}">
        <option value="deadline_asc" @selected(request('sort', 'deadline_asc') === 'deadline_asc')>Deadline Terdekat</option>
        <option value="deadline_desc" @selected(request('sort') === 'deadline_desc')>Deadline Terjauh</option>
        <option value="terbaru" @selected(request('sort') === 'terbaru')>Order Terbaru</option>
      </select>
      <button type="submit" class="px-4 py-2 rounded-xl bg-[#1d8ff2] hover:bg-[#167bd4] text-xs font-semibold text-white transition">
        Filter
      </button>
    </div>
  </form>

  <!-- Daftar Kartu Tugas Desainer -->
  <div class="space-y-4">
    @forelse($orders as $order)
      <div class="glass-card rounded-2xl border border-white/12 p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Detail Brief, Referensi, & Deadline -->
        <div class="lg:col-span-2 space-y-3">
          <div class="flex flex-wrap items-center gap-2.5">
            <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-sky-200 text-xs font-semibold">{{ $order->kode_order }}</span>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusBadge[$order->status] ?? 'bg-white/10 text-white border-white/20' }}">
              {{ \App\Models\Order::STATUS_LABELS[$order->status] ?? $order->status }}
            </span>
            @if($order->tahap)
              <span class="px-2.5 py-0.5 rounded-full bg-indigo-500/20 border border-indigo-400/35 text-indigo-200 text-xs font-medium">
                Tahap: {{ \App\Models\Order::TAHAP_LABELS[$order->tahap] ?? $order->tahap }}
              </span>
            @endif
            <span class="text-xs {{ $order->isOverdue() ? 'text-rose-300 font-semibold' : 'text-white/65' }}">
              Deadline: {{ $order->deadline?->translatedFormat('d M Y') ?? '—' }}
              @if($order->isOverdue()) (Terlambat) @endif
            </span>
          </div>

          <div>
            <h2 class="text-lg sm:text-xl font-semibold text-white">{{ $order->judul }}</h2>
            @if($order->subjudul)
              <p class="text-sm text-white/70">{{ $order->subjudul }}</p>
            @endif
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs bg-white/5 rounded-2xl p-3.5 border border-white/10">
            <div>
              <div class="text-white/50">Klien</div>
              <div class="font-medium text-white mt-0.5">{{ $order->klien?->nama ?? '—' }}</div>
            </div>
            <div>
              <div class="text-white/50">Layanan</div>
              <div class="font-medium text-white mt-0.5">{{ $order->layanan?->nama_layanan ?? '—' }}</div>
            </div>
            <div>
              <div class="text-white/50">Warna / Tema</div>
              <div class="font-medium text-white mt-0.5">{{ $order->warna_tema ?: '—' }}</div>
            </div>
          </div>

          <div class="space-y-2 text-xs sm:text-sm">
            <div>
              <span class="text-white/55 font-medium">Brief / Catatan:</span>
              <p class="text-white/85 mt-0.5 whitespace-pre-line">{{ $order->catatan ?: 'Tidak ada catatan tambahan.' }}</p>
            </div>
            <div>
              <span class="text-white/55 font-medium">Referensi:</span>
              @if($order->referensi)
                @if(filter_var($order->referensi, FILTER_VALIDATE_URL))
                  <a href="{{ $order->referensi }}" target="_blank" rel="noopener noreferrer" class="text-sky-300 hover:underline break-all ml-1">
                    {{ $order->referensi }}
                  </a>
                @else
                  <p class="text-white/85 mt-0.5 whitespace-pre-line">{{ $order->referensi }}</p>
                @endif
              @else
                <span class="text-white/45 ml-1">Tidak ada referensi.</span>
              @endif
            </div>
            @if($order->link_preview)
              <div>
                <span class="text-white/55 font-medium">Link Pratinjau Klien:</span>
                <a href="{{ $order->link_preview }}" target="_blank" rel="noopener noreferrer" class="text-sky-300 hover:underline break-all ml-1">
                  {{ $order->link_preview }}
                </a>
              </div>
            @endif
          </div>
        </div>

        <!-- Form Update Tahap & Status -->
        <div class="bg-white/5 rounded-2xl p-4 border border-white/10 flex flex-col justify-between">
          <form method="POST" action="{{ route('desainer.tasks.progress', $order) }}" class="space-y-3">
            @csrf
            @method('PATCH')
            <div class="text-xs uppercase tracking-wider text-sky-300 font-semibold">Perbarui Progres</div>

            <div>
              <label class="block text-xs text-white/65 mb-1">Status Order</label>
              <select name="status" class="{{ $sel }} w-full text-xs" required>
                @foreach(['antrian' => 'Antrian', 'dikerjakan' => 'Dikerjakan', 'revisi' => 'Revisi', 'selesai' => 'Selesai'] as $key => $label)
                  <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            <div>
              <label class="block text-xs text-white/65 mb-1">Tahap Pengerjaan</label>
              <select name="tahap" class="{{ $sel }} w-full text-xs">
                <option value="">-- Pilih Tahap --</option>
                @foreach(\App\Models\Order::TAHAP_LABELS as $key => $label)
                  <option value="{{ $key }}" @selected($order->tahap === $key)>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            <div>
              <label class="block text-xs text-white/65 mb-1">Link Pratinjau (Tahap Sketsa / Finishing)</label>
              <input type="url" name="link_preview" value="{{ $order->link_preview }}" placeholder="https://drive.google.com/... atau tautan gambar"
                @disabled($order->status === \App\Models\Order::STATUS_SELESAI || $order->tahap === \App\Models\Order::TAHAP_FINAL_FILE)
                class="{{ $inp }} w-full text-xs disabled:opacity-50 disabled:cursor-not-allowed">
              <p class="text-[10px] text-white/45 mt-1">
                @if($order->status === \App\Models\Order::STATUS_SELESAI || $order->tahap === \App\Models\Order::TAHAP_FINAL_FILE)
                  Tautan pratinjau aktif diisi pada tahap Sketsa dan Finishing.
                @else
                  Ditampilkan ke klien di Track Order agar dapat meninjau progres sebelum memberi revisi.
                @endif
              </p>
            </div>

            <div>
              <label class="block text-xs text-white/65 mb-1">Link Hasil (Wajib saat status Selesai)</label>
              <input type="url" name="link_hasil" value="{{ $order->link_hasil }}" placeholder="https://drive.google.com/..." class="{{ $inp }} w-full text-xs">
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs font-semibold transition">
              Simpan Progres
            </button>
          </form>

          <p class="text-[11px] text-white/45 mt-3 leading-relaxed">
            Aturan: Tahap berjalan berurutan (Sketsa → Finishing → Final File). Status Selesai hanya aktif saat tahap sudah Final File.
          </p>
        </div>
      </div>
    @empty
      <div class="glass-card rounded-2xl p-10 border border-white/10 text-center text-white/55 text-sm">
        Belum ada tugas yang ditugaskan kepada Anda.
      </div>
    @endforelse
  </div>

  <div class="text-xs">{{ $orders->links() }}</div>
</div>
@endsection
