@php
    $kelas = [
        'lunas' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/35',
        'menunggu_verifikasi' => 'bg-amber-500/20 text-amber-200 border-amber-400/35',
        'ditahan' => 'bg-rose-500/20 text-rose-200 border-rose-400/35',
        'belum_bayar' => 'bg-slate-500/25 text-slate-200 border-slate-400/35',
    ][$p->status] ?? 'bg-slate-500/25 text-slate-200 border-slate-400/35';
    if ($p->is_pengecualian) $kelas = 'bg-violet-500/20 text-violet-200 border-violet-400/35';
@endphp
<span class="px-2.5 py-1 rounded-full text-[11px] font-semibold border whitespace-nowrap {{ $kelas }}">{{ $p->status_label }}</span>
