<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute; 
use Illuminate\Support\Facades\File; 

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';
    
    protected $fillable = [
        'nama_lengkap',
        'jenis_kelamin',
        'nomor_hp',
        'alamat_email',
        'foto_pelanggan' // 
    ];

    /**
     * VIRTUAL ATTRIBUTE (ACCESSOR) UNTUK PELANGGAN
     * Otomatis menangani broken file / foto kosong dan menggantinya dengan avatar default
     */
    protected function fotoPelanggan(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                $path = public_path('storage/pelanggan/' . $value);

                // Jika kolom di database kosong ATAU file fisiknya tidak ada di folder komputer
                if (empty($value) || !File::exists($path)) {
                    return 'https://via.placeholder.com/100?text=User';
                }

                // Jika file ada dan sehat, tampilkan foto aslinya
                return asset('storage/pelanggan/' . $value);
            }
        );
    }
}