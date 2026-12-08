@extends('layouts.app')

@section('title', 'Buat Order Manual — Envy Studio')

@section('content')
@php
  $clientMode = old('client_mode', $selectedClientId ? 'existing' : ($clients->isNotEmpty() ? 'existing' : 'new'));
@endphp

<div class="max-w-4xl mx-auto space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.02em]">Buat Order Manual</h1>
      <p class="text-sm text-white/65 mt-1">Khusus order repeat atau order mendadak yang masuk langsung melalui Owner.</p>
    </div>
    <a href="{{ route('orders.index') }}" class="px-4 py-2 rounded-full glass-pill text-xs font-medium text-white/80 hover:text-white self-start transition">← Kembali ke Daftar Order</a>
  </div>

  @if($errors->any())
    <div class="rounded-2xl bg-rose-500/15 border border-rose-400/35 px-5 py-4 text-xs sm:text-sm text-rose-200 space-y-1">
      <div class="font-semibold">Mohon perbaiki kesalahan berikut:</div>
      <ul class="list-disc list-inside text-xs space-y-0.5">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('orders.store') }}" method="POST" class="glass-card rounded-2xl p-6 sm:p-8 border border-white/15 space-y-6">
    @csrf

    <div class="space-y-4">
      <label class="block text-sm font-medium text-white">1. Data Klien</label>
      <div class="inline-flex rounded-full glass-pill p-1 gap-1">
        <label class="cursor-pointer">
          <input type="radio" name="client_mode" value="existing" class="sr-only peer" @checked($clientMode === 'existing')>
          <span class="block px-4 py-1.5 rounded-full text-xs font-medium text-white/70 peer-checked:bg-[#1d8ff2] peer-checked:text-white transition">Pilih Klien Terdaftar</span>
        </label>
        <label class="cursor-pointer">
          <input type="radio" name="client_mode" value="new" class="sr-only peer" @checked($clientMode === 'new')>
          <span class="block px-4 py-1.5 rounded-full text-xs font-medium text-white/70 peer-checked:bg-[#1d8ff2] peer-checked:text-white transition">+ Klien Baru</span>
        </label>
      </div>

      <div id="panel-existing-client" class="{{ $clientMode === 'existing' ? '' : 'hidden' }}">
        <label for="klien_id" class="block text-xs font-medium text-white/75 mb-2">Pilih Klien <span class="text-rose-400">*</span></label>
        <select id="klien_id" name="klien_id" class="w-full rounded-2xl bg-[#071126] border border-white/15 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#1d8ff2]">
          <option value="">— Pilih Klien —</option>
          @foreach($clients as $client)
            <option value="{{ $client->id }}" @selected((string) $selectedClientId === (string) $client->id)>{{ $client->nama }} ({{ $client->nomor_whatsapp }})</option>
          @endforeach
        </select>
        @error('klien_id') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div id="panel-new-client" class="grid grid-cols-1 sm:grid-cols-2 gap-4 {{ $clientMode === 'new' ? '' : 'hidden' }}">
        <div>
          <label for="nama" class="block text-xs font-medium text-white/75 mb-2">Nama Klien <span class="text-rose-400">*</span></label>
          <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Nama lengkap klien"
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
          @error('nama') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
        <div>
          <label for="nomor_whatsapp" class="block text-xs font-medium text-white/75 mb-2">Nomor WhatsApp <span class="text-rose-400">*</span></label>
          <input type="text" id="nomor_whatsapp" name="nomor_whatsapp" value="{{ old('nomor_whatsapp') }}" placeholder="081234567890"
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
          <label for="catatan_klien" class="block text-xs font-medium text-white/75 mb-2">Catatan Klien (Opsional)</label>
          <input type="text" id="catatan_klien" name="catatan_klien" value="{{ old('catatan_klien') }}" placeholder="Misal: Klien repeat / langganan"
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
        </div>
      </div>
    </div>

    <div class="pt-4 border-t border-white/10 space-y-4">
      <div class="text-sm font-medium text-white">2. Layanan &amp; Kesepakatan Harga</div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="layanan_id" class="block text-xs font-medium text-white/75 mb-2">Pilih Layanan <span class="text-rose-400">*</span></label>
          <select id="layanan_id" name="layanan_id" required class="w-full rounded-2xl bg-[#071126] border border-white/15 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#1d8ff2]">
            <option value="">— Pilih Layanan —</option>
            @foreach($services as $svc)
              <option value="{{ $svc->id }}" @selected((string) old('layanan_id') === (string) $svc->id)>{{ $svc->nama_layanan }} (Rp {{ number_format((float) $svc->harga_standar, 0, ',', '.') }})</option>
            @endforeach
          </select>
          @error('layanan_id') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
        <div>
          <label for="harga_final" class="block text-xs font-medium text-white/75 mb-2">Harga Final (Rp) <span class="text-white/45 font-normal">(Kosongkan jika sesuai standar)</span></label>
          <input type="number" id="harga_final" name="harga_final" value="{{ old('harga_final') }}" min="0" step="1000" placeholder="Otomatis mengikuti harga standar"
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
          @error('harga_final') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
      </div>
    </div>

    <div class="pt-4 border-t border-white/10 space-y-4">
      <div class="text-sm font-medium text-white">3. Brief Terstruktur</div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="judul" class="block text-xs font-medium text-white/75 mb-2">Judul Desain <span class="text-rose-400">*</span></label>
          <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Poster Turnamen MLBB"
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
          @error('judul') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
        <div>
          <label for="subjudul" class="block text-xs font-medium text-white/75 mb-2">Subjudul (Opsional)</label>
          <input type="text" id="subjudul" name="subjudul" value="{{ old('subjudul') }}" placeholder="Teks pendukung / tagline"
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
        </div>
        <div>
          <label for="warna_tema" class="block text-xs font-medium text-white/75 mb-2">Warna Tema <span class="text-rose-400">*</span></label>
          <input type="text" id="warna_tema" name="warna_tema" value="{{ old('warna_tema') }}" placeholder="Contoh: Hitam & Emas" required
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
          @error('warna_tema') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
        <div>
          <label for="deadline" class="block text-xs font-medium text-white/75 mb-2">Deadline <span class="text-rose-400">*</span></label>
          <input type="date" id="deadline" name="deadline" value="{{ old('deadline', now()->addDays(3)->toDateString()) }}" required
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white focus:outline-none focus:border-[#1d8ff2]" />
          @error('deadline') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
        <div class="sm:col-span-2">
          <label for="referensi" class="block text-xs font-medium text-white/75 mb-2">Tautan Referensi Desain <span class="text-white/40 font-normal">(Opsional · Link Pinterest / Google Drive / Behance)</span></label>
          <input type="url" id="referensi" name="referensi" value="{{ old('referensi') }}" placeholder="https://..."
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]" />
          @error('referensi') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
        <div class="sm:col-span-2">
          <label for="catatan" class="block text-xs font-medium text-white/75 mb-2">Catatan Konsep & Detail Brief <span class="text-rose-400">*</span></label>
          <textarea id="catatan" name="catatan" rows="3" minlength="10" required placeholder="Detail konsep, ukuran, atau permintaan khusus..."
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2]">{{ old('catatan') }}</textarea>
          @error('catatan') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
      </div>
    </div>

    <div class="pt-2 flex justify-end gap-3">
      <a href="{{ route('orders.index') }}" class="px-5 py-2.5 rounded-full glass-pill text-xs sm:text-sm font-medium text-white/80 hover:text-white transition">Batal</a>
      <button type="submit" class="px-6 py-2.5 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs sm:text-sm font-semibold transition">Simpan Order Manual</button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const radios = document.querySelectorAll('input[name="client_mode"]');
    const existingPanel = document.getElementById('panel-existing-client');
    const newPanel = document.getElementById('panel-new-client');
    const toggleMode = () => {
      const checked = document.querySelector('input[name="client_mode"]:checked')?.value;
      existingPanel.classList.toggle('hidden', checked === 'new');
      newPanel.classList.toggle('hidden', checked !== 'new');
    };
    radios.forEach((r) => r.addEventListener('change', toggleMode));
    toggleMode();
  });
</script>
@endpush