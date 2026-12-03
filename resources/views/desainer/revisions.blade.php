@extends('layouts.app')

@section('title', 'Revisi Klien (Desainer) — Envy Studio')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full glass-pill text-[11px] text-sky-300 mb-2">
                Tindak Lanjut Revisi · Panel Desainer
            </span>
            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-white">
                Daftar Revisi Tugas Saya
            </h1>
            <p class="text-sm text-white/65 mt-1">
                Daftar catatan revisi yang telah disetujui Owner untuk pesanan yang ditugaskan kepada Anda.
            </p>
        </div>

        <!-- Filter Status Baca -->
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('desainer.revisions') }}"
                class="px-4 py-2 rounded-full text-xs font-semibold transition border {{ is_null($filterBaca) ? 'bg-[#1d8ff2] border-blue-400 text-white' : 'glass-pill border-white/15 text-white/70 hover:text-white' }}">
                Semua
            </a>
            <a href="{{ route('desainer.revisions', ['status_baca' => 'belum_dibaca']) }}"
                class="px-4 py-2 rounded-full text-xs font-semibold transition border {{ $filterBaca === 'belum_dibaca' ? 'bg-[#1d8ff2] border-blue-400 text-white' : 'glass-pill border-white/15 text-white/70 hover:text-white' }}">
                Belum Dibaca
            </a>
            <a href="{{ route('desainer.revisions', ['status_baca' => 'sudah_dibaca']) }}"
                class="px-4 py-2 rounded-full text-xs font-semibold transition border {{ $filterBaca === 'sudah_dibaca' ? 'bg-[#1d8ff2] border-blue-400 text-white' : 'glass-pill border-white/15 text-white/70 hover:text-white' }}">
                Sudah Dibaca
            </a>
        </div>
    </div>

    <!-- Daftar Revisi untuk Desainer -->
    @if ($revisis->isEmpty())
        <div class="glass-card rounded-3xl p-10 border border-white/15 text-center space-y-2">
            <div class="text-sm font-semibold text-white">Tidak ada catatan revisi aktif</div>
            <p class="text-xs text-white/55">Belum ada revisi yang disetujui Owner pada pesanan yang ditugaskan kepada Anda.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($revisis as $rev)
                <div class="glass-card rounded-3xl p-6 border {{ is_null($rev->dibaca_pada) ? 'border-[#1d8ff2]/50 bg-[#0b152c]/80' : 'border-white/15' }} space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-mono font-semibold text-sky-300">{{ $rev->order->kode_order }}</span>
                                <span class="text-white/35">•</span>
                                <span class="font-semibold text-white">{{ $rev->order->judul }}</span>
                                <span class="text-white/35">•</span>
                                <span class="text-white/60">Klien: {{ $rev->order->klien->nama ?? '-' }}</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 text-[11px] text-white/55">
                                <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-white/85 uppercase font-semibold">
                                    Tahap: {{ str_replace('_', ' ', $rev->tahap_saat_ini) }}
                                </span>
                                @if ($rev->jenis)
                                    <span class="px-2.5 py-0.5 rounded-full bg-sky-500/15 text-sky-300 border border-sky-500/30 capitalize">
                                        {{ str_replace('_', ' ', $rev->jenis) }}
                                    </span>
                                @endif
                                <span>Diterima: {{ $rev->updated_at?->format('d M Y, H:i') }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 self-start sm:self-center">
                            @if (is_null($rev->dibaca_pada))
                                <form action="{{ route('desainer.revisions.read', $rev->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-4 py-2 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs font-semibold transition shadow-lg shadow-blue-600/25">
                                        Tandai Sudah Dibaca
                                    </button>
                                </form>
                            @else
                                <span class="px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-500/35 text-xs font-semibold text-emerald-300">
                                    Sudah Dibaca ({{ $rev->dibaca_pada->format('d M, H:i') }})
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="rounded-2xl bg-[#050811]/75 border border-white/10 p-4 space-y-1">
                            <div class="text-[11px] uppercase tracking-wider text-white/45 font-semibold">Permintaan Revisi Klien</div>
                            <p class="text-sm text-white/90 leading-relaxed">{{ $rev->isi_revisi }}</p>
                        </div>

                        @if ($rev->catatan_owner)
                            <div class="rounded-2xl bg-[#1d8ff2]/10 border border-[#1d8ff2]/30 p-4 text-xs text-white/85">
                                <span class="font-semibold text-sky-300">Arahan Owner:</span> {{ $rev->catatan_owner }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection