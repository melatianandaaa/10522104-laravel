<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk; 
use App\Models\Kategori;

class ProdukController extends Controller
{
    // 1. Menampilkan Halaman Tabel Utama + Fitur Pencarian (Search)
    public function index(Request $request)
    {
        $q = $request->input('q'); 

        $query = Produk::with('kategori');

        if (!empty($q)) {
            $query->where(function($query) use ($q) {
                $query->whereAny([
                    'nama_produk',
                    'stok',
                    'harga_produk'
                ], 'like', '%' . $q . '%')
                ->orWhereHas('kategori', function($kategori) use ($q) {
                    $kategori->where('nama_kategori', 'like', '%' . $q . '%');
                });
            });
        }

        $produk = $query->latest()->paginate(10);
        
        return view('produk.index', compact('produk', 'q')); 
    }

    // 2. Menampilkan Form Tambah (Create)
    public function create()
    {
        // Mengarahkan ke form tambah produk
        $kategori = Kategori::all();
        return view('produk.form', compact('kategori'));
    }

    // 3. Menampilkan Form Edit (Update)
    public function edit(Produk $produk)
    {
        // Laravel akan otomatis mencari data berdasarkan ID (Route Model Binding)
        // Melempar variabel $produk ke view form
        $kategori = Kategori::all();
        return view('produk.form', compact('produk', 'kategori'));
    }

    // 4. Memproses Simpan Data Produk Baru / Edit Data (Sesuai Efisiensi Tutorial)
    public function store(Request $request, Produk $produk = null)
    {
        $rules = [
            'id_kategori_produk' => 'required',
            'nama_produk'        => 'required|string|max:50',  
            'stok'               => 'required|integer|min:0',  
            'harga_produk'       => 'required|numeric|min:1000|max:10000000',
            'foto_produk'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ];
        
        $request->validate($rules);

        $input = $request->all();

        if ($request->hasFile('foto_produk')) {
            $fileName = $request->foto_produk->getClientOriginalName(); 
            
            $request->foto_produk->move(public_path('storage/produk'), $fileName); 
            
            $input['foto_produk'] = $fileName; 
        }

        // Modifikasi penting: Menggunakan fungsi Eloquent updateOrCreate
        // Jika parameter id tersedia (mode edit), data akan diupdate. Jika null (mode tambah), data akan di-create.
        Produk::updateOrCreate(['id' => @$produk->id], $input);

        return redirect('produk')->with('success', 'Produk berhasil disimpan!');
    }

    // 5. Memproses Hapus Data (Delete)
    public function destroy(Produk $produk)
    {
        // Menghapus data produk berdasarkan ID yang dikirim
        $produk->delete();

        // Redirect kembali ke halaman produk dengan pesan sukses
        return redirect('produk')->with('success', 'Data produk berhasil dihapus!');
    }
}