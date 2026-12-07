@extends('layouts.app')

@section('title')
Menu Kuliner | Rasa Nusantara
@endsection

@section('judul')
Kelola Menu Kuliner
@endsection

@section('content')
<div class="bar-judul">
  <h2>Daftar Menu Kuliner</h2>
  <div>
    <a href="/menu/cetak" class="btn btn-garis">Cetak PDF</a>
    <a href="/menu/tambah" class="btn btn-merah">+ Tambah Menu</a>
  </div>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Foto</th>
        <th>Nama Hidangan</th>
        <th>Mitra</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($menu as $item)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td><img src="{{ asset('img_menu/' . $item->foto) }}" alt="" width="80"></td>
        <td><strong>{{ $item->nama_hidangan }}</strong></td>
        <td>{{ $item->mitra->nama_usaha }}</td>
        <td>{{ $item->kategori->nama_kategori }}</td>
        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
        <td>
          <span class="badge {{ $item->status == 'tersedia' ? 'badge-ok' : 'badge-habis' }}">{{ ucfirst($item->status) }}</span>
        </td>
        <td>
          <div class="aksi">
            <a href="/menu/edit/{{ $item->id_menu }}" class="edit">Edit</a>
            <a href="/menu/hapus/{{ $item->id_menu }}" class="hapus">Hapus</a>
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="8" align="center">Tidak ada data</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
