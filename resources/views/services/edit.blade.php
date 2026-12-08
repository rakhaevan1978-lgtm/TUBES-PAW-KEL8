@extends('layouts.app')

@section('title', "Edit Layanan {$service->nama_layanan} — Envy Studio")

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-medium tracking-[-0.02em]">Edit Layanan</h1>
    </div>
    <a href="{{ route('services.index') }}" class="px-4 py-2 rounded-full glass-pill text-xs font-medium text-white/80 hover:text-white self-start transition">← Kembali</a>
  </div>

  <form action="{{ route('services.update', $service) }}" method="POST" enctype="multipart/form-data" class="glass-card rounded-2xl p-6 sm:p-8 border border-white/15 space-y-6">
    @csrf
    @method('PUT')
    @include('services._form')
    <div class="pt-2 flex justify-end gap-3">
      <a href="{{ route('services.index') }}" class="px-5 py-2.5 rounded-full glass-pill text-xs sm:text-sm font-medium text-white/80 hover:text-white transition">Batal</a>
      <button type="submit" class="px-6 py-2.5 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs sm:text-sm font-semibold transition">Simpan Perubahan</button>
    </div>
  </form>
</div>
@endsection