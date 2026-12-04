@extends('layouts.app')

@section('title', 'Revisi Klien (Owner) — Envy Studio')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full glass-pill text-[11px] text-sky-300 mb-2">
                Manajemen Revisi · Panel Owner
            </span>
            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">
                Revisi Klien — Panel Owner
            </h1>
            <p class="text-sm text-white/65 mt-1">
                Tinjau permintaan revisi masuk, tentukan klasifikasi jenis revisi, serta berikan keputusan dan catatan untuk desainer.
            </p>
        </div>

        <!-- Filter Keputusan -->
        <div class="flex flex-wrap items-center gap-2">
            @php
                $filters = [
                    null => ['label' => 'Semua', 'count' => $counts['semua']],
                    'menunggu' => ['label' => 'Menunggu', 'count' => $counts['menunggu']],
                    'diterima' => ['label' => 'Diterima', 'count' => $counts['diterima']],
                    'ditolak' => ['label' => 'Ditolak', 'count' => $counts['ditolak']],
                ];
            @endphp
            @foreach ($filters as $key => $item)
                @php $isActive = $keputusan === $key; @endphp
                <a href="{{ route('owner.revisions', $key ? ['keputusan' => $key] : []) }}"
                    class="px-4 py-2 rounded-full text-xs font-semibold transition border {{ $isActive ? 'bg-[#1d8ff2] border-blue-400 text-white shadow-lg shadow-blue-600/25' : 'glass-pill border-white/15 text-white/70 hover:text-white' }}">
                    {{ $item['label'] }} ({{ $item['count'] }})
                </a>
            @endforeach
        </div>
    </div>

    <!-- Alert Validasi Error -->
    @if ($errors->any())
        <div class="rounded-2xl bg-rose-500/15 border border-rose-500/35 px-5 py-4 text-xs sm:text-sm text-rose-200">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Daftar Revisi -->
    @if ($revisis->isEmpty())
        <div class="glass-card rounded-3xl p-10 border border-white/15 text-center space-y-2">
            <div class="text-sm font-semibold text-white">Tidak ada data revisi</div>
            <p class="text-xs text-white/55">Belum ada permintaan revisi klien pada filter status yang dipilih.</p>
        </div>
    @else
        <div class="space-y-5">
            @foreach ($revisis as $rev)
                @php
                    $badgeClass = match ($rev->keputusan) {
                        'diterima' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/35',
                        'ditolak'  => 'bg-rose-500/15 text-rose-300 border-rose-500/35',
                        default    => 'bg-amber-500/15 text-amber-300 border-amber-500/35',
                    };
                @endphp
                <div class="glass-card rounded-3xl p-6 sm:p-7 border border-white/15 space-y-5">
                    <!-- Info Order & Status -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                <span class="font-mono font-semibold text-sky-300">{{ $rev->order->kode_order }}</span>
                                <span class="text-white/35">•</span>
                                <span class="text-white/80 font-medium">{{ $rev->order->judul }}</span>
                                <span class="text-white/35">•</span>
                                <span class="text-white/60">Klien: {{ $rev->order->klien->nama ?? '-' }}</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 text-[11px] text-white/55">
                                <span>Desainer: <strong class="text-white/85">{{ $rev->order->desainer->name ?? 'Belum ditugaskan' }}</strong></span>
                                <span>•</span>
                                <span>Tahap diajukan: <strong class="uppercase text-sky-300">{{ str_replace('_', ' ', $rev->tahap_saat_ini) }}</strong></span>
                                <span>•</span>
                                <span>{{ $rev->created_at?->format('d M Y, H:i') }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2.5 self-start sm:self-center">
                            @if ($rev->dibaca_pada)
                                <span class="px-3 py-1 rounded-full bg-sky-500/15 border border-sky-500/30 text-[11px] text-sky-300">
                                    Dibaca Desainer
                                </span>
                            @endif
                            <span class="px-3.5 py-1 rounded-full border text-xs font-semibold capitalize {{ $badgeClass }}">
                                {{ $rev->keputusan }}
                            </span>
                        </div>
                    </div>

                    <!-- Isi Permintaan Revisi Klien -->
                    <div class="rounded-2xl bg-[#050811]/75 border border-white/10 p-4 space-y-1.5">
                        <div class="text-[11px] uppercase tracking-wider text-white/45 font-semibold">Catatan Revisi dari Klien</div>
                        <p class="text-sm text-white/90 leading-relaxed">{{ $rev->isi_revisi }}</p>
                    </div>

                    <!-- Form Penilaian & Keputusan Owner -->
                    <form action="{{ route('owner.revisions.update', $rev->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        @csrf
                        @method('PATCH')

                        <div class="md:col-span-3">
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-white/70 mb-1.5">
                                Klasifikasi Jenis
                            </label>
                            <select name="jenis" required
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#050811]/90 border border-white/15 text-xs text-white focus:outline-none focus:border-[#1d8ff2]">
                                <option value="" disabled {{ is_null($rev->jenis) ? 'selected' : '' }}>-- Pilih Jenis --</option>
                                <option value="kecil" {{ $rev->jenis === 'kecil' ? 'selected' : '' }}>Revisi Kecil (Minor)</option>
                                <option value="perubahan_konsep" {{ $rev->jenis === 'perubahan_konsep' ? 'selected' : '' }}>Perubahan Konsep</option>
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-white/70 mb-1.5">
                                Keputusan Owner
                            </label>
                            <select name="keputusan" required
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#050811]/90 border border-white/15 text-xs text-white focus:outline-none focus:border-[#1d8ff2]">
                                <option value="menunggu" {{ $rev->keputusan === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diterima" {{ $rev->keputusan === 'diterima' ? 'selected' : '' }}>Diterima (Teruskan ke Desainer)</option>
                                <option value="ditolak" {{ $rev->keputusan === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="md:col-span-4">
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-white/70 mb-1.5">
                                Catatan Owner (Tampil ke Klien &amp; Desainer)
                            </label>
                            <input type="text" name="catatan_owner" value="{{ old('catatan_owner', $rev->catatan_owner) }}"
                                placeholder="Tuliskan arahan atau alasan keputusan..."
                                class="w-full px-3.5 py-2.5 rounded-xl bg-[#050811]/90 border border-white/15 text-xs text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs font-semibold transition shadow-lg shadow-blue-600/20">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection