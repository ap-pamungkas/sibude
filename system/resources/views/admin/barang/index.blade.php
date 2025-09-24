<x-app>

    <div class="card">
        <div class="card-header">
            <div class="card-title p-0 mb-0">
                <a href="{{ route('barang.create') }}" class="btn btn-success btn-sm float-right">
                    <i class="fa fa-plus"></i> Tambah Barang
                </a>
                <h1>Barang</h1>

            </div>
        </div>
        <div class="card-body">
<<<<<<< HEAD
            <div class="table-responsive">
=======
            <div class="table-reponsive">
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                <table class="table table-bordered" id="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
<<<<<<< HEAD
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Nilai Stok</th>
=======
                            <th>Harga</th>
                            <th>Stok</th>
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                            <th>Tanggal Masuk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($list_barang as $barang)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $barang->nama_barang }}</td>
<<<<<<< HEAD
                                <td>Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                                <td>{{ $barang->stok }}</td>
                                <td>Rp {{ number_format($barang->total, 0, ',', '.') }}</td>
=======
                                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                <td>{{ $barang->stok }}</td>
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
                                <td>{{ \Carbon\Carbon::parse($barang->tanggal_masuk)->translatedFormat('d F Y') }}</td>
                                <td>
                                    <a href="{{ route('barang.show', $barang->id) }}" class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('barang.destroy', $barang->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app>
