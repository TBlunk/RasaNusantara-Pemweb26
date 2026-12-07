@extends('layouts.app')

@section('title')
Ubah Menu | Rasa Nusantara
@endsection

@section('judul')
Ubah Menu
@endsection

@section('content')
<form class="form-card" action="{{ url('/menu/update/' . $menu->id_menu) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('put')

    <div class="form-grup">
      <label for="mitra">Mitra Pemilik Menu</label>
      <select id="mitra" name="id_mitra">
        <option value="">-- Pilih mitra --</option>
        @foreach ($mitra as $m)
        <option value="{{ $m->id_mitra }}" {{ old('id_mitra', $menu->id_mitra) == $m->id_mitra ? 'selected' : '' }}>{{ $m->nama_usaha }}</option>
        @endforeach
      </select>
      @error('id_mitra')
      <p style="font-size: 12px; color: red">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-grup">
      <label for="nama">Nama Hidangan</label>
      <input type="text" id="nama" name="nama_hidangan" placeholder="Contoh: Rendang Daging Sapi" value="{{ old('nama_hidangan', $menu->nama_hidangan) }}" />
      @error('nama_hidangan')
      <p style="font-size: 12px; color: red">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-grup">
      <label for="kategori">Kategori</label>
      <select id="kategori" name="id_kategori">
        <option value="">-- Pilih kategori --</option>
        @foreach ($kategori as $k)
        <option value="{{ $k->id_kategori }}" {{ old('id_kategori', $menu->id_kategori) == $k->id_kategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
        @endforeach
      </select>
      @error('id_kategori')
      <p style="font-size: 12px; color: red">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-grup">
      <label for="harga">Harga (Rp)</label>
      <input type="number" id="harga" name="harga" min="0" step="500" placeholder="35000" value="{{ old('harga', $menu->harga) }}" />
      @error('harga')
      <p style="font-size: 12px; color: red">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-grup">
      <label for="deskripsi">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Ceritakan singkat tentang hidangan ini">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
      @error('deskripsi')
      <p style="font-size: 12px; color: red">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-grup">
      <span class="label" id="label-status">Status</span>
      <div class="pilihan-inline" role="radiogroup" aria-labelledby="label-status">
        <label><input type="radio" name="status" value="tersedia" {{ old('status', $menu->status) == 'tersedia' ? 'checked' : '' }} /> Tersedia</label>
        <label><input type="radio" name="status" value="habis" {{ old('status', $menu->status) == 'habis' ? 'checked' : '' }} /> Habis</label>
      </div>
    </div>

    <div class="form-grup">
      <label for="foto">Foto Hidangan</label>
      <p style="margin: 6px 0;"><img src="{{ asset('img_menu/' . $menu->foto) }}" alt="" width="80"></p>
      <input type="file" id="foto" name="foto" accept="image/*" />
      @error('foto')
      <p style="font-size: 12px; color: red">{{ $message }}</p>
      @enderror
    </div>

    <div class="form-aksi">
      <button type="submit" name="edit" class="btn btn-merah">Simpan Perubahan</button>
      <a href="/menu" class="btn btn-garis">Batal</a>
    </div>
</form>
@endsection
