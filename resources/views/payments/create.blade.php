@extends('layouts.app')

@section('title', 'Catat Pembayaran — Envy Studio')

@section('content')
@php
  $inp = 'w-full rounded-xl bg-white/5 border border-white/15 px-3.5 py-2.5 text-sm text-white placeholder-white/40 focus:outline-none focus:border-sky-400';
  $sel = 'w-full rounded-xl bg-[#0a1328] border border-white/15 px-3 py-2.5 text-sm text-white focus:outline-none focus:border-sky-400';
  $lbl = 'block text-xs text-white/70 mb-1.5';
  $err = 'text-xs text-rose-300 mt-1';
@endphp
<div class="space-y-6 max-w-3xl">
  <div>
    <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight">Catat Pembayaran</h1>
    <p class="text-sm text-white/65 mt-1">Isi nominal, metode, dan bukti bayar untuk satu order. Status awal: menunggu verifikasi.</p>
  </div>

  @if ($errors->any())
    <div class="rounded-2xl bg-rose-500/15 border border-rose-400/35 px-4 py-3 text-sm text-rose-200">
      <ul class="list-disc list-inside">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('payments.store') }}" class="glass-card rounded-3xl border border-white/10 p-6 space-y-5">
    @csrf
    <div>
      <label for="order_id" class="{{ $lbl }}">Order *</label>
      <select name="order_id" id="order_id" required class="{{ $sel }}">
        <option value="">— Pilih order —</option>
        @foreach ($orders as $o)
          <option value="{{ $o->id }}" @selected(old('order_id', $order_id) == $o->id)>
            {{ $o->kode_order }} · {{ $o->klien?->nama ?? '—' }} · {{ $o->layanan?->nama_layanan ?? '—' }}
          </option>
        @endforeach
      </select>
      @error('order_id') <div class="{{ $err }}">{{ $message }}</div> @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label for="nominal_diterima" class="{{ $lbl }}">Nominal Diterima (Rp) *</label>
        <input type="number" min="0" step="1" name="nominal_diterima" id="nominal_diterima" value="{{ old('nominal_diterima') }}" required class="{{ $inp }}">
        @error('nominal_diterima') <div class="{{ $err }}">{{ $message }}</div> @enderror
      </div>
      <div>
        <label for="tanggal_bayar" class="{{ $lbl }}">Tanggal Bayar *</label>
        <input type="date" name="tanggal_bayar" id="tanggal_bayar" max="{{ now()->toDateString() }}" value="{{ old('tanggal_bayar', now()->toDateString()) }}" required class="{{ $inp }}">
        @error('tanggal_bayar') <div class="{{ $err }}">{{ $message }}</div> @enderror
      </div>
    </div>

    <div>
      <span class="{{ $lbl }}">Metode *</span>
      <div class="flex flex-wrap gap-2">
        @foreach (\App\Models\Pembayaran::METODE as $k => $v)
          <label class="pill-chk cursor-pointer">
            <input type="radio" name="metode" value="{{ $k }}" class="sr-only" @checked(old('metode') === $k) required>
            <span class="inline-block px-4 py-2 rounded-full text-xs border border-white/20 bg-white/5 text-white/80">{{ $v }}</span>
          </label>
        @endforeach
      </div>
      @error('metode') <div class="{{ $err }}">{{ $message }}</div> @enderror
    </div>

    <div>
      <label for="bukti_catatan" class="{{ $lbl }}">Catatan / Tautan Bukti</label>
      <input type="text" name="bukti_catatan" id="bukti_catatan" maxlength="255" value="{{ old('bukti_catatan') }}" placeholder="https://... atau catatan (mis. nama pengirim)" class="{{ $inp }}">
      @error('bukti_catatan') <div class="{{ $err }}">{{ $message }}</div> @enderror
    </div>

    <label class="flex items-start gap-2.5 text-sm text-white/85 cursor-pointer">
      <input type="checkbox" name="is_pengecualian" id="is_pengecualian" value="1" @checked(old('is_pengecualian')) class="mt-1 accent-sky-400">
      <span>Tandai pengecualian bayar di muka (klien langganan / teman owner)</span>
    </label>

    <div id="blok-alasan" class="{{ old('is_pengecualian') ? '' : 'hidden' }}">
      <label for="alasan_pengecualian" class="{{ $lbl }}">Alasan Pengecualian *</label>
      <input type="text" name="alasan_pengecualian" id="alasan_pengecualian" maxlength="255" value="{{ old('alasan_pengecualian') }}" class="{{ $inp }}">
      @error('alasan_pengecualian') <div class="{{ $err }}">{{ $message }}</div> @enderror
    </div>

    <div class="flex gap-3 pt-2">
      <a href="{{ route('payments.index') }}" class="px-5 py-2.5 rounded-full glass-pill text-white/85 text-sm font-semibold">Batal</a>
      <button type="submit" class="px-6 py-2.5 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-sm font-semibold transition shadow-lg shadow-blue-500/20">Simpan Pembayaran</button>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
  const cek = document.getElementById('is_pengecualian');
  const blok = document.getElementById('blok-alasan');
  cek.addEventListener('change', () => blok.classList.toggle('hidden', !cek.checked));
</script>
@endpush
