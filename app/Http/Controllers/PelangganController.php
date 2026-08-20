<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::paginate(5);
        return view('pelanggan.index', compact('pelanggan'));
    }

    public function create()
    {
        return view('pelanggan.form');
    }

    public function store(Request $request)
    {
        // TANTANGAN 1: Validasi jenis file (jpg, jpeg, png) dan ukuran maks 2MB (2048 KB)
        $request->validate([
            'nama_lengkap'   => 'required|string|max:100',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
            'nomor_hp'       => 'required|string|max:15',
            'alamat_email'   => 'required|email|unique:pelanggan,alamat_email',
            'foto_pelanggan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $input = $request->all();

        if ($request->hasFile('foto_pelanggan')) {
            $fileName = time() . '_' . $request->foto_pelanggan->getClientOriginalName();
            $request->foto_pelanggan->move(public_path('storage/pelanggan'), $fileName);
            $input['foto_pelanggan'] = $fileName;
        }

        Pelanggan::create($input);

        return redirect('pelanggan')->with('success', 'Pelanggan berhasil ditambahkan!');
    }
}