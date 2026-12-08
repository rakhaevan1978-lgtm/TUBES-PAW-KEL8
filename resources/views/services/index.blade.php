@extends('layouts.app')

@section('title', 'Katalog Layanan — Envy Studio')

@section('content')
<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <span class="inline-block px-3 py-1 rounded-full glass-pill text-[11px] text-sky-300 mb-2">Peran 2 · Data Master Layanan (KF-03)</span>
      <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight">Katalog Layanan Desain</h1>
      <p class="text-sm text-white/65 mt-1">Kelola daftar layanan, harga standar, estimasi hari pengerjaan, serta status aktif.</p>
    </div>
    <a href="{{ route('services.create') }}" class="px-5 py-2.5 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs sm:text-sm font-semibold transition shadow-lg shadow-blue-500/20 self-start inline-flex items-center gap-2">
      <i data-lucide="plus" class="w-4 h-4"></i>
      <span>Tambah Layanan</span>
    </a>
  </div>

  
  <form method="GET" action="{{ route('services.index') }}" class="glass-card rounded-2xl p-4 border border-white/10 grid grid-cols-1 sm:grid-cols-3 gap-3">
    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau deskripsi layanan..."
      class="sm:col-span-2 rounded-xl bg-white/5 border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-white placeholder-white/40 focus:outline-none focus:border-sky-400" />
    <div class="flex gap-2">
      <select name="status" class="flex-1 rounded-xl bg-[#0a1328] border border-white/15 px-3 py-2 text-xs sm:text-sm text-white focus:outline-none focus:border-sky-400">
        <option value="all" @selected($status === 'all')>Semua Status</option>
        <option value="aktif" @selected($status === 'aktif')>Aktif</option>
        <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
      </select>
      <button type="submit" class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-semibold text-white transition">Filter</button>
    </div>
  </form>

  <div class="glass-card rounded-3xl border border-white/10 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs sm:text-sm">
        <thead class="bg-white/5 border-b border-white/10 text-[11px] uppercase tracking-wider text-white/60">
          <tr>
            <th class="px-5 py-3.5">Layanan</th>
            <th class="px-5 py-3.5">Harga Standar</th>
            <th class="px-5 py-3.5">Estimasi</th>
            <th class="px-5 py-3.5">Dipakai</th>
            <th class="px-5 py-3.5">Status</th>
            <th class="px-5 py-3.5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/10">
          @forelse($services as $service)
            <tr class="hover:bg-white/[0.03] transition">
              <td class="px-5 py-4 max-w-sm">
                <div class="font-semibold text-white">{{ $service->nama_layanan }}</div>
                @if($service->deskripsi)
                  <div class="text-xs text-white/60 mt-0.5 line-clamp-2">{{ $service->deskripsi }}</div>
                @endif
              </td>
              <td class="px-5 py-4 whitespace-nowrap">
                <span class="font-semibold text-sky-300">Rp {{ number_format((float) $service->harga_standar, 0, ',', '.') }}</span>
                @if($service->satuan)
                  <span class="text-xs text-white/55">/ {{ $service->satuan }}</span>
                @endif
              </td>
              <td class="px-5 py-4 text-xs text-white/80 whitespace-nowrap">{{ $service->estimasi_hari ? $service->estimasi_hari . ' hari' : '—' }}</td>
              <td class="px-5 py-4 text-xs text-white/75 whitespace-nowrap">{{ $service->orders_count }} order</td>
              <td class="px-5 py-4">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium {{ $service->isAktif() ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-400/30' : 'bg-rose-500/15 text-rose-300 border border-rose-400/30' }}">
                  <span class="w-1.5 h-1.5 rounded-full {{ $service->isAktif() ? 'bg-emerald-400' : 'bg-rose-400' }}"></span>
                  {{ $service->isAktif() ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td class="px-5 py-4 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <form method="POST" action="{{ route('services.toggle-status', $service) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-3 py-1.5 rounded-full glass-pill text-xs {{ $service->isAktif() ? 'text-amber-300' : 'text-emerald-300' }} hover:bg-white/15 transition">
                      {{ $service->isAktif() ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                  </form>
                  <a href="{{ route('services.edit', $service) }}" class="px-3 py-1.5 rounded-full glass-pill text-xs text-sky-300 hover:bg-white/15 transition">Edit</a>
                  @if($service->orders_count === 0)
           <form method="POST" action="{{ route('services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan {{ $service->nama_layanan }}?')">
         @csrf
         @method('DELETE')
           <button type="submit" class="px-3 py-1.5 rounded-full bg-rose-500/15 border border-rose-400/30 text-xs text-rose-200 hover:bg-rose-500/30 transition">Hapus</button>
             </form>
                  @else
                   <span title="Tidak bisa dihapus karena sudah dipakai pada order" class="px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs text-white/30 cursor-not-allowed">Hapus</span>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-5 py-10 text-center text-sm text-white/55">Belum ada layanan yang sesuai filter.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($services->hasPages())
    <div class="pt-2">{{ $services->links() }}</div>
  @endif
</div>
@endsection