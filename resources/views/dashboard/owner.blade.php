@extends('layouts.app')

@section('title', 'Dashboard Owner — Envy Studio')

@section('content')
@php
  $rp = fn ($nilai) => 'Rp ' . number_format((float) $nilai, 0, ',', '.');
  $formatTanggal = fn ($tanggal) => $tanggal ? \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d M') : '—';
  $labelStatus = [
    'menunggu_pembayaran' => ['Menunggu Bayar', 'bg-slate-500/20 text-slate-200 border-slate-400/30'],
    'antrian' => ['Antrian', 'bg-amber-500/20 text-amber-200 border-amber-400/35'],
    'dikerjakan' => ['Dikerjakan', 'bg-sky-500/20 text-sky-200 border-sky-400/35'],
    'revisi' => ['Revisi', 'bg-violet-500/20 text-violet-200 border-violet-400/35'],
    'selesai' => ['Selesai', 'bg-emerald-500/20 text-emerald-200 border-emerald-400/35'],
  ];
  $labelTahap = [
    'sketsa' => 'Sketsa',
    'finishing' => 'Finishing',
    'final_file' => 'Final file',
  ];
@endphp

<div class="space-y-7">
  <!-- Header Bersih Tanpa Card & Pill -->
  <header class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pt-1">
    <div>
      <h1 class="text-2xl sm:text-3xl font-semibold tracking-[-0.025em] text-white">Dashboard Owner</h1>
      <p class="text-sm text-white/60 mt-1">Ringkasan operasional studio, antrean verifikasi, dan beban kerja desainer.</p>
    </div>
    <div class="text-xs text-white/55 tabular-nums">
      {{ $hariIni->copy()->locale('id')->translatedFormat('l, d F Y') }} · WIB
    </div>
  </header>

  <!-- Strip KPI Terpadu (Satu Container, Garis Tipis, Tabular Nums) -->
  <section class="glass-card rounded-2xl border border-white/12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-white/10">
    <div class="p-5">
      <div class="text-xs text-white/55">Order aktif</div>
      <div class="text-3xl font-semibold tracking-tight mt-1.5 text-white tabular-nums">{{ $orderAktifCount }}</div>
      <div class="text-[11px] text-white/45 mt-1">Antrian, dikerjakan, dan revisi</div>
    </div>

    <div class="p-5">
      <div class="text-xs text-white/55">Belum bayar</div>
      <div class="text-3xl font-semibold tracking-tight mt-1.5 {{ $belumBayarCount > 0 ? 'text-amber-200' : 'text-white' }} tabular-nums">{{ $belumBayarCount }}</div>
      <div class="text-[11px] text-white/45 mt-1">Menunggu pembayaran klien</div>
    </div>

    <div class="p-5">
      <div class="text-xs text-white/55">Mendekati deadline</div>
      <div class="text-3xl font-semibold tracking-tight mt-1.5 text-white tabular-nums">{{ $mendekatiDeadlineCount }}</div>
      <div class="flex items-center justify-between gap-2 mt-1 text-[11px] tabular-nums">
        <span class="{{ $terlambatCount > 0 ? 'text-rose-300 font-medium' : 'text-white/45' }}">
          {{ $terlambatCount }} terlambat
        </span>
        <span class="text-white/40">H s.d. H+{{ $jumlahHariDeadline }}</span>
      </div>
    </div>

    <div class="p-5">
      <div class="text-xs text-white/55">Pembayaran bulan ini</div>
      <div class="text-2xl sm:text-3xl font-medium tracking-[-0.02em] mt-1.5 text-emerald-300 tabular-nums">{{ $rp($pembayaranBulanIni) }}</div>
      <div class="text-[11px] text-white/45 mt-1">Lunas · {{ $hariIni->copy()->locale('id')->translatedFormat('F Y') }}</div>
    </div>
  </section>

  <!-- Konten Utama: Beban Kerja Desainer + Antrean Keputusan -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <!-- Beban Kerja Desainer -->
    <div class="lg:col-span-7 glass-card rounded-2xl border border-white/12 overflow-hidden">
      <div class="px-5 py-4 border-b border-white/10 flex items-center justify-between gap-3">
        <div>
          <h2 class="text-sm sm:text-base font-semibold text-white">Beban kerja desainer</h2>
          <p class="text-xs text-white/50 mt-0.5">Hanya desainer berstatus aktif.</p>
        </div>
        <a href="{{ route('assignments.index') }}" class="text-xs font-medium text-sky-300 hover:text-sky-200 transition">Kelola penugasan →</a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="border-b border-white/10 text-[11px] uppercase tracking-wider text-white/50">
            <tr>
              <th class="px-5 py-3 font-medium">Desainer</th>
              <th class="px-4 py-3 font-medium text-center">Aktif</th>
              <th class="px-4 py-3 font-medium text-center">Revisi</th>
              <th class="px-5 py-3 font-medium text-right">Deadline terdekat</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-white/10">
            @forelse($bebanKerjaDesainer as $desainer)
              <tr class="hover:bg-white/[0.03] transition">
                <td class="px-5 py-3.5 font-medium text-white">{{ $desainer->name }}</td>
                <td class="px-4 py-3.5 text-center font-semibold text-white tabular-nums">{{ $desainer->aktif_count }}</td>
                <td class="px-4 py-3.5 text-center text-white/75 tabular-nums">{{ $desainer->revisi_count }}</td>
                <td class="px-5 py-3.5 text-right whitespace-nowrap tabular-nums">
                  @if($desainer->deadline_terdekat)
                    <span class="text-white/85">{{ $formatTanggal($desainer->deadline_terdekat) }}</span>
                    @if($desainer->is_terlambat)
                      <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/20 text-rose-200 border border-rose-400/35">
                        Terlambat
                      </span>
                    @endif
                  @else
                    <span class="text-white/35">—</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-5 py-8 text-center text-xs text-white/50">Belum ada desainer aktif.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <!-- Panel Kanan: Menunggu Verifikasi & Revisi Baru -->
    <div class="lg:col-span-5 glass-card rounded-2xl border border-white/12 p-5 space-y-5">
      <!-- Menunggu Verifikasi -->
      <div class="space-y-3">
        <div class="flex items-center justify-between gap-2">
          <h2 class="text-sm sm:text-base font-semibold text-white">Menunggu verifikasi</h2>
          @if($menungguVerifikasiCount > 0)
            <a href="{{ route('payments.index', ['status' => 'menunggu_verifikasi']) }}" class="text-xs font-medium text-sky-300 hover:text-sky-200 transition tabular-nums">
              Semua ({{ $menungguVerifikasiCount }}) →
            </a>
          @endif
        </div>

        @if(!$hasPembayaranTable)
          <p class="text-xs text-white/50 py-2">Menunggu tabel pembayaran tersedia.</p>
        @else
          <div class="divide-y divide-white/10">
            @forelse($menungguVerifikasi as $pembayaran)
              <div class="py-3 first:pt-1 last:pb-1 flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-sm font-medium text-white truncate tabular-nums">
                    {{ $pembayaran->kode_order ?? ('Order #' . $pembayaran->order_id) }} · {{ $rp($pembayaran->nominal_diterima) }}
                  </div>
                  <div class="text-[11px] text-white/50 mt-0.5 tabular-nums">
                    {{ \App\Models\Pembayaran::METODE[$pembayaran->metode] ?? 'Pembayaran' }}
                    @if($pembayaran->tanggal_bayar)
                      · {{ $formatTanggal($pembayaran->tanggal_bayar) }}
                    @endif
                  </div>
                </div>
                <a href="{{ route('payments.show', $pembayaran) }}" class="shrink-0 px-3 py-1.5 rounded-lg bg-[#1d8ff2]/90 hover:bg-[#1d8ff2] text-xs font-medium text-white transition">
                  Verifikasi
                </a>
              </div>
            @empty
              <p class="text-xs text-white/50 py-2">Tidak ada pembayaran yang menunggu verifikasi.</p>
            @endforelse
          </div>
        @endif
      </div>

      <!-- Revisi Baru -->
      <div class="pt-4 border-t border-white/10 space-y-3">
        <div class="flex items-center justify-between gap-2">
          <h2 class="text-sm sm:text-base font-semibold text-white">Revisi baru</h2>
          @if($revisiBaruCount > 0)
            <a href="{{ route('owner.revisions') }}" class="text-xs font-medium text-sky-300 hover:text-sky-200 transition tabular-nums">
              Semua ({{ $revisiBaruCount }}) →
            </a>
          @endif
        </div>

        @if(!$hasRevisiTable)
          <p class="text-xs text-white/50 py-2">Tabel revisi belum tersedia.</p>
        @else
          <div class="divide-y divide-white/10">
            @forelse($revisiBaru as $rev)
              <div class="py-3 first:pt-1 last:pb-1 flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-sm font-medium text-white truncate">
                    {{ $rev->kode_order }} · {{ strtolower($labelTahap[$rev->tahap_saat_ini] ?? $rev->tahap_saat_ini) }}
                  </div>
                  <div class="text-[11px] text-white/50 truncate mt-0.5">{{ $rev->judul }}</div>
                </div>
                <a href="{{ route('owner.revisions') }}" class="shrink-0 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-[#1d8ff2] border border-white/15 hover:border-transparent text-xs font-medium text-white transition">
                  Putuskan
                </a>
              </div>
            @empty
              <p class="text-xs text-white/50 py-2">Tidak ada revisi yang menunggu keputusan.</p>
            @endforelse
          </div>
        @endif
      </div>
    </div>
  </section>

  <!-- Daftar Order Terlambat & Mendekati Deadline -->
  <section class="glass-card rounded-2xl border border-white/12 overflow-hidden">
    <div class="px-5 py-4 border-b border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-sm sm:text-base font-semibold text-white">Daftar deadline terdekat & terlambat</h2>
        <p class="text-xs text-white/50 mt-0.5">Order yang melewati deadline ditampilkan paling atas.</p>
      </div>
      <a href="{{ route('orders.index') }}" class="text-xs font-medium text-sky-300 hover:text-sky-200 transition self-start sm:self-auto">Lihat semua order →</a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs sm:text-sm">
        <thead class="border-b border-white/10 text-[11px] uppercase tracking-wider text-white/50">
          <tr>
            <th class="px-5 py-3 font-medium">Order</th>
            <th class="px-4 py-3 font-medium">Judul & Klien</th>
            <th class="px-4 py-3 font-medium">Desainer</th>
            <th class="px-4 py-3 font-medium">Status</th>
            <th class="px-5 py-3 font-medium text-right">Deadline</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
          @forelse($daftarDeadline as $order)
            @php
              [$namaStatus, $kelasStatus] = $labelStatus[$order->status] ?? [$order->status, 'bg-white/10 text-white/75 border-white/15'];
            @endphp
            <tr class="hover:bg-white/[0.03] transition {{ $order->is_terlambat ? 'bg-rose-500/[0.05]' : '' }}">
              <td class="px-5 py-3.5 font-medium text-white whitespace-nowrap tabular-nums">{{ $order->kode_order }}</td>
              <td class="px-4 py-3.5">
                <div class="font-medium text-white">{{ $order->judul }}</div>
                <div class="text-[11px] text-white/50">
                  {{ $order->klien?->nama ?? '—' }} · {{ $order->layanan?->nama_layanan ?? '—' }}
                </div>
              </td>
              <td class="px-4 py-3.5 text-white/80 whitespace-nowrap">
                {{ $order->desainer?->name ?? 'Belum ditugaskan' }}
              </td>
              <td class="px-4 py-3.5 whitespace-nowrap">
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-medium border {{ $kelasStatus }}">
                  {{ $namaStatus }}
                </span>
              </td>
              <td class="px-5 py-3.5 text-right whitespace-nowrap tabular-nums">
                <span class="text-white/90 font-medium">{{ $formatTanggal($order->deadline) }}</span>
                @if($order->is_terlambat)
                  <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/20 text-rose-200 border border-rose-400/35">
                    Terlambat {{ abs($order->selisih_hari) }} hari
                  </span>
                @elseif($order->selisih_hari === 0)
                  <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/20 text-amber-200 border border-amber-400/35">
                    Hari ini
                  </span>
                @else
                  <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-white/10 text-white/75 border border-white/15">
                    H-{{ $order->selisih_hari }}
                  </span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-5 py-8 text-center text-xs text-white/50">
                Tidak ada order aktif yang terlambat atau mendekati deadline ({{ $jumlahHariDeadline }} hari ke depan).
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>
@endsection