<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Mitra;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MenuController extends Controller
{
    // Read : tampilkan semua menu
    public function index()
    {
        $menu = Menu::with(['mitra', 'kategori'])->get();
        return view('menu.menu', compact('menu'));
    }

    // Create : form tambah
    public function create()
    {
        $mitra = Mitra::all();
        $kategori = Kategori::all();
        return view('menu.menu-entry', compact('mitra', 'kategori'));
    }

    // Create : simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'id_mitra'      => 'required',
            'id_kategori'   => 'required',
            'nama_hidangan' => 'required|max:100',
            'harga'         => 'required|numeric|min:0',
            'deskripsi'     => 'nullable',
            'status'        => 'required',
            'foto'          => 'required|file|mimes:png,jpg,jpeg|max:2048',
        ]);

        $foto = $request->file('foto');
        $nama_foto = time() . '_' . $foto->getClientOriginalName();
        $foto->move(public_path('img_menu'), $nama_foto);

        Menu::create([
            'id_mitra'      => $request->id_mitra,
            'id_kategori'   => $request->id_kategori,
            'nama_hidangan' => $request->nama_hidangan,
            'harga'         => $request->harga,
            'deskripsi'     => $request->deskripsi,
            'status'        => $request->status,
            'foto'          => $nama_foto,
        ]);

        return redirect('/menu');
    }

    // Update : form ubah
    public function edit($id_menu)
    {
        $menu = Menu::find($id_menu);
        $mitra = Mitra::all();
        $kategori = Kategori::all();
        return view('menu.menu-edit', compact('menu', 'mitra', 'kategori'));
    }

    // Update : simpan perubahan
    public function update(Request $request, $id_menu)
    {
        $request->validate([
            'id_mitra'      => 'required',
            'id_kategori'   => 'required',
            'nama_hidangan' => 'required|max:100',
            'harga'         => 'required|numeric|min:0',
            'deskripsi'     => 'nullable',
            'status'        => 'required',
            'foto'          => 'nullable|file|mimes:png,jpg,jpeg|max:2048',
        ]);

        $menu = Menu::find($id_menu);

        if ($request->hasFile('foto')) {
            File::delete(public_path('img_menu/' . $menu->foto));
            $foto = $request->file('foto');
            $nama_foto = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('img_menu'), $nama_foto);
            $menu->foto = $nama_foto;
        }

        $menu->update([
            'id_mitra'      => $request->id_mitra,
            'id_kategori'   => $request->id_kategori,
            'nama_hidangan' => $request->nama_hidangan,
            'harga'         => $request->harga,
            'deskripsi'     => $request->deskripsi,
            'status'        => $request->status,
        ]);

        return redirect('/menu');
    }

    // Delete : halaman konfirmasi
    public function delete($id_menu)
    {
        $menu = Menu::find($id_menu);
        return view('menu.menu-hapus', compact('menu'));
    }

    // Delete : hapus data dan file foto
    public function destroy($id_menu)
    {
        $menu = Menu::find($id_menu);
        File::delete(public_path('img_menu/' . $menu->foto));
        $menu->delete();

        return redirect('/menu');
    }

    // Report : cetak data menu ke PDF dengan dompdf
    public function cetak()
    {
        $menu = Menu::with(['mitra', 'kategori'])->get();
        $pdf = Pdf::loadView('menu.menu-cetak', compact('menu'));
        return $pdf->download('laporan-menu.pdf');
    }
}
