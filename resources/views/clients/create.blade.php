@extends('layouts.app')

@section('title', 'Tambah Klien — Envy Studio')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <span class="inline-block px-3 py-1 rounded-full glass-pill text-[11px] text-sky-300 mb-2">Peran 2 · Data Master Klien</span>
      <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight">Tambah Klien Baru</h1>
    </div>
    <a href="{{ route('clients.index') }}" class="px-4 py-2 rounded-full glass-pill text-xs font-medium text-white/80 hover:text-white self-start transition">
      ← Kembali
    </a>
  </div>

  <form action="{{ route('clients.store') }}" method="POST" class="glass-card rounded-3xl p-6 sm:p-8 border border-white/15 space-y-5">
    @csrf

    <div>
      <label for="nama" class="block text-xs font-medium text-white/75 mb-2">Nama Lengkap <span class="text-rose-400">*</span></label>
      <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Andi Pratama"
        class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
      @error('nama') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
      <label for="nomor_whatsapp" class="block text-xs font-medium text-white/75 mb-2">Nomor WhatsApp (Unik) <span class="text-rose-400">*</span></label>
      <input type="text" id="nomor_whatsapp" name="nomor_whatsapp" value="{{ old('nomor_whatsapp') }}" required placeholder="081234567890"
        class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
      @error('nomor_whatsapp') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
      @error('nomor_whatsapp_normalized') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
      <label for="email" class="block text-xs font-medium text-white/75 mb-2">Email (Opsional)</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="klien@email.com"
        class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
      @error('email') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
      <label for="catatan" class="block text-xs font-medium text-white/75 mb-2">Catatan (Opsional)</label>
      <textarea id="catatan" name="catatan" rows="3" placeholder="Catatan preferensi atau keterangan klien..."
        class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]">{{ old('catatan') }}</textarea>
      @error('catatan') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div class="pt-2 flex justify-end gap-3">
      <a href="{{ route('clients.index') }}" class="px-5 py-2.5 rounded-full glass-pill text-xs sm:text-sm font-medium text-white/80 hover:text-white transition">Batal</a>
      <button type="submit" class="px-6 py-2.5 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs sm:text-sm font-semibold shadow-lg shadow-blue-500/20 transition">
        Simpan Klien
      </button>
    </div>
  </form>
</div>
@endsection