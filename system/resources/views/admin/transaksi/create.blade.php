<x-app>
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <div class="card-title p-0 mb-0">
                <h1 class="h4 mb-0">Form Tambah Transaksi</h1>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi</label>
                            <input required type="date" class="form-control @error('tanggal_transaksi') is-invalid @enderror" id="tanggal_transaksi" name="tanggal_transaksi" value="{{ old('tanggal_transaksi') }}">
                            @error('tanggal_transaksi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Daftar Barang</label>
                    <div id="barang-list">
                        <div class="row barang-item mb-3">
                            <div class="col-md-6">
                                <select name="barang_id[]" class="form-control @error('barang_id.*') is-invalid @enderror" required>
                                    <option value="">Pilih Barang</option>
                                    @foreach ($barang as $item)
                                        <option value="{{ $item->id }}" {{ old('barang_id.0') == $item->id ? 'selected' : '' }}>{{ $item->nama_barang }} (Stok: {{ $item->stok }})</option>
                                    @endforeach
                                </select>
                                @error('barang_id.*')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <input type="number" name="jumlah_terjual[]" class="form-control @error('jumlah_terjual.*') is-invalid @enderror" placeholder="Jumlah" min="1" required>
                                @error('jumlah_terjual.*')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger btn-sm remove-barang"><i class="fa fa-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" id="add-barang"><i class="fa fa-plus"></i> Tambah Barang</button>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('add-barang').addEventListener('click', function() {
            const barangList = document.getElementById('barang-list');
            const barangItem = document.createElement('div');
            barangItem.className = 'row barang-item mb-3';
            barangItem.innerHTML = `
                <div class="col-md-6">
                    <select name="barang_id[]" class="form-control" required>
                        <option value="">Pilih Barang</option>
                        @foreach ($barang as $item)
                            <option value="{{ $item->id }}">{{ $item->nama_barang }} (Stok: {{ $item->stok }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="number" name="jumlah_terjual[]" class="form-control" placeholder="Jumlah" min="1" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm remove-barang"><i class="fa fa-trash"></i></button>
                </div>
            `;
            barangList.appendChild(barangItem);
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-barang')) {
                if (document.querySelectorAll('.barang-item').length > 1) {
                    e.target.closest('.barang-item').remove();
                }
            }
        });
    </script>
</x-app>
