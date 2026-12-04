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

<div class="space-y-6">
  <!-- Kartu Judul -->
  <section class="glass-card rounded-3xl p-6 sm:p-7 border border-white/15">
    <span class="inline-block px-3 py-1 rounded-full glass-pill text-[11px] text-sky-300 mb-2.5">Dashboard</span>
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
      <div>
        <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight">Dashboard</h1>
        <p class="text-sm text-white/65 mt-1">Ringkasan order aktif, belum bayar, mendekati deadline, dan beban kerja desainer.</p>
      </div>
      <div class="text-xs text-white/55">
        {{ $hariIni->copy()->locale('id')->translatedFormat('l, d F Y') }} (WIB)
      </div>
    </div>
  </section>

  <!-- 4 Kartu KPI -->
  <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="glass-card rounded-2xl p-5 border border-white/10">
      <div class="flex items-center justify-between text-xs text-white/60">
        <span>Order aktif</span>
        <i data-lucide="layers" class="w-4 h-4 text-sky-300"></i>
      </div>
      <div class="text-3xl font-bold tracking-tight mt-2 text-white">{{ $orderAktifCount }}</div>
      <div class="text-[11px] text-white/50 mt-1">Antrian, dikerjakan, dan revisi</div>
    </div>

    <div class="glass-card rounded-2xl p-5 border border-white/10">
      <div class="flex items-center justify-between text-xs text-white/60">
        <span>Belum bayar</span>
        <i data-lucide="clock" class="w-4 h-4 text-amber-300"></i>
      </div>
      <div class="text-3xl font-bold tracking-tight mt-2 text-amber-200">{{ $belumBayarCount }}</div>
      <div class="text-[11px] text-white/50 mt-1">Status menunggu pembayaran</div>
    </div>

    <div class="glass-card rounded-2xl p-5 border border-white/10">
      <div class="flex items-center justify-between text-xs text-white/60">
        <span>Mendekati deadline</span>
        <i data-lucide="calendar-alert" class="w-4 h-4 text-rose-300"></i>
      </div>
      <div class="text-3xl font-bold tracking-tight mt-2 text-white">{{ $mendekatiDeadlineCount }}</div>
      <div class="flex items-center justify-between gap-2 mt-1 text-[11px]">
        <span class="{{ $terlambatCount > 0 ? 'text-rose-300 font-semibold' : 'text-white/50' }}">
          {{ $terlambatCount }} terlambat
        </span>
        <span class="text-white/45">H s.d. H+{{ $jumlahHariDeadline }}</span>
      </div>
    </div>

    <div class="glass-card rounded-2xl p-5 border border-white/10">
      <div class="flex items-center justify-between text-xs text-white/60">
        <span>Pembayaran bulan ini</span>
        <i data-lucide="wallet" class="w-4 h-4 text-emerald-300"></i>
      </div>
      <div class="text-2xl sm:text-3xl font-bold tracking-tight mt-2 text-emerald-300">{{ $rp($pembayaranBulanIni) }}</div>
      <div class="text-[11px] text-white/50 mt-1">Pembayaran lunas {{ $hariIni->copy()->locale('id')->translatedFormat('F Y') }}</div>
    </div>
  </section>

  <!-- Konten Utama: Beban Kerja Desainer + Menunggu Verifikasi & Revisi Baru -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <!-- Beban Kerja Desainer -->
    <div class="lg:col-span-7 glass-card rounded-3xl border border-white/10 overflow-hidden">
      <div class="px-5 sm:px-6 py-4 border-b border-white/10 flex items-center justify-between gap-3">
        <div>
          <h2 class="text-base font-semibold text-white">Beban kerja desainer</h2>
          <p class="text-xs text-white/55 mt-0.5">Hanya menampilkan desainer berstatus aktif.</p>
        </div>
        <a href="{{ route('assignments.index') }}" class="text-xs text-sky-300 hover:text-sky-200 transition">Kelola penugasan →</a>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-white/5 border-b border-white/10 text-[11px] uppercase tracking-wider text-white/60">
            <tr>
              <th class="px-5 py-3">Desainer</th>
              <th class="px-4 py-3 text-center">Aktif</th>
              <th class="px-4 py-3 text-center">Di antaranya revisi</th>
              <th class="px-5 py-3 text-right">Deadline terdekat</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-white/10">
            @forelse($bebanKerjaDesainer as $desainer)
              <tr class="hover:bg-white/[0.03] transition">
                <td class="px-5 py-3.5 font-medium text-white">{{ $desainer->name }}</td>
                <td class="px-4 py-3.5 text-center font-semibold text-sky-200">{{ $desainer->aktif_count }}</td>
                <td class="px-4 py-3.5 text-center text-white/80">{{ $desainer->revisi_count }}</td>
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                  @if($desainer->deadline_terdekat)
                    <span class="text-white/85">{{ $formatTanggal($desainer->deadline_terdekat) }}</span>
                    @if($desainer->is_terlambat)
                      <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/20 text-rose-200 border border-rose-400/40">
                        Terlambat
                      </span>
                    @endif
                  @else
                    <span class="text-white/40">—</span>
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
    <div class="lg:col-span-5 glass-card rounded-3xl border border-white/10 p-5 sm:p-6 space-y-6">
      <!-- Menunggu Verifikasi -->
      <div class="space-y-3">
        <div class="flex items-center justify-between gap-2">
          <h2 class="text-base font-semibold text-white">Menunggu verifikasi</h2>
          @if($menungguVerifikasiCount > 0)
            <a href="{{ route('payments.index', ['status' => 'menunggu_verifikasi']) }}" class="text-xs text-sky-300 hover:text-sky-200 transition">
              Semua ({{ $menungguVerifikasiCount }}) →
            </a>
          @endif
        </div>

        @if(!$hasPembayaranTable)
          <div class="rounded-2xl bg-white/5 border border-white/10 px-4 py-3 text-xs text-white/55">
            Menunggu tabel pembayaran tersedia.
          </div>
        @else
          <div class="divide-y divide-white/10">
            @forelse($menungguVerifikasi as $pembayaran)
              <div class="py-3 first:pt-1 last:pb-1 flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-sm font-medium text-white truncate">
                    {{ $pembayaran->kode_order ?? ('Order #' . $pembayaran->order_id) }} · {{ $rp($pembayaran->nominal_diterima) }}
                  </div>
                  <div class="text-[11px] text-white/50 mt-0.5">
                    {{ \App\Models\Pembayaran::METODE[$pembayaran->metode] ?? 'Pembayaran' }}
                    @if($pembayaran->tanggal_bayar)
                      · {{ $formatTanggal($pembayaran->tanggal_bayar) }}
                    @endif
                  </div>
                </div>
                <a href="{{ route('payments.show', $pembayaran) }}" class="shrink-0 px-3.5 py-1.5 rounded-xl bg-white/10 hover:bg-[#1d8ff2] border border-white/15 hover:border-transparent text-xs font-medium text-white transition">
                  Verifikasi
                </a>
              </div>
            @empty
              <div class="rounded-2xl bg-white/5 border border-white/10 px-4 py-3 text-xs text-white/55">
                Tidak ada pembayaran yang menunggu verifikasi.
              </div>
            @endforelse
          </div>
        @endif
      </div>

      <!-- Revisi Baru -->
      <div class="pt-5 border-t border-white/10 space-y-3">
        <div class="flex items-center justify-between gap-2">
          <h2 class="text-base font-semibold text-white">Revisi baru</h2>
          @if($revisiBaruCount > 0)
            <a href="{{ route('owner.revisions') }}" class="text-xs text-sky-300 hover:text-sky-200 transition">
              Semua ({{ $revisiBaruCount }}) →
            </a>
          @endif
        </div>

        @if(!$hasRevisiTable)
          <div class="rounded-2xl bg-white/5 border border-white/10 px-4 py-3 text-xs text-white/55">
            Menunggu tabel revisi (Peran 5) digabungkan ke repo.
          </div>
        @else
          <div class="divide-y divide-white/10">
            @forelse($revisiBaru as $rev)
              <div class="py-3 first:pt-1 last:pb-1 flex items-center justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-sm font-medium text-white truncate">
                    {{ $rev->kode_order }} · tahap {{ strtolower($labelTahap[$rev->tahap_saat_ini] ?? $rev->tahap_saat_ini) }}
                  </div>
                  <div class="text-[11px] text-white/50 truncate mt-0.5">{{ $rev->judul }}</div>
                </div>
                <a href="{{ route('owner.revisions') }}" class="shrink-0 px-3.5 py-1.5 rounded-xl bg-white/10 hover:bg-[#1d8ff2] border border-white/15 hover:border-transparent text-xs font-medium text-white transition">
                  Putuskan
                </a>
              </div>
            @empty
              <div class="rounded-2xl bg-white/5 border border-white/10 px-4 py-3 text-xs text-white/55">
                Tidak ada revisi yang menunggu keputusan.
              </div>
            @endforelse
          </div>
        @endif
      </div>
    </div>
  </section>

  <!-- Daftar Order Terlambat & Mendekati Deadline (Sesuai B1) -->
  <section class="glass-card rounded-3xl border border-white/10 overflow-hidden">
    <div class="px-5 sm:px-6 py-4 border-b border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-base font-semibold text-white">Daftar deadline terdekat &amp; terlambat</h2>
        <p class="text-xs text-white/55 mt-0.5">Order yang melewati deadline ditampilkan paling atas agar segera ditindaklanjuti.</p>
      </div>
      <a href="{{ route('orders.index') }}" class="text-xs text-sky-300 hover:text-sky-200 transition self-start sm:self-auto">Lihat semua order →</a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs sm:text-sm">
        <thead class="bg-white/5 border-b border-white/10 text-[11px] uppercase tracking-wider text-white/60">
          <tr>
            <th class="px-5 py-3">Order</th>
            <th class="px-4 py-3">Judul &amp; Klien</th>
            <th class="px-4 py-3">Desainer</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-5 py-3 text-right">Deadline</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
          @forelse($daftarDeadline as $order)
            @php
              [$namaStatus, $kelasStatus] = $labelStatus[$order->status] ?? [$order->status, 'bg-white/10 text-white/75 border-white/15'];
            @endphp
            <tr class="hover:bg-white/[0.03] transition {{ $order->is_terlambat ? 'bg-rose-500/[0.04]' : '' }}">
              <td class="px-5 py-3.5 font-semibold text-white whitespace-nowrap">{{ $order->kode_order }}</td>
              <td class="px-4 py-3.5">
                <div class="font-medium text-white">{{ $order->judul }}</div>
                <div class="text-[11px] text-white/55">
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
              <td class="px-5 py-3.5 text-right whitespace-nowrap">
                <span class="text-white/90 font-medium">{{ $formatTanggal($order->deadline) }}</span>
                @if($order->is_terlambat)
                  <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/20 text-rose-200 border border-rose-400/40">
                    Terlambat {{ abs($order->selisih_hari) }} hari
                  </span>
                @elseif($order->selisih_hari === 0)
                  <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/20 text-amber-200 border border-amber-400/40">
                    Hari ini
                  </span>
                @else
                  <span class="ml-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-sky-500/15 text-sky-200 border border-sky-400/30">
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
