<x-app>
    <div class="card">
        <div class="card-header">
            <div class="card-title p-0 mb-0">
                <h1>Form Edit Barang</h1>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
<<<<<<< HEAD
                            <input required type="text" class="form-control @error('nama_barang') is-invalid @enderror"
                                id="nama_barang" name="nama_barang"
                                value="{{ old('nama_barang', $barang->nama_barang) }}">
=======
                            <input required type="text" class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}">
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
<<<<<<< HEAD
                            <label for="harga_beli" class="form-label">Harga Beli</label>
                            <input required type="number" class="form-control @error('harga_beli') is-invalid @enderror"
                                id="harga_beli" name="harga_beli"
                                value="{{ old('harga_beli', $barang->harga_beli) }}">
                            @error('harga_beli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="harga_jual" class="form-label">Harga Jual</label>
                            <input required type="number" class="form-control @error('harga_jual') is-invalid @enderror"
                                id="harga_jual" name="harga_jual"
                                value="{{ old('harga_jual', $barang->harga_jual) }}">
                            @error('harga_jual')
=======
                            <label for="harga" class="form-label">Harga</label>
                            <input required type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga', $barang->harga) }}">
                            @error('harga')
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok</label>
<<<<<<< HEAD
                            <input required min="1" type="number" class="form-control @error('stok') is-invalid @enderror"
                                id="stok" name="stok"
                                value="{{ old('stok', $barang->stok) }}">
=======
                            <input required min="1" type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok', $barang->stok) }}">
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
<<<<<<< HEAD
                            <input required type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror"
                                id="tanggal_masuk" name="tanggal_masuk"
                                value="{{ old('tanggal_masuk', $barang->tanggal_masuk) }}">
=======
                            <input required type="date" class="form-control @error('tanggal_masuk') is-invalid @enderror" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', $barang->tanggal_masuk) }}">
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                            @error('tanggal_masuk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mt-3">
<<<<<<< HEAD
                    <button type="submit" class="btn btn-primary">Update</button>
=======
                    <button type="submit" class="btn btn-primary">Simpan</button>
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</x-app>
