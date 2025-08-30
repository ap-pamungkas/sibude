<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Bulanan</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; margin: 20px; font-size: 12px; }
        h1 { color: #007bff; text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; font-size: 14px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px 8px; }
        th { background-color: #007bff; color: white; text-align: center; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .summary { margin-top: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan Transaksi Bulanan</h1>
   <div class="subtitle">
    Periode: {{ \Carbon\Carbon::create()->month((int)$month)->translatedFormat('F') }} {{ $year }}
</div>


    <table>
        <thead>
            <tr>
                <th style="width:5%">No</th>
                <th style="width:20%">Tanggal Transaksi</th>
                <th style="width:20%">Total Harga</th>
                <th style="width:55%">Detail Barang</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse ($list_transaksi as $transaksi)
                @php $grandTotal += $transaksi->total_harga; @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d F Y') }}</td>
                    <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @foreach ($transaksi->transaksiBarangs as $detail)
                            - {{ $detail->barang->nama_barang }}
                              ({{ $detail->jumlah_terjual }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }})<br>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada transaksi pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($list_transaksi->count() > 0)
        <p class="summary">Total Keseluruhan: Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
    @endif
</body>
</html>
