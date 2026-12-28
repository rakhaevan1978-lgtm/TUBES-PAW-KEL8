@extends('layouts.public')

@section('title', 'Layanan & Form Order — Envy Studio')

@section('content')
<main class="flex-1 w-full max-w-5xl mx-auto px-5 sm:px-10 py-10 space-y-8">
  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <span class="inline-block px-3 py-1 rounded-full glass-pill text-[11px] text-sky-300 mb-2">
        Katalog Layanan &amp; Order Publik · Envy Studio
      </span>
      <h1 class="text-3xl sm:text-4xl font-medium tracking-[-0.02em] text-white">
        Layanan &amp; Form Order
      </h1>
      <p class="text-sm text-white/70 mt-1">
        Pilih layanan desain, lengkapi brief proyek Anda tanpa perlu login, dan dapatkan Order ID otomatis untuk pelacakan.
      </p>
    </div>
    <div class="flex items-center gap-2 self-start sm:self-end shrink-0">
      <a href="{{ route('public.track') }}" class="px-4 py-2 rounded-full glass-pill text-xs font-medium text-white/85 hover:text-white hover:bg-white/15 transition">
        Track Order
      </a>
      <a href="{{ route('home') }}" class="px-4 py-2 rounded-full glass-pill text-xs font-medium text-white/85 hover:text-white hover:bg-white/15 transition">
        ← Beranda
      </a>
    </div>
  </div>

  <!-- Konfirmasi Order Berhasil -->
  @if(session('order_created'))
    @php($created = session('order_created'))
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-emerald-400/40 bg-emerald-500/10 space-y-5">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3.5">
          <div class="w-11 h-11 rounded-2xl bg-emerald-500/20 border border-emerald-400/40 flex items-center justify-center shrink-0">
            <i data-lucide="check-circle-2" class="w-6 h-6 text-emerald-300"></i>
          </div>
          <div>
            <div class="text-xs uppercase tracking-wider text-emerald-300 font-semibold">Order Berhasil Dikirim</div>
            <h2 class="text-xl sm:text-2xl font-semibold text-white mt-0.5">{{ $created['judul'] }}</h2>
            <p class="text-xs sm:text-sm text-white/75 mt-1">
              Simpan Order ID dan Nomor WhatsApp Anda untuk memantau progres pengerjaan serta mengirim revisi.
            </p>
          </div>
        </div>
        <div class="glass-pill rounded-2xl px-4 py-3 text-left sm:text-right shrink-0">
          <div class="text-[11px] uppercase tracking-wider text-white/55">Order ID Anda</div>
          <div class="text-lg sm:text-xl font-mono font-semibold text-sky-300">{{ $created['kode_order'] }}</div>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 pt-2 border-t border-white/10 text-xs">
        <div class="rounded-2xl bg-white/5 px-4 py-3">
          <div class="text-white/50">Klien</div>
          <div class="font-medium text-white mt-0.5">{{ $created['nama_klien'] }}</div>
          <div class="text-white/60 font-mono text-[11px]">{{ $created['nomor_whatsapp'] }}</div>
        </div>
        <div class="rounded-2xl bg-white/5 px-4 py-3">
          <div class="text-white/50">Layanan</div>
          <div class="font-medium text-white mt-0.5">{{ $created['layanan'] }}</div>
        </div>
        <div class="rounded-2xl bg-white/5 px-4 py-3">
          <div class="text-white/50">Deadline</div>
          <div class="font-medium text-white mt-0.5">{{ $created['deadline'] }}</div>
        </div>
        <div class="rounded-2xl bg-white/5 px-4 py-3">
          <div class="text-white/50">Estimasi Harga Standar</div>
          <div class="font-medium text-sky-300 mt-0.5">Rp {{ number_format((float) $created['harga_standar'], 0, ',', '.') }}</div>
        </div>
      </div>

      <div class="flex flex-wrap items-center gap-3 pt-1">
        <a href="{{ route('public.track') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs sm:text-sm font-semibold transition">
          <i data-lucide="radar" class="w-4 h-4"></i>
          <span>Lacak Status Order</span>
        </a>
        <a href="https://wa.me/6281528535041?text={{ urlencode('Halo Envy Studio, saya baru saja mengirim order dengan ID ' . $created['kode_order'] . ' (' . $created['judul'] . '). Mohon info pembayarannya.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full glass-pill text-white text-xs sm:text-sm font-medium hover:bg-white/15 transition">
          <i data-lucide="message-circle" class="w-4 h-4 text-emerald-400"></i>
          <span>Konfirmasi via WhatsApp</span>
        </a>
      </div>
    </div>
  @endif

  @if($errors->any())
    <div class="rounded-2xl bg-rose-500/15 border border-rose-400/35 px-5 py-4 text-xs sm:text-sm text-rose-200 space-y-1">
      <div class="font-semibold flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-300"></i>
        <span>Periksa kembali isian formulir Anda:</span>
      </div>
      <ul class="list-disc list-inside text-xs text-rose-200/90 space-y-0.5">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('public.order.store') }}" method="POST" class="space-y-8">
    @csrf

    <!-- Step 1: Katalog Layanan -->
    <section class="space-y-4">
      <div class="flex items-center justify-between gap-2">
        <div>
          <h2 class="text-lg sm:text-xl font-medium text-white">1. Pilih Layanan Desain</h2>
          <p class="text-xs text-white/60">Klik salah satu paket layanan aktif di bawah ini.</p>
        </div>
        @error('layanan_id')
          <span class="text-xs text-rose-400">{{ $message }}</span>
        @enderror
      </div>

      @if($services->isEmpty())
        <div class="glass-card rounded-3xl p-8 text-center text-sm text-white/65 border border-white/15">
          Belum ada layanan aktif yang tersedia saat ini. Silakan hubungi admin studio.
        </div>
      @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          @foreach($services as $service)
            @php($isSelected = (string) $selectedServiceId === (string) $service->id)
            <label class="service-option group cursor-pointer block rounded-3xl glass-card p-5 border transition {{ $isSelected ? 'border-[#2B83FF] bg-blue-500/15 ring-1 ring-[#2B83FF]' : 'border-white/15 hover:border-white/35' }}">
              <input
                type="radio"
                name="layanan_id"
                value="{{ $service->id }}"
                data-estimasi="{{ $service->estimasi_hari ?? 3 }}"
                class="sr-only service-radio"
                @checked($isSelected)
                required
              />
              <div class="flex items-start justify-between gap-3">
                <div>
                  <h3 class="text-base font-semibold text-white group-hover:text-sky-200 transition">{{ $service->nama_layanan }}</h3>
                  <div class="mt-1 flex items-baseline gap-1.5">
                    <span class="text-lg font-bold text-sky-300">Rp {{ number_format((float) $service->harga_standar, 0, ',', '.') }}</span>
                    @if($service->satuan)
                      <span class="text-xs text-white/55">/ {{ $service->satuan }}</span>
                    @endif
                  </div>
                </div>
                <span class="service-check w-6 h-6 rounded-full border flex items-center justify-center shrink-0 transition {{ $isSelected ? 'bg-[#1d8ff2] border-[#1d8ff2] text-white' : 'border-white/25 text-transparent' }}">
                  <i data-lucide="check" class="w-3.5 h-3.5"></i>
                </span>
              </div>

              @if($service->deskripsi)
                <p class="text-xs text-white/65 mt-3 leading-relaxed">{{ $service->deskripsi }}</p>
              @endif

              @if($service->estimasi_hari)
                <div class="mt-4 pt-3 border-t border-white/10 flex items-center gap-1.5 text-[11px] text-white/60">
                  <i data-lucide="clock" class="w-3.5 h-3.5 text-sky-300"></i>
                  <span>Estimasi pengerjaan {{ $service->estimasi_hari }} hari</span>
                </div>
              @endif
            </label>
          @endforeach
        </div>
      @endif
    </section>

    <!-- Step 2: Data Klien & Brief Terstruktur -->
    <section class="glass-card rounded-3xl p-6 sm:p-8 border border-white/15 space-y-6">
      <div>
        <h2 class="text-lg sm:text-xl font-medium text-white">2. Data Pemesan &amp; Brief Desain</h2>
        <p class="text-xs text-white/60 mt-0.5">Jika Anda pernah memesan sebelumnya, gunakan nomor WhatsApp yang sama agar riwayat order terhubung otomatis.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label for="nama" class="block text-xs sm:text-sm font-medium text-white/80 mb-2">Nama Lengkap <span class="text-rose-400">*</span></label>
          <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Andi Pratama" required
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition" />
          @error('nama') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="nomor_whatsapp" class="block text-xs sm:text-sm font-medium text-white/80 mb-2">Nomor WhatsApp <span class="text-rose-400">*</span></label>
          <input type="text" id="nomor_whatsapp" name="nomor_whatsapp" value="{{ old('nomor_whatsapp') }}" placeholder="Contoh: 081234567890" required
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition" />
          @error('nomor_whatsapp') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
          @error('nomor_whatsapp_normalized') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="email" class="block text-xs sm:text-sm font-medium text-white/80 mb-2">Email <span class="text-white/40 font-normal">(Opsional)</span></label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition" />
          @error('email') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
      </div>

      <div class="pt-4 border-t border-white/10 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="judul" class="block text-xs sm:text-sm font-medium text-white/80 mb-2">Judul Desain / Proyek <span class="text-rose-400">*</span></label>
          <input type="text" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Logo Tim Garuda Esports" required
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition" />
          @error('judul') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="subjudul" class="block text-xs sm:text-sm font-medium text-white/80 mb-2">Subjudul / Tagline <span class="text-white/40 font-normal">(Opsional)</span></label>
          <input type="text" id="subjudul" name="subjudul" value="{{ old('subjudul') }}" placeholder="Contoh: Rise Above The Rest"
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition" />
          @error('subjudul') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="warna_tema" class="block text-xs sm:text-sm font-medium text-white/80 mb-2">Warna Tema <span class="text-rose-400">*</span></label>
          <input type="text" id="warna_tema" name="warna_tema" value="{{ old('warna_tema') }}" placeholder="Contoh: Biru Cobalt, Hitam, Putih" required
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition" />
          @error('warna_tema') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
          <label for="deadline" class="block text-xs sm:text-sm font-medium text-white/80 mb-2">Deadline Diharapkan <span class="text-rose-400">*</span></label>
          <input type="date" id="deadline" name="deadline" value="{{ old('deadline', now()->addDays(3)->toDateString()) }}" min="{{ now()->toDateString() }}" required
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white focus:outline-none focus:border-[#1d8ff2] transition" />
          @error('deadline') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
          <label for="referensi" class="block text-xs sm:text-sm font-medium text-white/80 mb-2">Tautan Referensi Desain <span class="text-white/40 font-normal">(Opsional · Sangat disarankan jika ada link Pinterest / Google Drive / Behance)</span></label>
          <input type="url" id="referensi" name="referensi" value="{{ old('referensi') }}" placeholder="https://drive.google.com/..."
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition" />
          @error('referensi') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
          <label for="catatan" class="block text-xs sm:text-sm font-medium text-white/80 mb-2">Catatan Konsep & Detail Brief <span class="text-rose-400">*</span></label>
          <textarea id="catatan" name="catatan" rows="4" minlength="10" required placeholder="Jelaskan konsep, gaya visual, elemen wajib, atau ukuran file yang dibutuhkan..."
            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition">{{ old('catatan') }}</textarea>
          @error('catatan') <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p> @enderror
        </div>
      </div>

      <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-xs text-white/55">
          Order yang dikirim akan berstatus <span class="text-amber-300 font-medium">Menunggu Pembayaran</span> hingga diverifikasi oleh Owner.
        </p>
        <button type="submit" @disabled($services->isEmpty())
          class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] disabled:opacity-50 text-white text-xs sm:text-sm font-semibold transition shrink-0 whitespace-nowrap">
          <i data-lucide="send" class="w-4 h-4"></i>
          <span>Kirim Order Sekarang</span>
        </button>
      </div>
    </section>
  </form>
</main>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const options = document.querySelectorAll('.service-option');
    const deadlineInput = document.getElementById('deadline');
    let deadlineTouched = false;

    if (deadlineInput) {
      deadlineInput.addEventListener('change', () => {
        deadlineTouched = true;
      });
    }

    const syncCards = () => {
      options.forEach((card) => {
        const radio = card.querySelector('.service-radio');
        const check = card.querySelector('.service-check');
        if (!radio || !check) return;

        if (radio.checked) {
          card.classList.add('border-[#2B83FF]', 'bg-blue-500/15', 'ring-1', 'ring-[#2B83FF]');
          card.classList.remove('border-white/15');
          check.classList.add('bg-[#1d8ff2]', 'border-[#1d8ff2]', 'text-white');
          check.classList.remove('border-white/25', 'text-transparent');
        } else {
          card.classList.remove('border-[#2B83FF]', 'bg-blue-500/15', 'ring-1', 'ring-[#2B83FF]');
          card.classList.add('border-white/15');
          check.classList.remove('bg-[#1d8ff2]', 'border-[#1d8ff2]', 'text-white');
          check.classList.add('border-white/25', 'text-transparent');
        }
      });
    };

    options.forEach((card) => {
      const radio = card.querySelector('.service-radio');
      if (!radio) return;
      radio.addEventListener('change', () => {
        syncCards();
        if (deadlineInput && !deadlineTouched) {
          const days = parseInt(radio.dataset.estimasi || '3', 10);
          const d = new Date();
          d.setDate(d.getDate() + (isNaN(days) ? 3 : days));
          deadlineInput.value = d.toISOString().split('T')[0];
        }
      });
    });

    syncCards();
  });
</script>
@endpush