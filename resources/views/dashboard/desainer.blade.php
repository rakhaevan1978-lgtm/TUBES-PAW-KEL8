@extends('layouts.app')

@section('title', 'Dashboard Desainer — Envy Studio')

@section('content')
@php
  $formatTanggal = fn ($tanggal) => $tanggal ? \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d M') : '—';
  $labelStatus = [
    'dikerjakan' => ['Dikerjakan', 'bg-sky-500/20 text-sky-200 border-sky-400/35'],
    'revisi' => ['Revisi', 'bg-violet-500/20 text-violet-200 border-violet-400/35'],
    'selesai' => ['Selesai', 'bg-emerald-500/20 text-emerald-200 border-emerald-400/35'],
  ];
  $labelTahap = [
    'sketsa' => 'Sketsa',
    'finishing' => 'Finishing',
    'final_file' => 'Final file',
  ];
  $labelKeputusan = [
    'menunggu' => ['Menunggu Owner', 'bg-amber-500/20 text-amber-200 border-amber-400/35'],
    'diterima' => ['Diterima', 'bg-emerald-500/20 text-emerald-200 border-emerald-400/35'],
    'ditolak' => ['Ditolak', 'bg-rose-500/20 text-rose-200 border-rose-400/35'],
  ];
  $totalTahapAktif = max(array_sum($progresPerTahap), 1);
  $jmlSketsa = $progresPerTahap['sketsa'] ?? 0;
  $jmlFinishing = $progresPerTahap['finishing'] ?? 0;
  $jmlFinalFile = $progresPerTahap['final_file'] ?? 0;
@endphp

<div class="space-y-7">
  <!-- Header Bersih -->
  <header class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pt-1">
    <div>
      <h1 class="text-2xl sm:text-3xl font-semibold tracking-[-0.025em] text-white">Halo, {{ auth()->user()->name }}</h1>
      <p class="text-sm text-white/60 mt-1">Ringkasan tugas aktif, revisi masuk, progres tahap pengerjaan, dan deadline terdekat Anda.</p>
    </div>
    <div class="text-xs text-white/55 tabular-nums">
      {{ $hariIni->copy()->locale('id')->translatedFormat('l, d F Y') }} · WIB
    </div>
  </header>

  <!-- Strip KPI Terpadu (Tanpa Data Harga/Pembayaran) -->
  <section class="glass-card rounded-2xl border border-white/12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/10">
    <div class="p-5">
      <div class="text-xs text-white/55">Tugas aktif</div>
      <div class="text-3xl font-semibold tracking-tight mt-1.5 text-white tabular-nums">{{ $tugasAktifCount }}</div>
      <div class="text-[11px] text-white/45 mt-1 tabular-nums">
        {{ $dikerjakanCount }} dikerjakan · {{ $revisiOrderCount }} revisi
      </div>
    </div>

    <div class="p-5">
      <div class="text-xs text-white/55">Revisi masuk</div>
      <div class="text-3xl font-semibold tracking-tight mt-1.5 {{ $revisiBelumDibacaCount > 0 ? 'text-violet-200' : 'text-white' }} tabular-nums">
        {{ $revisiBelumDibacaCount }}
      </div>
      <div class="text-[11px] text-white/45 mt-1">Catatan revisi belum dibaca</div>
    </div>

    <div class="p-5">
      <div class="text-xs text-white/55">Deadline terdekat</div>
      <div class="text-2xl sm:text-3xl font-medium tracking-[-0.02em] mt-1.5 text-white tabular-nums">
        {{ $deadlineTerdekat ? $formatTanggal($deadlineTerdekat) : '—' }}
      </div>
      <div class="text-[11px] mt-1 tabular-nums">
        @if($deadlineTerdekat === null)
          <span class="text-white/45">Tidak ada tugas aktif</span>
        @elseif($selisihDeadlineTerdekat < 0)
          <span class="text-rose-300 font-medium">Terlambat {{ abs($selisihDeadlineTerdekat) }} hari</span>
        @elseif($selisihDeadlineTerdekat === 0)
          <span class="text-amber-200 font-medium">Jatuh tempo hari ini</span>
        @else
          <span class="text-white/60">H-{{ $selisihDeadlineTerdekat }} dari sekarang</span>
        @endif
      </div>
    </div>

    <div class="p-5">
      <div class="text-xs text-white/55">Selesai bulan ini</div>
      <div class="text-3xl font-semibold tracking-tight mt-1.5 text-emerald-300 tabular-nums">{{ $selesaiBulanIniCount }}</div>
      <div class="text-[11px] text-white/45 mt-1">{{ $hariIni->copy()->locale('id')->translatedFormat('F Y') }}</div>
    </div>
  </section>

  <!-- Progres per Tahap (Satu Segmented Bar Tanpa Card-in-Card) -->
  <section class="glass-card rounded-2xl border border-white/12 p-5 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-sm sm:text-base font-semibold text-white">Sebaran tahap tugas aktif</h2>
        <p class="text-xs text-white/50 mt-0.5">Proporsi order aktif pada tahap Sketsa, Finishing, dan Final File.</p>
      </div>
      <a href="{{ route('desainer.tasks') }}" class="text-xs font-medium text-sky-300 hover:text-sky-200 transition self-start sm:self-auto">
        Kelola di Tugas Saya →
      </a>
    </div>

    <div class="h-2.5 w-full rounded-full bg-white/10 overflow-hidden flex">
      @if($tugasAktifCount > 0)
        <div class="h-full bg-amber-400 transition-all duration-300" style="width: {{ round(($jmlSketsa / $totalTahapAktif) * 100, 2) }}%" title="Sketsa: {{ $jmlSketsa }}"></div>
        <div class="h-full bg-[#1d8ff2] transition-all duration-300" style="width: {{ round(($jmlFinishing / $totalTahapAktif) * 100, 2) }}%" title="Finishing: {{ $jmlFinishing }}"></div>
        <div class="h-full bg-emerald-400 transition-all duration-300" style="width: {{ round(($jmlFinalFile / $totalTahapAktif) * 100, 2) }}%" title="Final File: {{ $jmlFinalFile }}"></div>
      @endif
    </div>

    <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-white/75 tabular-nums">
      <div class="flex items-center gap-2">
        <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
        <span>Sketsa: <strong class="text-white">{{ $jmlSketsa }}</strong></span>
      </div>
      <div class="flex items-center gap-2">
        <span class="w-2.5 h-2.5 rounded-full bg-[#1d8ff2]"></span>
        <span>Finishing: <strong class="text-white">{{ $jmlFinishing }}</strong></span>
      </div>
      <div class="flex items-center gap-2">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
        <span>Final File: <strong class="text-white">{{ $jmlFinalFile }}</strong></span>
      </div>
    </div>
  </section>

  <!-- Konten Utama: Daftar Deadline Terdekat & Revisi Masuk -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <!-- Daftar 3 Deadline Terdekat -->
    <div class="lg:col-span-7 glass-card rounded-2xl border border-white/12 overflow-hidden">
      <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between gap-3">
        <div>
          <h2 class="text-sm sm:text-base font-semibold text-white">Deadline terdekat</h2>
          <p class="text-xs text-white/50 mt-0.5">3 tugas aktif dengan tenggat paling dekat.</p>
        </div>
        <a href="{{ route('desainer.tasks') }}" class="text-xs font-medium text-sky-300 hover:text-sky-200 transition shrink-0">Lihat semua →</a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="border-b border-white/10 text-[11px] uppercase tracking-wider text-white/50">
            <tr>
              <th class="px-5 py-3 font-medium">Order</th>
              <th class="px-4 py-3 font-medium">Judul & Klien</th>
              <th class="px-4 py-3 font-medium">Tahap</th>
              <th class="px-5 py-3 font-medium text-right">Deadline</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-white/10">
            @forelse($daftarDeadlineTerdekat as $order)
              @php
                [$namaStatus, $kelasStatus] = $labelStatus[$order->status] ?? [$order->status, 'bg-white/10 text-white/75 border-white/15'];
              @endphp
              <tr class="hover:bg-white/[0.03] transition {{ $order->is_terlambat ? 'bg-rose-500/[0.05]' : '' }}">
                <td class="px-5 py-3.5 whitespace-nowrap tabular-nums">
                  <div class="font-medium text-white">{{ $order->kode_order }}</div>
                  <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-[10px] font-medium border {{ $kelasStatus }}">
                    {{ $namaStatus }}
                  </span>
                </td>
                <td class="px-4 py-3.5">
                  <div class="font-medium text-white">{{ $order->judul }}</div>
                  <div class="text-[11px] text-white/50">
                    {{ $order->klien?->nama ?? '—' }} · {{ $order->layanan?->nama_layanan ?? '—' }}
                  </div>
                </td>
                <td class="px-4 py-3.5 text-white/80 whitespace-nowrap">
                  {{ $labelTahap[$order->tahap] ?? 'Belum dimulai' }}
                </td>
                <td class="px-5 py-3.5 text-right whitespace-nowrap tabular-nums">
                  <div class="text-white/90 font-medium">{{ $formatTanggal($order->deadline) }}</div>
                  @if($order->is_terlambat)
                    <span class="inline-flex mt-1 items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/20 text-rose-200 border border-rose-400/35">
                      Terlambat {{ abs($order->selisih_hari) }} hari
                    </span>
                  @elseif($order->selisih_hari === 0)
                    <span class="inline-flex mt-1 items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/20 text-amber-200 border border-amber-400/35">
                      Hari ini
                    </span>
                  @else
                    <span class="inline-flex mt-1 items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-white/10 text-white/75 border border-white/15">
                      H-{{ $order->selisih_hari }}
                    </span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-5 py-8 text-center text-xs text-white/50">
                  Belum ada tugas aktif yang ditugaskan kepada Anda.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- Revisi Masuk Terbaru -->
    <div class="lg:col-span-5 glass-card rounded-2xl border border-white/12 p-5 space-y-4">
      <div class="flex items-center justify-between gap-2">
        <div>
          <h2 class="text-sm sm:text-base font-semibold text-white">Revisi masuk</h2>
          <p class="text-xs text-white/50 mt-0.5">Catatan revisi terbaru pada tugas Anda.</p>
        </div>
        <a href="{{ route('desainer.revisions') }}" class="text-xs font-medium text-sky-300 hover:text-sky-200 transition shrink-0">
          Buka Revisi Klien →
        </a>
      </div>

      @if(!$hasRevisiTable)
        <p class="text-xs text-white/50 py-2">Tabel revisi belum tersedia.</p>
      @else
        <div class="divide-y divide-white/10">
          @forelse($revisiTerbaru as $rev)
            @php
              [$namaKeputusan, $kelasKeputusan] = $labelKeputusan[$rev->keputusan] ?? [$rev->keputusan, 'bg-white/10 text-white/70 border-white/15'];
              $belumDibaca = $rev->dibaca_pada === null;
            @endphp
            <div class="py-3.5 first:pt-1 last:pb-1 space-y-1.5 {{ $belumDibaca ? 'border-l-2 border-l-[#1d8ff2] pl-3' : '' }}">
              <div class="flex items-center justify-between gap-2">
                <div class="text-xs font-semibold text-white truncate tabular-nums">
                  {{ $rev->kode_order }} · {{ $labelTahap[$rev->tahap_saat_ini] ?? $rev->tahap_saat_ini }}
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                  @if($belumDibaca)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#1d8ff2]/25 text-sky-200 border border-[#1d8ff2]/45">
                      Baru
                    </span>
                  @endif
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-medium border {{ $kelasKeputusan }}">
                    {{ $namaKeputusan }}
                  </span>
                </div>
              </div>
              <p class="text-xs text-white/80 line-clamp-2">{{ $rev->isi_revisi }}</p>
              <div class="text-[11px] text-white/45">{{ $rev->judul }}</div>
            </div>
          @empty
            <p class="text-xs text-white/50 py-4 text-center">Belum ada revisi masuk pada tugas Anda.</p>
          @endforelse
        </div>
      @endif
    </div>
  </section>
</div>
@endsection