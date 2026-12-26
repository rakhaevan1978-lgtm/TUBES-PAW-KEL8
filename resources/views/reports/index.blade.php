@extends('layouts.app')

@section('title', 'Laporan Bulanan — Envy Studio')

@section('content')
@php
  $rp = fn ($nilai) => 'Rp ' . number_format((float) $nilai, 0, ',', '.');
  $daftarBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
  ];
@endphp

<div class="space-y-7">
  <!-- Header Bersih + Aksi Export -->
  <header class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pt-1">
    <div>
      <h1 class="text-2xl sm:text-3xl font-semibold tracking-[-0.025em] text-white">Laporan Bulanan</h1>
      <p class="text-sm text-white/60 mt-1">Rekap jumlah order, pembayaran masuk, performa layanan, dan kinerja desainer per bulan.</p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
      <a href="{{ route('reports.export.csv', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-medium text-white transition">
        <span>Export CSV</span>
      </a>
      <a href="{{ route('reports.export.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
        target="_blank"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#1d8ff2] hover:bg-[#167bd4] text-xs font-medium text-white transition">
        <span>Export PDF</span>
      </a>
    </div>
  </header>

  <!-- Filter Periode (Satu Baris Ringkas) -->
  <section class="glass-card rounded-2xl border border-white/12 px-5 py-4 space-y-3">
    <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
      <div class="min-w-[160px]">
        <label for="bulan" class="block text-[11px] uppercase tracking-wider text-white/50 mb-1.5">Bulan</label>
        <select id="bulan" name="bulan"
          class="w-full rounded-xl bg-[#071126] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-sky-400">
          @foreach($daftarBulan as $angkaBulan => $namaBulan)
            <option value="{{ $angkaBulan }}" @selected($bulan === $angkaBulan)>{{ $namaBulan }}</option>
          @endforeach
        </select>
      </div>

      <div class="min-w-[120px]">
        <label for="tahun" class="block text-[11px] uppercase tracking-wider text-white/50 mb-1.5">Tahun</label>
        <select id="tahun" name="tahun"
          class="w-full rounded-xl bg-[#071126] border border-white/15 px-3.5 py-2 text-sm text-white focus:outline-none focus:border-sky-400">
          @foreach($daftarTahun as $pilihanTahun)
            <option value="{{ $pilihanTahun }}" @selected($tahun === $pilihanTahun)>{{ $pilihanTahun }}</option>
          @endforeach
        </select>
      </div>

      <button type="submit"
        class="px-5 py-2 rounded-xl bg-white/15 hover:bg-[#1d8ff2] border border-white/15 hover:border-transparent text-sm font-medium text-white transition">
        Tampilkan
      </button>

      <div class="ml-auto text-xs text-white/55 self-center tabular-nums">
        Periode aktif: <span class="text-white font-semibold">{{ $periodeLabel }}</span>
      </div>
    </form>

    @if($errors->any())
      <div class="rounded-xl bg-rose-500/15 border border-rose-400/35 px-4 py-2.5 text-xs text-rose-200">
        {{ $errors->first() }}
      </div>
    @endif
  </section>

  <!-- Strip Ringkasan Terpadu (3 Kolom, Satu Container) -->
  <section class="glass-card rounded-2xl border border-white/12 grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-white/10">
    <div class="p-5">
      <div class="text-xs text-white/55">Jumlah order</div>
      <div class="text-3xl font-semibold tracking-tight mt-1.5 text-white tabular-nums">{{ $jumlahOrder }}</div>
      <div class="text-[11px] text-white/45 mt-1">Order masuk pada {{ $periodeLabel }}</div>
    </div>

    <div class="p-5">
      <div class="text-xs text-white/55">Order selesai</div>
      <div class="text-3xl font-semibold tracking-tight mt-1.5 text-white tabular-nums">{{ $orderSelesai }}</div>
      <div class="text-[11px] text-white/45 mt-1">Diselesaikan pada {{ $periodeLabel }}</div>
    </div>

    <div class="p-5">
      <div class="text-xs text-white/55">Pembayaran masuk</div>
      <div class="text-2xl sm:text-3xl font-medium tracking-[-0.02em] mt-1.5 text-emerald-300 tabular-nums">{{ $rp($pembayaranMasuk) }}</div>
      <div class="text-[11px] text-white/45 mt-1">Total pembayaran lunas di {{ $periodeLabel }}</div>
    </div>
  </section>

  <!-- Tabel Order per Layanan & Order per Desainer -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <!-- Order per Layanan -->
    <div class="lg:col-span-7 glass-card rounded-2xl border border-white/12 overflow-hidden">
      <div class="px-5 py-4 border-b border-white/10">
        <h2 class="text-sm sm:text-base font-semibold text-white">Order per layanan</h2>
        <p class="text-xs text-white/50 mt-0.5">Rekap jumlah order masuk dan total harga final per jenis layanan pada {{ $periodeLabel }}.</p>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="border-b border-white/10 text-[11px] uppercase tracking-wider text-white/50">
            <tr>
              <th class="px-5 py-3 font-medium">Layanan</th>
              <th class="px-4 py-3 font-medium text-center">Jumlah Order</th>
              <th class="px-5 py-3 font-medium text-right">Total Harga Final</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-white/10">
            @forelse($orderPerLayanan as $layanan)
              <tr class="hover:bg-white/[0.03] transition">
                <td class="px-5 py-3.5 font-medium text-white">
                  {{ $layanan->nama_layanan }}
                  @if($layanan->status !== 'aktif')
                    <span class="ml-1.5 text-[10px] px-2 py-0.5 rounded-full bg-white/10 text-white/50">Nonaktif</span>
                  @endif
                </td>
                <td class="px-4 py-3.5 text-center font-semibold text-white tabular-nums">{{ $layanan->jumlah_order }}</td>
                <td class="px-5 py-3.5 text-right font-medium text-white/90 whitespace-nowrap tabular-nums">{{ $rp($layanan->total_harga_final) }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="px-5 py-8 text-center text-xs text-white/50">Belum ada data layanan.</td>
              </tr>
            @endforelse
          </tbody>
          @if($orderPerLayanan->isNotEmpty())
            <tfoot class="bg-white/[0.04] border-t border-white/15 font-semibold text-white tabular-nums">
              <tr>
                <td class="px-5 py-3.5">Total</td>
                <td class="px-4 py-3.5 text-center">{{ $totalOrderLayanan }}</td>
                <td class="px-5 py-3.5 text-right text-emerald-300 whitespace-nowrap">{{ $rp($totalHargaFinalLayanan) }}</td>
              </tr>
            </tfoot>
          @endif
        </table>
      </div>
    </div>

    <!-- Order per Desainer -->
    <div class="lg:col-span-5 glass-card rounded-2xl border border-white/12 overflow-hidden">
      <div class="px-5 py-4 border-b border-white/10">
        <h2 class="text-sm sm:text-base font-semibold text-white">Order per desainer</h2>
        <p class="text-xs text-white/50 mt-0.5">Jumlah order yang masuk dan diselesaikan per desainer pada {{ $periodeLabel }}.</p>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="border-b border-white/10 text-[11px] uppercase tracking-wider text-white/50">
            <tr>
              <th class="px-5 py-3 font-medium">Desainer</th>
              <th class="px-4 py-3 font-medium text-center">Jumlah Order</th>
              <th class="px-5 py-3 font-medium text-center">Selesai</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-white/10">
            @forelse($orderPerDesainer as $desainer)
              <tr class="hover:bg-white/[0.03] transition">
                <td class="px-5 py-3.5 font-medium text-white">
                  {{ $desainer->name }}
                  @if(!$desainer->is_active)
                    <span class="ml-1.5 text-[10px] px-2 py-0.5 rounded-full bg-white/10 text-white/50">Nonaktif</span>
                  @endif
                </td>
                <td class="px-4 py-3.5 text-center font-semibold text-white tabular-nums">{{ $desainer->jumlah_order }}</td>
                <td class="px-5 py-3.5 text-center font-semibold text-emerald-300 tabular-nums">{{ $desainer->jumlah_selesai }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="px-5 py-8 text-center text-xs text-white/50">Belum ada data desainer.</td>
              </tr>
            @endforelse
          </tbody>
          @if($orderPerDesainer->isNotEmpty())
            <tfoot class="bg-white/[0.04] border-t border-white/15 font-semibold text-white tabular-nums">
              <tr>
                <td class="px-5 py-3.5">Total</td>
                <td class="px-4 py-3.5 text-center">{{ $totalOrderDesainer }}</td>
                <td class="px-5 py-3.5 text-center text-emerald-300">{{ $totalSelesaiDesainer }}</td>
              </tr>
            </tfoot>
          @endif
        </table>
      </div>
    </div>
  </section>

  <!-- Catatan Metodologi Perhitungan -->
  <section class="rounded-2xl border border-white/10 bg-white/[0.02] px-5 py-3.5 text-xs text-white/55 leading-relaxed">
    <p class="font-medium text-white/75 mb-1">Catatan perhitungan</p>
    <ul class="list-disc pl-4 space-y-0.5">
      <li><span class="text-white/75">Pembayaran masuk</span> dihitung dari transaksi berstatus <span class="text-white/75">lunas</span> berdasarkan <span class="text-white/75">tanggal bayar</span>, sedangkan <span class="text-white/75">jumlah order</span> berdasarkan tanggal order dibuat.</li>
      <li><span class="text-white/75">Total harga final</span> bernilai Rp 0 untuk order publik yang harga finalnya belum ditetapkan oleh Owner.</li>
      <li>Tabel <span class="text-white/75">order per desainer</span> hanya menghitung order yang sudah ditugaskan; selisih dengan jumlah order berasal dari order yang belum memiliki desainer.</li>
    </ul>
  </section>
</div>
@endsection