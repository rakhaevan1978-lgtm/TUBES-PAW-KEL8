@extends('layouts.app')

@section('title', "Edit Order {$order->kode_order} — Envy Studio")

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <span class="inline-block px-3 py-1 rounded-full glass-pill text-[11px] font-mono text-sky-300 mb-2">{{ $order->kode_order }}</span>
      <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.02em]">Edit Brief &amp; Harga Order</h1>
      <p class="text-sm text-white/65 mt-1">Perbarui detail brief desain atau tetapkan harga final yang disepakati dengan klien.</p>
    </div>
    <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 rounded-full glass-pill text-xs font-medium text-white/80 hover:text-white self-start transition">← Kembali ke Detail</a>
  </div>

  @if($errors->any())
    <div class="rounded-2xl bg-rose-500/15 border border-rose-400/35 px-5 py-4 text-xs sm:text-sm text-rose-200 space-y-1">
      <div class="font-semibold">Periksa kembali data yang dimasukkan:</div>
      <ul class="list-disc list-inside text-xs space-y-0.5">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('orders.update', $order) }}" method="POST" class="glass-card rounded-2xl p-6 sm:p-8 border border-white/15 space-y-6">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label for="klien_id" class="block text-xs font-medium text-white/75 mb-2">Klien <span class="text-rose-400">*</span></label>
        <select id="klien_id" name="klien_id" required class="w-full rounded-2xl bg-[#071126] border border-white/15 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#1d8ff2]">
          @foreach($clients as $client)
            <option value="{{ $client->id }}" @selected((string) old('klien_id', $order->klien_id) === (string) $client->id)>{{ $client->nama }} ({{ $client->nomor_whatsapp }})</option>
          @endforeach
        </select>
        @error('klien_id') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="layanan_id" class="block text-xs font-medium text-white/75 mb-2">Layanan <span class="text-rose-400">*</span></label>
        <select id="layanan_id" name="layanan_id" required class="w-full rounded-2xl bg-[#071126] border border-white/15 px-4 py-3 text-sm text-white focus:outline-none focus:border-[#1d8ff2]">
          @foreach($services as $svc)
            <option value="{{ $svc->id }}" @selected((string) old('layanan_id', $order->layanan_id) === (string) $svc->id)>{{ $svc->nama_layanan }} (Standar: Rp {{ number_format((float) $svc->harga_standar, 0, ',', '.') }})</option>
          @endforeach
        </select>
        @error('layanan_id') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="judul" class="block text-xs font-medium text-white/75 mb-2">Judul Desain <span class="text-rose-400">*</span></label>
        <input type="text" id="judul" name="judul" value="{{ old('judul', $order->judul) }}" required
          class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white focus:outline-none focus:border-[#1d8ff2]" />
        @error('judul') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="subjudul" class="block text-xs font-medium text-white/75 mb-2">Subjudul</label>
        <input type="text" id="subjudul" name="subjudul" value="{{ old('subjudul', $order->subjudul) }}"
          class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white focus:outline-none focus:border-[#1d8ff2]" />
      </div>

      <div>
        <label for="warna_tema" class="block text-xs font-medium text-white/75 mb-2">Warna Tema</label><span class="text-rose-400">*</span>
        <input type="text" id="warna_tema" name="warna_tema" value="{{ old('warna_tema', $order->warna_tema) }}" required
          class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white focus:outline-none focus:border-[#1d8ff2]" />
        @error('warna_tema') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="deadline" class="block text-xs font-medium text-white/75 mb-2">Deadline <span class="text-rose-400">*</span></label>
        <input type="date" id="deadline" name="deadline" value="{{ old('deadline', $order->deadline?->toDateString()) }}" required
          class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white focus:outline-none focus:border-[#1d8ff2]" />
        @error('deadline') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="harga_final" class="block text-xs font-medium text-white/75 mb-2">Harga Final (Rp)</label>
        <input type="number" id="harga_final" name="harga_final" value="{{ old('harga_final', $order->harga_final !== null ? (int) $order->harga_final : '') }}" min="0" step="1000" placeholder="Contoh: {{ (int) ($order->harga_standar ?? 150000) }}"
          class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white focus:outline-none focus:border-[#1d8ff2]" />
        @error('harga_final') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="referensi" class="block text-xs font-medium text-white/75 mb-2">Tautan Referensi</label>
        <input type="url" id="referensi" name="referensi" value="{{ old('referensi', $order->referensi) }}" placeholder="https://..."
          class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white focus:outline-none focus:border-[#1d8ff2]" />
        @error('referensi') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div class="sm:col-span-2">
        <label for="catatan" class="block text-xs font-medium text-white/75 mb-2">Catatan Konsep</label><span class="text-rose-400">*</span>
        <textarea id="catatan" name="catatan" rows="4" required
          class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white focus:outline-none focus:border-[#1d8ff2]">{{ old('catatan', $order->catatan) }}</textarea>
        @error('catatan') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror  
      </div>
    </div>

    <div class="pt-2 flex justify-end gap-3">
      <a href="{{ route('orders.show', $order) }}" class="px-5 py-2.5 rounded-full glass-pill text-xs sm:text-sm font-medium text-white/80 hover:text-white transition">Batal</a>
      <button type="submit" class="px-6 py-2.5 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs sm:text-sm font-semibold transition">Simpan Perubahan</button>
    </div>
  </form>
</div>
@endsection