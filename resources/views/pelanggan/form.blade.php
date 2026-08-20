<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pelanggan Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
</head>
<body>

<main style="margin-top: 70px">
    <div class="container" style="max-width: 700px;">
        
        @if (count($errors) > 0)
            <div class="alert alert-danger">
                 <b>Perhatian</b>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                     @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title m-0">Form Tambah Pelanggan</h5>
            </div>
            <div class="card-body">
                <form action="{{ url('pelanggan/create') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_lengkap" id="nama_lengkap" placeholder="Nama Lengkap" value="{{ old('nama_lengkap') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                            <option value="">- Pilih Jenis Kelamin -</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nomor_hp" class="form-label">Nomor HP</label>
                        <input type="text" class="form-control" name="nomor_hp" id="nomor_hp" placeholder="Contoh: 08123456789" value="{{ old('nomor_hp') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="alamat_email" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" name="alamat_email" id="alamat_email" placeholder="nama@email.com" value="{{ old('alamat_email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="foto_pelanggan" class="form-label">Foto Profil Pelanggan</label>
                        <input type="file" class="form-control" name="foto_pelanggan" id="foto_pelanggan">
                        <small class="text-muted">Format wajib: JPG, JPEG, PNG. Ukuran maksimal 2MB.</small>
                    </div>

                    <div class="mt-4 text-end">
                        <a href="{{ url('pelanggan') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-success">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>