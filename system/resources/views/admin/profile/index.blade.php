<x-app>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Profil Saya</h5>
                        <a href="{{ route('beranda') }}" class="btn btn-light btn-sm">
                            <i class="fa fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <img src="{{ url('public/default.png') }}"
                                 class="rounded-circle img-thumbnail"
                                 alt="Avatar"
                                 width="120" height="120">
                            <h4 class="mt-3">{{ $profile->name }}</h4>
                            <p class="text-muted mb-0">{{ $profile->email }}</p>
                        </div>

                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 30%">ID</th>
                                <td>{{ $profile->id }}</td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td>{{ $profile->username }}</td>
                            </tr>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td>{{ $profile->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $profile->email }}</td>
                            </tr>
                            <tr>
                                <th>Dibuat Pada</th>
                                <td>{{ \Carbon\Carbon::parse($profile->created_at)->translatedFormat('d F Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Terakhir Diperbarui</th>
                                <td>{{ \Carbon\Carbon::parse($profile->updated_at)->translatedFormat('d F Y H:i') }}</td>
                            </tr>
                        </table>

                        <div class="text-end mt-3">
                            <a href="{{ route('profile.edit', $profile->id) }}" class="btn btn-warning">
                                <i class="fa fa-edit"></i> Edit Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app>
