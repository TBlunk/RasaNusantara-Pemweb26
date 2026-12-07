@extends('layouts.app')

@section('title')
Hapus Kategori | Rasa Nusantara
@endsection

@section('judul')
Hapus Kategori
@endsection

@section('content')
<div class="form-card">
  <h3>Ingin menghapus data ini?</h3>
  <p><strong>{{ $kategori->ikon }} {{ $kategori->nama_kategori }}</strong></p>
  <p>{{ $kategori->deskripsi }}</p>
  <div class="form-aksi">
    <a href="{{ url('/kategori/destroy/' . $kategori->id_kategori) }}" class="btn btn-merah">Yes</a>
    <a href="/kategori" class="btn btn-garis">No</a>
  </div>
</div>
@endsection
