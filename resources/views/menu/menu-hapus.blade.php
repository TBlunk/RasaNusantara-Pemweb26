@extends('layouts.app')

@section('title')
Hapus Menu | Rasa Nusantara
@endsection

@section('judul')
Hapus Menu
@endsection

@section('content')
<div class="form-card">
  <h3>Ingin menghapus data ini?</h3>
  <p><img src="{{ asset('img_menu/' . $menu->foto) }}" alt="" width="120"></p>
  <p><strong>{{ $menu->nama_hidangan }}</strong> &middot; Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
  <div class="form-aksi">
    <a href="{{ url('/menu/destroy/' . $menu->id_menu) }}" class="btn btn-merah">Yes</a>
    <a href="/menu" class="btn btn-garis">No</a>
  </div>
</div>
@endsection
