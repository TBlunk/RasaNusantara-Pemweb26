@extends('layouts.app')

@section('title')
Kategori | Rasa Nusantara
@endsection

@section('judul')
Kelola Kategori
@endsection

@section('content')
<div class="bar-judul">
  <h2>Daftar Kategori Kuliner</h2>
  <a href="/kategori/tambah" class="btn btn-merah">+ Tambah Kategori</a>
</div>

<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Ikon</th>
        <th>Nama Kategori</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($kategori as $item)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td aria-hidden="true">{{ $item->ikon }}</td>
        <td><strong>{{ $item->nama_kategori }}</strong></td>
        <td>{{ $item->deskripsi }}</td>
        <td>
          <div class="aksi">
            <a href="/kategori/edit/{{ $item->id_kategori }}" class="edit">Edit</a>
            <a href="/kategori/hapus/{{ $item->id_kategori }}" class="hapus">Hapus</a>
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="5" align="center">Tidak ada data</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
