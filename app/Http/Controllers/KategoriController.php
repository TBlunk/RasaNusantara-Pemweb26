<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // Read : tampilkan semua data
    public function index()
    {
        $kategori = Kategori::all();
        return view('kategori.kategori', compact('kategori'));
    }

    // Create : tampilkan form tambah
    public function create()
    {
        return view('kategori.kategori-entry');
    }

    // Create : simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:50',
            'ikon'          => 'nullable|max:10',
            'deskripsi'     => 'nullable',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'ikon'          => $request->ikon,
            'deskripsi'     => $request->deskripsi,
        ]);

        return redirect('/kategori');
    }

    // Update : tampilkan form ubah
    public function edit($id_kategori)
    {
        $kategori = Kategori::find($id_kategori);
        return view('kategori.kategori-edit', compact('kategori'));
    }

    // Update : simpan perubahan
    public function update(Request $request, $id_kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|max:50',
            'ikon'          => 'nullable|max:10',
            'deskripsi'     => 'nullable',
        ]);

        $kategori = Kategori::find($id_kategori);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'ikon'          => $request->ikon,
            'deskripsi'     => $request->deskripsi,
        ]);

        return redirect('/kategori');
    }

    // Delete : halaman konfirmasi
    public function delete($id_kategori)
    {
        $kategori = Kategori::find($id_kategori);
        return view('kategori.kategori-hapus', compact('kategori'));
    }

    // Delete : hapus data
    public function destroy($id_kategori)
    {
        $kategori = Kategori::find($id_kategori);
        $kategori->delete();

        return redirect('/kategori');
    }
}
