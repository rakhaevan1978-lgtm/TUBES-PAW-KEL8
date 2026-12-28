@extends('layouts.public')

@section('title', 'Track Order & Revisi — Envy Studio')

@section('content')
<main class="flex-1 w-full max-w-4xl mx-auto px-5 sm:px-10 py-10 space-y-6">

    <!-- Header & Tombol Kembali -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full glass-pill text-[11px] text-sky-300 mb-2">
                Live Tracking &amp; Revisi · Envy Studio
            </span>
            <h1 class="text-3xl sm:text-4xl font-medium tracking-[-0.02em] text-white">
                Track Order &amp; Revisi Klien
            </h1>
            <p class="text-sm text-white/70 mt-1">
                Pantau progres desain tanpa login menggunakan Order ID dan Nomor WhatsApp terdaftar.
            </p>
        </div>
        <a href="{{ route('home') }}" class="px-4 py-2 rounded-full glass-pill text-xs font-medium text-white hover:bg-white/15 self-start transition">
            ← Kembali ke Home
        </a>
    </div>

    <!-- Form Pencarian Order (KF-12) -->
    <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white/15 space-y-5">
        <form action="{{ route('public.track.search') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_order" class="block text-sm font-medium tracking-normal text-white/75 mb-2">
                        Order ID
                    </label>
                    <input type="text" id="kode_order" name="kode_order"
                        value="{{ old('kode_order', $order->kode_order ?? '') }}"
                        placeholder="Contoh: ORD-202612-001"
                        required
                        class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition" />
                    @error('kode_order')
                        <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nomor_whatsapp" class="block text-sm font-medium tracking-normal text-white/75 mb-2">
                        Nomor WhatsApp
                    </label>
                    <input type="text" id="nomor_whatsapp" name="nomor_whatsapp"
                        value="{{ old('nomor_whatsapp', $order->klien->nomor_whatsapp ?? '') }}"
                        placeholder="Contoh: 081234567890"
                        required
                        class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition" />
                    @error('nomor_whatsapp')
                        <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @error('not_found')
                <div class="rounded-2xl bg-rose-500/15 border border-rose-500/35 px-4 py-3 text-xs text-rose-200 flex items-center gap-2.5">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400 shrink-0"></i>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            <div class="flex justify-end">
                <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs sm:text-sm font-semibold transition">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>Cek Status Order</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Alert Sukses / Error Pengajuan Revisi -->
    @if (session('success'))
        <div class="rounded-2xl bg-emerald-500/15 border border-emerald-500/35 px-5 py-4 text-xs sm:text-sm text-emerald-200 flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @error('revisi_error')
        <div class="rounded-2xl bg-rose-500/15 border border-rose-500/35 px-5 py-4 text-xs sm:text-sm text-rose-200 flex items-center gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-400 shrink-0"></i>
            <span>{{ $message }}</span>
        </div>
    @enderror

    <!-- Hasil Pencarian Order -->
    @isset($order)
        @php
            $statusMap = [
                'menunggu_pembayaran' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-amber-500/15 text-amber-300 border-amber-500/35'],
                'antrian'             => ['label' => 'Dalam Antrian', 'class' => 'bg-slate-500/20 text-slate-200 border-slate-400/35'],
                'dikerjakan'          => ['label' => 'Sedang Dikerjakan', 'class' => 'bg-sky-500/15 text-sky-300 border-sky-500/35'],
                'revisi'              => ['label' => 'Proses Revisi', 'class' => 'bg-purple-500/15 text-purple-300 border-purple-500/35'],
                'selesai'             => ['label' => 'Selesai', 'class' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/35'],
            ];
            $currentStatus = $statusMap[$order->status] ?? ['label' => ucfirst($order->status), 'class' => 'bg-white/10 text-white border-white/20'];

            $tahapList = [
                'sketsa'     => '1. Sketsa',
                'finishing'  => '2. Finishing',
                'final_file' => '3. Final File',
            ];
            $tahapKeys = array_keys($tahapList);
            $activeTahapIdx = $order->tahap ? array_search($order->tahap, $tahapKeys, true) : -1;
        @endphp

        <!-- Kartu Detail & Timeline Tahap Order -->
        <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white/15 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-white/10 pb-5">
                <div>
                    <div class="text-xs tracking-normal font-medium">
                        {{ $order->kode_order }} · {{ $order->layanan->nama_layanan ?? 'Layanan Desain' }}
                    </div>
                    <h2 class="text-xl sm:text-2xl font-medium text-white mt-1">{{ $order->judul }}</h2>
                    @if ($order->subjudul)
                        <p class="text-xs text-white/60 mt-0.5">{{ $order->subjudul }}</p>
                    @endif
                </div>

                <span class="self-start sm:self-center px-4 py-1.5 rounded-full border text-xs font-semibold {{ $currentStatus['class'] }}">
                    {{ $currentStatus['label'] }}
                </span>
            </div>

            <!-- Timeline Tahapan Pengerjaan -->
            <div class="space-y-2.5">
                <div class="text-xs tracking-normal font-medium">Timeline Tahap Pengerjaan</div>
                <div class="grid grid-cols-3 gap-3">
                    @foreach ($tahapList as $key => $label)
                        @php
                            $idx = array_search($key, $tahapKeys, true);
                            $isPassed = $activeTahapIdx !== false && $activeTahapIdx >= $idx;
                            $isCurrent = $order->tahap === $key;
                        @endphp
                        <div class="rounded-2xl px-4 py-3 border text-xs font-semibold transition {{ $isCurrent ? 'bg-[#1d8ff2]/20 border-[#1d8ff2] text-white' : ($isPassed ? 'bg-white/[0.06] border-white/20 text-white/85' : 'bg-white/[0.02] border-white/10 text-white/40') }}">
                            {{ $label }}
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Informasi Klien, Desainer & Deadline -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-white/[0.03] border border-white/[0.08] p-4">
                    <div class="text-[11px] text-white/50">Nama Klien</div>
                    <div class="text-sm font-semibold text-white mt-1">{{ $order->klien->nama ?? '-' }}</div>
                </div>
                <div class="rounded-2xl bg-white/[0.03] border border-white/[0.08] p-4">
                    <div class="text-[11px] text-white/50">Desainer</div>
                    <div class="text-sm font-semibold text-white mt-1">{{ $order->desainer->name ?? 'Belum ditentukan' }}</div>
                </div>
                <div class="rounded-2xl bg-white/[0.03] border border-white/[0.08] p-4">
                    <div class="text-[11px] text-white/50">Deadline</div>
                    <div class="text-sm font-semibold text-white mt-1">
                        {{ $order->deadline ? $order->deadline->format('d M Y') : '-' }}
                    </div>
                </div>
            </div>

            <!-- Pratinjau Desain Terbaru & Link Hasil Desain -->
            @php
                $batasAksesHasil = $order->selesai_pada?->copy()->addDays(7);
                $bisaAksesHasil = $order->link_hasil
                    && $order->status === 'selesai'
                    && $batasAksesHasil
                    && $batasAksesHasil->isFuture();

                $sedangBerjalan = in_array($order->status, ['dikerjakan', 'revisi'], true);
                $tautanPratinjau = $order->link_preview
                    ?: ($order->tahap === 'final_file' ? $order->link_hasil : null);
                $isGambarPratinjau = $tautanPratinjau
                    && preg_match('/\.(png|jpe?g|webp|gif)(\?.*)?$/i', $tautanPratinjau);
                $adaPratinjau = !empty($tautanPratinjau);
                $dalamMasaGaransi = $order->status === 'selesai'
                    && $batasAksesHasil
                    && $batasAksesHasil->isFuture();
                $bisaKirimRevisi = (
                    $sedangBerjalan
                    && in_array($order->tahap, ['sketsa', 'finishing', 'final_file'], true)
                    && $adaPratinjau
                ) || $dalamMasaGaransi;
            @endphp

            @if ($sedangBerjalan)
                @if ($adaPratinjau)
                    <div class="rounded-2xl bg-[#1d8ff2]/10 border border-[#1d8ff2]/35 p-4 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#1d8ff2]/20 text-sky-300 flex items-center justify-center shrink-0">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-white">Pratinjau Desain Terbaru</div>
                                    <div class="text-[11px] text-white/65">
                                        Pratinjau untuk tahap <span class="text-white font-medium">{{ ucfirst(str_replace('_', ' ', $order->tahap ?? 'pengerjaan')) }}</span>. Silakan periksa sebelum mengirim revisi.
                                    </div>
                                </div>
                            </div>
                            <a href="{{ $tautanPratinjau }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs font-semibold transition shrink-0">
                                <span>Lihat Pratinjau</span>
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>

                        @if ($isGambarPratinjau)
                            <div class="rounded-xl overflow-hidden border border-white/10 bg-[#050811]/70 p-2">
                                <img src="{{ $tautanPratinjau }}" alt="Pratinjau desain {{ $order->kode_order }}"
                                    onerror="this.parentElement.style.display='none'"
                                    class="max-h-72 w-auto mx-auto rounded-lg object-contain" />
                            </div>
                        @endif
                    </div>
                @else
                    <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4 flex items-center gap-3 text-xs text-white/65">
                        <i data-lucide="hourglass" class="w-4 h-4 text-sky-300 shrink-0"></i>
                        <span>Desainer sedang menyiapkan pratinjau desain. Tautan pratinjau akan muncul di sini setelah diunggah oleh desainer.</span>
                    </div>
                @endif
            @endif

            @if ($bisaAksesHasil)
                <div class="rounded-2xl bg-[#1d8ff2]/10 border border-[#1d8ff2]/35 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#1d8ff2]/20 text-sky-300 flex items-center justify-center shrink-0">
                            <i data-lucide="folder-check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-white">Hasil Desain Tersedia</div>
                            <div class="text-[11px] text-white/60">
                                Tautan dapat diakses hingga {{ $batasAksesHasil->locale('id')->translatedFormat('d M Y, H:i') }} WIB (garansi revisi 7 hari).
                            </div>
                        </div>
                    </div>
                    <a href="{{ $order->link_hasil }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs font-semibold transition shrink-0">
                        <span>Buka Link Hasil</span>
                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            @elseif ($order->status === 'selesai' && $order->link_hasil && $batasAksesHasil && $batasAksesHasil->isPast())
                <div class="rounded-2xl bg-white/[0.04] border border-white/10 p-4 text-xs text-white/60">
                    Masa akses tautan hasil (7 hari sejak selesai) telah berakhir. Hubungi admin Envy Studio jika membutuhkan salinan ulang.
                </div>
            @endif
        </div>

        <!-- Form Pengajuan Revisi Klien (KF-13) -->
        @if ($bisaKirimRevisi)
            <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white/15 space-y-5">
                <div>
                    <div class="text-xs tracking-normal font-medium">Ajukan Revisi</div>
                    <h3 class="text-lg font-medium text-white mt-0.5">Form Catatan Revisi Klien</h3>
                    <p class="text-xs text-white/60 mt-1">
                        Revisi dicatat pada tahap <span class="text-white font-medium">{{ ucfirst(str_replace('_', ' ', $order->tahap)) }}</span> dan menunggu penilaian Owner.
                    </p>
                </div>

                <form action="{{ route('public.track.revisi', $order->kode_order) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="nomor_whatsapp" value="{{ $order->klien->nomor_whatsapp }}" />

                    <div>
                        <label for="isi_revisi" class="block text-xs font-semibold text-white/80 mb-2">
                            Isi Revisi <span class="text-white/45 font-normal">(Minimal 10 karakter)</span>
                        </label>
                        <textarea id="isi_revisi" name="isi_revisi" rows="4" minlength="10" maxlength="1000" required
                            placeholder="Jelaskan detail revisi yang Anda inginkan (minimal 10 karakter)..."
                            class="w-full px-4 py-3 rounded-2xl bg-[#050811]/90 border border-white/15 text-sm text-white placeholder-white/35 focus:outline-none focus:border-[#1d8ff2] transition">{{ old('isi_revisi', request()->input('isi_revisi')) }}</textarea>
                        @error('isi_revisi')
                            <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#1d8ff2] hover:bg-[#167bd4] text-white text-xs sm:text-sm font-semibold transition">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Kirim Revisi</span>
                        </button>
                    </div>
                </form>
            </div>
        @elseif ($sedangBerjalan)
            <div class="glass-card rounded-3xl p-6 border border-white/15 flex items-center gap-3 text-xs sm:text-sm text-white/70">
                <i data-lucide="lock" class="w-4 h-4 text-amber-300 shrink-0"></i>
                <span>Form pengajuan revisi akan aktif setelah desainer menambahkan tautan pratinjau desain.</span>
            </div>
        @endif

        <!-- Riwayat Revisi Order -->
        <div class="glass-card rounded-3xl p-6 sm:p-8 border border-white/15 space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs tracking-normal font-medium">Log Revisi</div>
                    <h3 class="text-lg font-medium text-white mt-0.5">Riwayat Pengajuan Revisi</h3>
                </div>
                <span class="px-3 py-1 rounded-full glass-pill text-xs text-white/80">
                    {{ $order->revisi->count() }} Revisi
                </span>
            </div>

            @if ($order->revisi->isEmpty())
                <div class="rounded-2xl bg-white/[0.02] border border-white/10 p-6 text-center text-xs text-white/50">
                    Belum ada riwayat pengajuan revisi untuk order ini.
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($order->revisi as $rev)
                        @php
                            $keputusanBadge = match ($rev->keputusan) {
                                'diterima' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/35',
                                'ditolak'  => 'bg-rose-500/15 text-rose-300 border-rose-500/35',
                                default    => 'bg-amber-500/15 text-amber-300 border-amber-500/35',
                            };
                        @endphp
                        <div class="rounded-2xl bg-white/[0.03] border border-white/10 p-5 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2 text-[11px]">
                                    <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-white/80 font-medium">
                                        Tahap: {{ str_replace('_', ' ', $rev->tahap_saat_ini) }}
                                    </span>
                                    @if ($rev->jenis)
                                        <span class="px-2.5 py-0.5 rounded-full bg-sky-500/15 text-sky-300 border border-sky-500/30 font-medium capitalize">
                                            {{ str_replace('_', ' ', $rev->jenis) }}
                                        </span>
                                    @endif
                                    <span class="text-white/45">{{ $rev->created_at?->format('d M Y, H:i') }}</span>
                                </div>

                                <span class="px-3 py-1 rounded-full border text-[11px] font-semibold capitalize {{ $keputusanBadge }}">
                                    {{ $rev->keputusan }}
                                </span>
                            </div>

                            <p class="text-sm text-white/90 leading-relaxed">{{ $rev->isi_revisi }}</p>

                            @if ($rev->catatan_owner)
                                <div class="rounded-xl bg-[#050811]/80 border border-white/10 px-4 py-3 text-xs text-white/75">
                                    <span class="font-semibold text-sky-300">Catatan Owner:</span> {{ $rev->catatan_owner }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endisset

</main>
@endsection

@push('scripts')
<script>
    if (window.lucide) {
        lucide.createIcons();
    }
</script>
@endpush