<x-app>
    <div class="container mt-4">
        <div class="card shadow-sm">
<<<<<<< HEAD
            <div class="card-header  text-white">
=======
            <div class="card-header bg-primary text-white">
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                <div class="card-title p-0 mb-0 d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0">Detail Transaksi</h1>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-light btn-sm">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Transaksi</label>
                            <p class="form-control-plaintext">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Total Harga</label>
                            <p class="form-control-plaintext">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                <h5 class="mt-4 mb-3">Detail Barang</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Jumlah Terjual</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi->transaksiBarangs as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $detail->barang->nama_barang }}</td>
                                    <td>{{ $detail->jumlah_terjual }}</td>
                                    <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($detail->jumlah_terjual * $detail->harga_satuan, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app>
