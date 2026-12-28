<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Laporan Bulanan Envy Studio — {{ $periodeLabel }}</title>
  <link rel="icon" type="image/png" href="{{ asset('images/envy-logo.png') }}" />
  <style>
    @page {
      size: A4 portrait;
      margin: 18mm 16mm;
    }
    * {
      box-sizing: border-box;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }
    body {
      font-family: 'Inter', DejaVu Sans, Arial, Helvetica, sans-serif;
      font-size: 11.5px;
      color: #0f172a;
      margin: 0;
      padding: 20px 24px;
      line-height: 1.5;
      background: #ffffff;
      position: relative;
    }

    /* Watermark Logo Envy Studio di tengah halaman */
    .watermark {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 340px;
      opacity: 0.045;
      pointer-events: none;
      z-index: 0;
    }
    .page-content {
      position: relative;
      z-index: 1;
    }

    /* Bar pratinjau layar (hilang saat dicetak) */
    .print-bar {
      background: #f1f5f9;
      border: 1px solid #cbd5e1;
      padding: 10px 14px;
      margin-bottom: 18px;
      border-radius: 8px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 12px;
      color: #334155;
    }
    .print-btn {
      background: #1266e3;
      color: #ffffff;
      border: none;
      padding: 7px 14px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      font-size: 12px;
    }

    /* Kop Laporan Editorial dengan Logo Panjang */
    .letterhead {
      background: #071126;
      color: #ffffff;
      padding: 16px 20px;
      border-radius: 8px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 22px;
    }
    .letterhead-logo {
      height: 28px;
      width: auto;
      display: block;
    }
    .letterhead-meta {
      text-align: right;
    }
    .letterhead-title {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      color: #ffffff;
      margin: 0;
    }
    .letterhead-sub {
      font-size: 11px;
      color: #93c5fd;
      margin: 2px 0 0;
      font-variant-numeric: tabular-nums;
    }

    /* Strip Ringkasan Tanpa Kotak Berat */
    .summary-strip {
      width: 100%;
      border-collapse: collapse;
      border-top: 1.5px solid #0f172a;
      border-bottom: 1px solid #cbd5e1;
      margin-bottom: 24px;
    }
    .summary-strip td {
      width: 33.33%;
      padding: 12px 14px;
      border-right: 1px solid #e2e8f0;
      vertical-align: top;
    }
    .summary-strip td:last-child {
      border-right: none;
    }
    .summary-label {
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #64748b;
      margin-bottom: 4px;
    }
    .summary-value {
      font-size: 18px;
      font-weight: 700;
      color: #0f172a;
      font-variant-numeric: tabular-nums;
    }
    .summary-value.accent {
      color: #1266e3;
    }

    /* Judul Seksi & Tabel Bersih (Hairline Horizontal) */
    h2 {
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #334155;
      margin: 22px 0 8px;
      font-weight: 700;
    }
    table.data-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 18px;
      font-variant-numeric: tabular-nums;
    }
    table.data-table th {
      border-top: 1.5px solid #0f172a;
      border-bottom: 1px solid #94a3b8;
      padding: 8px 10px;
      text-align: left;
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #475569;
      font-weight: 600;
    }
    table.data-table td {
      border-bottom: 1px solid #e2e8f0;
      padding: 8px 10px;
      text-align: left;
      color: #0f172a;
    }
    table.data-table tfoot td {
      border-top: 1.5px solid #0f172a;
      border-bottom: 1.5px solid #0f172a;
      padding: 9px 10px;
      font-weight: 700;
      background: #f8fafc;
    }
    .text-center { text-align: center !important; }
    .text-right { text-align: right !important; }
    .muted { color: #64748b; }

    .doc-footer {
      margin-top: 28px;
      padding-top: 10px;
      border-top: 1px solid #e2e8f0;
      display: flex;
      justify-content: space-between;
      font-size: 10px;
      color: #64748b;
      font-variant-numeric: tabular-nums;
    }

    @media print {
      .no-print { display: none !important; }
      body { padding: 0; }
    }
  </style>
</head>
<body>
@php
  $rp = fn ($nilai) => 'Rp ' . number_format((float) $nilai, 0, ',', '.');
  $logoFullSrc = !empty($isDompdf)
      ? public_path('images/envy-logo-full.png')
      : asset('images/envy-logo-full.png');
  $logoIconSrc = !empty($isDompdf)
      ? public_path('images/envy-logo.png')
      : asset('images/envy-logo.png');
@endphp

<img src="{{ $logoIconSrc }}" alt="" class="watermark" />

<div class="page-content">
  @if(empty($isDompdf))
    <div class="print-bar no-print">
      <span>Pratinjau Cetak PDF — Pilih <strong>Save as PDF</strong> pada dialog cetak, atau klik tombol di samping.</span>
      <button type="button" class="print-btn" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
  @endif

  <div class="letterhead">
    <img src="{{ $logoFullSrc }}" alt="Envy Studio" class="letterhead-logo" />
    <div class="letterhead-meta">
      <p class="letterhead-title">Laporan Operasional Bulanan</p>
      <p class="letterhead-sub">Periode {{ $periodeLabel }}</p>
    </div>
  </div>

  <table class="summary-strip">
    <tr>
      <td>
        <div class="summary-label">Jumlah Order Masuk</div>
        <div class="summary-value">{{ $jumlahOrder }}</div>
      </td>
      <td>
        <div class="summary-label">Order Selesai</div>
        <div class="summary-value">{{ $orderSelesai }}</div>
      </td>
      <td>
        <div class="summary-label">Pembayaran Masuk (Lunas)</div>
        <div class="summary-value accent">{{ $rp($pembayaranMasuk) }}</div>
      </td>
    </tr>
  </table>

  <h2>1. Rekap Order per Layanan</h2>
  <table class="data-table">
    <thead>
      <tr>
        <th>Nama Layanan</th>
        <th class="text-center">Jumlah Order</th>
        <th class="text-right">Total Harga Final</th>
      </tr>
    </thead>
    <tbody>
      @forelse($orderPerLayanan as $layanan)
        <tr>
          <td>{{ $layanan->nama_layanan }}</td>
          <td class="text-center">{{ $layanan->jumlah_order }}</td>
          <td class="text-right">{{ $rp($layanan->total_harga_final) }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="3" class="text-center muted">Tidak ada data layanan.</td>
        </tr>
      @endforelse
    </tbody>
    @if($orderPerLayanan->isNotEmpty())
      <tfoot>
        <tr>
          <td>Total</td>
          <td class="text-center">{{ $totalOrderLayanan }}</td>
          <td class="text-right">{{ $rp($totalHargaFinalLayanan) }}</td>
        </tr>
      </tfoot>
    @endif
  </table>

  <h2>2. Rekap Order per Desainer</h2>
  <table class="data-table">
    <thead>
      <tr>
        <th>Nama Desainer</th>
        <th class="text-center">Status Akun</th>
        <th class="text-center">Jumlah Order</th>
        <th class="text-center">Jumlah Selesai</th>
      </tr>
    </thead>
    <tbody>
      @forelse($orderPerDesainer as $desainer)
        <tr>
          <td>{{ $desainer->name }}</td>
          <td class="text-center muted">{{ $desainer->is_active ? 'Aktif' : 'Nonaktif' }}</td>
          <td class="text-center">{{ $desainer->jumlah_order }}</td>
          <td class="text-center">{{ $desainer->jumlah_selesai }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="text-center muted">Tidak ada data desainer.</td>
        </tr>
      @endforelse
    </tbody>
    @if($orderPerDesainer->isNotEmpty())
      <tfoot>
        <tr>
          <td colspan="2">Total</td>
          <td class="text-center">{{ $totalOrderDesainer }}</td>
          <td class="text-center">{{ $totalSelesaiDesainer }}</td>
        </tr>
      </tfoot>
    @endif
  </table>

  <div style="margin-top: 16px; padding: 10px 12px; background: #f8fafc; border-left: 2.5px solid #94a3b8; font-size: 10px; color: #475569; line-height: 1.55;">
    <strong>Catatan perhitungan:</strong>
    Pembayaran masuk dihitung dari transaksi berstatus <em>lunas</em> berdasarkan tanggal bayar, sedangkan jumlah order berdasarkan tanggal order dibuat.
    Total harga final bernilai Rp 0 untuk order publik yang harga finalnya belum ditetapkan oleh Owner.
    Tabel order per desainer hanya menghitung order yang sudah ditugaskan; selisih dengan jumlah order berasal dari order yang belum memiliki desainer.
  </div>

  <div class="doc-footer">
    <span>Envy Studio · Laporan Operasional Internal</span>
    <span>Dicetak {{ $dicetakPada->locale('id')->translatedFormat('d F Y, H:i') }} WIB</span>
  </div>
</div>

</body>
</html>