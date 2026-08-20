<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\File;
use App\Models\Kategori;

class Produk extends Model
{
    use HasFactory;
    
    // Sesuaikan dengan nama tabel database kamu saat ini (antara 'produk' atau 'produks')
    protected $table = 'produk'; 
    
    protected $fillable = [
        'nama_produk',
        'id_kategori_produk',
        'stok',
        'harga_produk',
        'foto_produk'
    ];  

    /**
     * VIRTUAL ATTRIBUTE (ACCESSOR) VERSI BARU SESUAI PDF
     * Menangani broken file secara otomatis menggunakan teknik Encapsulation (Getter)
     */
    protected function fotoProduk(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                // Tentukan jalur lokasi fisik file gambar di dalam folder public komputer kamu
                $path = public_path('storage/produk/' . $value);

                // PENGECEKAN BROKEN FILE:
                // Jika nama file di database kosong OR file fisiknya tidak ada di folder storage/produk/
                if (empty($value) || !File::exists($path)) {
                    // Kembalikan URL foto placeholder internet sebagai penyelamat (Anti Gambar Pecah)
                    return 'https://via.placeholder.com/80?text=No+Image';
                }

                // Jika file aslinya ada dan sehat, kembalikan URL asset aslinya
                return asset('storage/produk/' . $value);
            }
        );
    }

        public function kategori()
        { 
            return $this->belongsTo(Kategori::class, 'id_kategori_produk');
        }
}