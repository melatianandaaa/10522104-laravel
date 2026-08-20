<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
</head>
<body>

<main style="margin-top: 70px">
    <div class="container">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row mb-3 align-items-center">
            <div class="col">
                <h4 class="m-0">Daftar Pelanggan</h4>
            </div>
            <div class="col text-end">
                <a href="{{ url('pelanggan/create') }}" class="btn btn-primary">Tambah Pelanggan</a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover align-middle m-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="ps-3">No</th>
                            <th width="12%">Foto</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Nomor HP</th>
                            <th>Alamat Email</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggan as $key => $item)
                        <tr>
                            <td class="ps-3">{{ $pelanggan->firstItem() + $key }}</td>
                            <td>
                                <img src="{{ $item->foto_pelanggan }}" class="rounded-circle shadow-sm" width="50px" height="50px" style="object-fit: cover;" alt="Foto Pelanggan">
                            </td>
                            <td class="fw-bold text-secondary">{{ $item->nama_lengkap }}</td>
                            <td>
                                @if($item->jenis_kelamin == 'Laki-laki')
                                    <span class="badge bg-info text-dark">Laki-laki</span>
                                @else
                                    <span class="badge bg-danger text-white">Perempuan</span>
                                @endif
                            </td>
                            <td>{{ $item->nomor_hp }}</td>
                            <td>{{ $item->alamat_email }}</td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-outline-warning">Edit</a>
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted p-4">Belum ada data pelanggan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            {{ $pelanggan->links('pagination::bootstrap-5') }}
        </div>
        
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>