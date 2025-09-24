<x-app>
    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <div class="card-title p-0 mb-0 d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0">Detail Barang</h1>
                    <a href="{{ route('barang.index') }}" class="btn btn-light btn-sm">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Barang</label>
                            <p class="form-control-plaintext">{{ $barang->nama_barang }}</p>
                        </div>
                        <div class="mb-3">
<<<<<<< HEAD
                            <label class="form-label fw-bold">Harga Beli</label>
                            <p class="form-control-plaintext">Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga Jual</label>
                            <p class="form-control-plaintext">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</p>
=======
                            <label class="form-label fw-bold">Harga</label>
                            <p class="form-control-plaintext">Rp {{ number_format($barang->harga, 0, ',', '.') }}</p>
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Stok</label>
                            <p class="form-control-plaintext">{{ $barang->stok }}</p>
                        </div>
                        <div class="mb-3">
<<<<<<< HEAD
                            <label class="form-label fw-bold">Total Nilai Barang</label>
                            <p class="form-control-plaintext">Rp {{ number_format($barang->total, 0, ',', '.') }}</p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Masuk</label>
                            <p class="form-control-plaintext">
                                {{ \Carbon\Carbon::parse($barang->tanggal_masuk)->translatedFormat('d F Y') }}
                            </p>
=======
                            <label class="form-label fw-bold">Tanggal Masuk</label>
                            <p class="form-control-plaintext">{{ \Carbon\Carbon::parse($barang->tanggal_masuk)->translatedFormat('d F Y') }}</p>
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light">
                <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">
                    <i class="fa fa-edit"></i> Edit
                </a>
                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app>
