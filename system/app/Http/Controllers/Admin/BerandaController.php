<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\TransaksiBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BerandaController extends Controller
{
    public function index()
    {
        // Total statistik
        $totalBarang = Barang::count();
        $totalTransaksi = Transaksi::count();
        $totalStok = Barang::sum('stok');
        $totalPendapatan = Transaksi::sum('total_harga');

        // Data untuk chart penjualan bulanan (6 bulan terakhir)
        $penjualanBulanan = Transaksi::select(
            DB::raw('MONTH(tanggal_transaksi) as bulan'),
            DB::raw('YEAR(tanggal_transaksi) as tahun'),
            DB::raw('SUM(total_harga) as total'),
            DB::raw('COUNT(*) as jumlah_transaksi')
        )
        ->where('tanggal_transaksi', '>=', Carbon::now()->subMonths(6))
        ->groupBy('tahun', 'bulan')
        ->orderBy('tahun', 'asc')
        ->orderBy('bulan', 'asc')
        ->get();

        // Format data untuk Chart.js
        $labelsBulan = [];
        $dataPenjualan = [];
        $dataTransaksi = [];

        $bulanNama = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Ags',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        foreach ($penjualanBulanan as $data) {
            $labelsBulan[] = $bulanNama[$data->bulan] . ' ' . $data->tahun;
            $dataPenjualan[] = $data->total;
            $dataTransaksi[] = $data->jumlah_transaksi;
        }

        // Top 5 barang terlaris
        $topBarang = TransaksiBarang::select(
            'barang.nama_barang',
            DB::raw('SUM(transaksi_barang.jumlah_terjual) as total_terjual'),
            DB::raw('SUM(transaksi_barang.jumlah_terjual * transaksi_barang.harga_satuan) as total_pendapatan')
        )
        ->join('barang', 'transaksi_barang.barang_id', '=', 'barang.id')
        ->groupBy('barang.id', 'barang.nama_barang')
        ->orderBy('total_terjual', 'desc')
        ->limit(5)
        ->get();

        $labelTopBarang = [];
        $dataTopBarang = [];
        $colorTopBarang = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'];

        foreach ($topBarang as $index => $barang) {
            $labelTopBarang[] = $barang->nama_barang;
            $dataTopBarang[] = $barang->total_terjual;
        }

        // Data stok barang (untuk monitoring stok rendah)
        $stokBarang = Barang::select('nama_barang', 'stok')
            ->orderBy('stok', 'asc')
            ->limit(10)
            ->get();

        $labelStok = [];
        $dataStok = [];
        $backgroundColorStok = [];

        foreach ($stokBarang as $barang) {
            $labelStok[] = $barang->nama_barang;
            $dataStok[] = $barang->stok;
            // Warna merah jika stok < 10, kuning jika < 50, hijau jika >= 50
            if ($barang->stok < 10) {
                $backgroundColorStok[] = '#FF6384';
            } elseif ($barang->stok < 50) {
                $backgroundColorStok[] = '#FFCE56';
            } else {
                $backgroundColorStok[] = '#4BC0C0';
            }
        }

        // Penjualan harian (7 hari terakhir)
        $penjualanHarian = Transaksi::select(
            DB::raw('DATE(tanggal_transaksi) as tanggal'),
            DB::raw('SUM(total_harga) as total'),
            DB::raw('COUNT(*) as jumlah')
        )
        ->where('tanggal_transaksi', '>=', Carbon::now()->subDays(7))
        ->groupBy('tanggal')
        ->orderBy('tanggal', 'asc')
        ->get();

        $labelHarian = [];
        $dataHarian = [];

        foreach ($penjualanHarian as $data) {
            $labelHarian[] = Carbon::parse($data->tanggal)->format('d M');
            $dataHarian[] = $data->total;
        }

        return view('beranda', compact(
            'totalBarang',
            'totalTransaksi',
            'totalStok',
            'totalPendapatan',
            'labelsBulan',
            'dataPenjualan',
            'dataTransaksi',
            'labelTopBarang',
            'dataTopBarang',
            'colorTopBarang',
            'labelStok',
            'dataStok',
            'backgroundColorStok',
            'labelHarian',
            'dataHarian'
        ));
    }
}
