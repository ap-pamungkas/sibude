<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $data['list_barang'] = Barang::all();


        return view('admin.barang.index', $data);
    }


    public function create()
    {
        return view('admin.barang.create');
    }


    public function store(Request $request)
    {
        $request->validate(
            [
                'nama_barang' => 'required',
                'harga_beli' => 'required|numeric',
                'harga_jual' => 'required|numeric',
                'stok' => 'required|numeric|min:0',
                'tanggal_masuk' => 'required|date',

            ],
            [
                'nama_barang.required' => 'Nama barang wajib diisi.',
                'harga_beli.required' => 'Harga barang wajib diisi.',
                'harga_beli.numeric' => 'Harga barang harus berupa angka.',
                'harga_jual.required' => 'Harga barang wajib diisi.',
                'harga_jual.numeric' => 'Harga barang harus berupa angka.',
                'stok.required' => 'Stok barang wajib diisi.',
                'stok.numeric' => 'Stok barang harus berupa angka.',
                'stok.min' => 'Stok barang minimal 0.',
                'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
                'tanggal_masuk.date' => 'Tanggal masuk harus berupa tanggal yang valid.',
            ]
        );

        $barang = new Barang;
        $barang->nama_barang = $request->nama_barang;
        $barang->harga_beli = $request->harga_beli;
        $barang->harga_jual = $request->harga_jual;
        $barang->stok = $request->stok;
        $barang->total = $request->stok * $request->harga_beli;
        $barang->tanggal_masuk = $request->tanggal_masuk;


        $barang->save();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }
    public function show($id)
    {
        $barang = Barang::findOrFail($id);
        return view('admin.barang.show', compact('barang'));
    }


    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('admin.barang.edit', compact('barang'));
    }


  public function update(Request $request, $id)
{
    $request->validate(
        [
            'nama_barang' => 'required',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
        ],
        [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'harga_beli.required' => 'Harga barang wajib diisi.',
            'harga_beli.numeric' => 'Harga barang harus berupa angka.',
            'harga_jual.required' => 'Harga barang wajib diisi.',
            'harga_jual.numeric' => 'Harga barang harus berupa angka.',
            'stok.required' => 'Stok barang wajib diisi.',
            'stok.numeric' => 'Stok barang harus berupa angka.',
            'stok.min' => 'Stok barang minimal 0.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date' => 'Tanggal masuk harus berupa tanggal yang valid.',
        ]
    );

    $barang = Barang::findOrFail($id);
    $barang->nama_barang = $request->nama_barang;
    $barang->harga_beli = $request->harga_beli;
    $barang->harga_jual = $request->harga_jual;
    $barang->stok = $request->stok;
    $barang->total = $request->stok * $request->harga_beli;
    $barang->tanggal_masuk = $request->tanggal_masuk;

    $barang->save();

    return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
}



    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}
