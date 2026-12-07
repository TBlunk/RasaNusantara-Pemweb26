@extends('layouts.app')

@section('title')
Ubah Kategori | Rasa Nusantara
@endsection

@section('judul')
Ubah Kategori
@endsection

@section('content')
<form class="form-card" action="{{ url('/kategori/update/' . $kategori->id_kategori) }}" method="post">
    @csrf
    @method('put')

    <div class="form-grup">
      <label for="nama">Nama Kategori</label>
      <input type="text" id="nama" name="nama_kategori" placeholder="Contoh: Makanan Berat" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" />
      @error('nama_kategori')
      <p style="font-size: 12px; color: red">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-grup">
      <label for="ikon">Ikon (emoji)</label>
      <input type="text" id="ikon" name="ikon" maxlength="10" placeholder="🍛" value="{{ old('ikon', $kategori->ikon) }}" />
      @error('ikon')
      <p style="font-size: 12px; color: red">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-grup">
      <label for="deskripsi">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Penjelasan singkat kategori ini">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
      @error('deskripsi')
      <p style="font-size: 12px; color: red">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-aksi">
      <button type="submit" name="edit" class="btn btn-merah">Simpan Perubahan</button>
      <a href="/kategori" class="btn btn-garis">Batal</a>
    </div>
</form>
@endsection
