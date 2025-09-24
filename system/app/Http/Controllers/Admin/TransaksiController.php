<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $list_transaksi = Transaksi::all();
        return view('admin.transaksi.index', compact('list_transaksi'));
    }




    public function create()
    {
        $barang = Barang::all();
        return view('admin.transaksi.create', compact('barang'));
    }

    public function show($id)
    {
        $transaksi = Transaksi::with('transaksiBarangs.barang')->findOrFail($id);
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'barang_id' => 'required|array',
            'barang_id.*' => 'exists:barang,id',
            'jumlah_terjual' => 'required|array',
            'jumlah_terjual.*' => 'required|integer|min:1',
        ], [
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal_transaksi.date' => 'Tanggal transaksi harus berupa tanggal yang valid.',
            'barang_id.required' => 'Pilih setidaknya satu barang.',
            'barang_id.*.exists' => 'Barang yang dipilih tidak valid.',
            'jumlah_terjual.required' => 'Jumlah terjual wajib diisi.',
            'jumlah_terjual.*.required' => 'Jumlah terjual untuk setiap barang wajib diisi.',
            'jumlah_terjual.*.integer' => 'Jumlah terjual harus berupa angka.',
            'jumlah_terjual.*.min' => 'Jumlah terjual minimal 1.',
        ]);

        DB::beginTransaction();
        try {
            $total_harga = 0;
            $details = [];

            foreach ($request->barang_id as $index => $barang_id) {
                $barang = Barang::findOrFail($barang_id);
                $jumlah = $request->jumlah_terjual[$index];

                if ($barang->stok < $jumlah) {
                    throw new \Exception('Stok barang ' . $barang->nama_barang . ' tidak cukup.');
                }

                $total_harga += $barang->harga_jual * $jumlah;
                $details[] = [
                    'barang_id' => $barang_id,
                    'jumlah_terjual' => $jumlah,
                    'harga_satuan' => $barang->harga_jual,
                ];

                $barang->stok -= $jumlah;
                $barang->save();
            }

            $transaksi = Transaksi::create([
                'tanggal_transaksi' => $request->tanggal_transaksi,
                'total_harga' => $total_harga,
            ]);

            foreach ($details as $detail) {
                $transaksi->transaksiBarangs()->create($detail);
            }

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage());
        }
    }



    public function destroy($id){
        $transaksi = Transaksi::findOrFail($id);
        // Mengembalikan stok barang yang terlibat dalam transaksi
        foreach ($transaksi->transaksiBarangs as $transaksiBarang) {
            $barang = Barang::find($transaksiBarang->barang_id);
            if ($barang) {
                $barang->stok += $transaksiBarang->jumlah_terjual;
                $barang->save();
            }
        }
        // Menghapus detail transaksi terlebih dahulu
        $transaksi->transaksiBarangs()->delete();
        // Menghapus transaksi
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }


    public function reportDailyPdf(Request $request)
    {
        $request->validate(['date' => 'required|date']);
        $date = $request->input('date');
        $list_transaksi = Transaksi::with('transaksiBarangs.barang')
            ->whereDate('tanggal_transaksi', $date)
            ->get();

        $pdf = PDF::loadView('admin.transaksi.report_daily_pdf', compact('list_transaksi', 'date'));
        return $pdf->download('laporan_transaksi_harian_' . $date . '.pdf');
    }

    public function reportMonthlyPdf(Request $request)
    {
        $request->validate([
            'month' => 'required|digits:2',
            'year' => 'required|digits:4'
        ]);
      $month = (int) $request->input('month', Carbon::today()->format('m'));

        $year = $request->input('year');
        $list_transaksi = Transaksi::with('transaksiBarangs.barang')
            ->whereMonth('tanggal_transaksi', $month)
            ->whereYear('tanggal_transaksi', $year)
            ->get();

        $pdf = PDF::loadView('admin.transaksi.report_monthly_pdf', compact('list_transaksi', 'month', 'year'));
        return $pdf->download('laporan_transaksi_bulanan_' . $year . '_' . $month . '.pdf');
    }
}
