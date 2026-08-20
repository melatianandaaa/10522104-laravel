<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <h2>Data Produk Berhasil Disimpan</h2>
    
    <div class="card mt-3" style="width: 18rem;">
        
        <div class="text-center p-3 bg-light border-bottom">
            @if(!empty($data['foto_produk']))
                <img src="{{ Storage::url('produk/'.$data['foto_produk']) }}" alt="Foto Produk" class="img-fluid rounded" style="max-height: 200px; object-fit: cover;">
            @else
                <img src="https://via.placeholder.com/200?text=Tidak+Ada+Foto" alt="Tidak Ada Foto" class="img-fluid rounded" style="max-height: 200px; object-fit: cover;">
            @endif
        </div>

        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Kategori:</strong> {{ $data['kategori_produk'] }}</li>
            <li class="list-group-item"><strong>Nama:</strong> {{ $data['nama_produk'] }}</li>
            <li class="list-group-item"><strong>Stok:</strong> {{ $data['stok'] }}</li>
            <li class="list-group-item"><strong>Harga:</strong> Rp {{ number_format($data['harga_produk']) }}</li>
        </ul>
    </div>
    
    <a href="{{ url('produk/create') }}" class="btn btn-secondary mt-3">Kembali</a>
</body>
</html>