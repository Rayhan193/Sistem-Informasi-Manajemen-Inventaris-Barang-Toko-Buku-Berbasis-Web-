<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris - Toko Buku Pustaka Borneo</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
            margin: 15px;
        }
        .kop {
            border-bottom: 3px double #1b365d;
            padding-bottom: 8px;
            margin-bottom: 14px;
            text-align: center;
        }
        .kop h1 {
            margin: 0;
            font-size: 16px;
            color: #1b365d;
            letter-spacing: 0.5px;
        }
        .kop p {
            margin: 3px 0 0;
            font-size: 10px;
            color: #475569;
        }
        .meta {
            margin-bottom: 12px;
            font-size: 10px;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .summary-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            background-color: #f8fafc;
        }
        h2 {
            font-size: 12px;
            color: #1b365d;
            margin: 14px 0 6px;
            border-left: 4px solid #1b365d;
            padding-left: 6px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.data th, table.data td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            text-align: left;
        }
        table.data th {
            background-color: #1b365d;
            color: #ffffff;
            font-size: 9px;
        }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .badge-aman { color: #15803d; font-weight: bold; }
        .badge-menipis { color: #b45309; font-weight: bold; }
        .badge-habis { color: #b91c1c; font-weight: bold; }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="kop">
        <h1>TOKO BUKU PUSTAKA BORNEO</h1>
        <p>Sistem Informasi Manajemen Inventaris Barang Berbasis Web &bull; Banjarmasin, Kalimantan Selatan</p>
    </div>

    <div class="meta">
        <strong>Laporan Inventaris &amp; Rekapitulasi Mutasi Barang</strong><br>
        Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}
        &bull; Dicetak pada: {{ now()->format('d/m/Y H:i') }} WITA
    </div>

    <table class="summary-table">
        <tr>
            <td><strong>Total Masuk:</strong> +{{ number_format($ringkasan['total_masuk_eksemplar'], 0, ',', '.') }} Eks ({{ $ringkasan['total_masuk_transaksi'] }} trx)</td>
            <td><strong>Total Keluar:</strong> -{{ number_format($ringkasan['total_keluar_eksemplar'], 0, ',', '.') }} Eks ({{ $ringkasan['total_keluar_transaksi'] }} trx)</td>
            <td><strong>Total Koleksi:</strong> {{ $ringkasan['total_judul_buku'] }} Judul / {{ number_format($ringkasan['total_stok_eksemplar'], 0, ',', '.') }} Eks</td>
            <td><strong>Nilai Aset (Beli):</strong> Rp {{ number_format($ringkasan['nilai_aset_beli'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <h2>1. Rekapitulasi Mutasi Barang Masuk &amp; Keluar</h2>
    <table class="data">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Tanggal &amp; Waktu</th>
                <th>Jenis</th>
                <th>No Faktur / Ref</th>
                <th>ISBN</th>
                <th>Judul Buku</th>
                <th>Supplier / Jenis Keluar</th>
                <th class="text-center">Jumlah</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mutasi as $i => $row)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $row->tanggal->format('d/m/Y H:i') }}</td>
                    <td>{{ $row->jenis_mutasi }}</td>
                    <td>{{ $row->referensi }}</td>
                    <td>{{ $row->isbn }}</td>
                    <td>{{ $row->judul_buku }}</td>
                    <td>{{ $row->pihak_terkait }}</td>
                    <td class="text-center">{{ $row->jenis_mutasi === 'Barang Masuk' ? '+' : '-' }}{{ $row->jumlah }}</td>
                    <td>{{ $row->petugas }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data mutasi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Posisi Stok Inventaris Buku Saat Ini</h2>
    <table class="data">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>ISBN</th>
                <th>Judul Buku</th>
                <th>Kategori &amp; Rak</th>
                <th class="text-center">Stok</th>
                <th class="text-center">Stok Min</th>
                <th class="text-center">Status</th>
                <th class="text-right">Harga Beli</th>
                <th class="text-right">Nilai Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($stokBuku as $i => $buku)
                @php $st = $buku->cekStokMin(); @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $buku->isbn }}</td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->kategori?->nama_kategori ?? '-' }} ({{ $buku->kategori?->kode_rak ?? '-' }})</td>
                    <td class="text-center">{{ $buku->stok }}</td>
                    <td class="text-center">{{ $buku->stok_minimum }}</td>
                    <td class="text-center">
                        @if ($st === 'habis')
                            <span class="badge-habis">Stok Habis</span>
                        @elseif ($st === 'menipis')
                            <span class="badge-menipis">Stok Menipis</span>
                        @else
                            <span class="badge-aman">Aman</span>
                        @endif
                    </td>
                    <td class="text-right">Rp {{ number_format($buku->harga_beli, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($buku->stok * $buku->harga_beli, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen dihasilkan otomatis oleh SIM-Inventaris Toko Buku Pustaka Borneo.
    </div>
</body>
</html>
