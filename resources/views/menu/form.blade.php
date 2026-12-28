@extends('layouts.app')
@section('title', isset($menu) ? 'Edit Menu' : 'Tambah Menu')
@section('indexUrl', route('menu.index'))
@section('icon', 'bi-journal-text')
@section('width', 'resto-form')

@section('content')
    <form action="{{ isset($menu) ? route('menu.update', $menu->id) : route('menu.store') }}" method="POST" class="p-3 p-md-4 resto-fields">
        @csrf
        @if(isset($menu))
            @method('PUT')
        @endif
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nama">Nama Menu</label>
                <input class="form-control" type="text" id="nama" name="nama" value="{{ old('nama', $menu->nama ?? '') }}" required>
            </div>
            <div class="col-md-6">
                <label for="kategori">Kategori</label>
                <input class="form-control" type="text" id="kategori" name="kategori" value="{{ old('kategori', $menu->kategori ?? '') }}" placeholder="Makanan atau Minuman" required>
            </div>
            <div class="col-md-6">
                <label for="harga">Harga (Rp)</label>
                <input class="form-control" type="number" id="harga" name="harga" min="0" value="{{ old('harga', $menu->harga ?? '') }}" required>
            </div>
            <div class="col-md-6">
                <label for="halal">Status Halal</label>
                <select class="form-select" id="halal" name="halal" required>
                    <option value="">Pilih status</option>
                    @foreach(['Ya', 'Tidak', 'Belum diketahui'] as $status)
                        <option value="{{ $status }}" @selected(old('halal', $menu->halal ?? '') == $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label for="alergen">Alergen</label>
                <input class="form-control" type="text" id="alergen" name="alergen" value="{{ old('alergen', $menu->alergen ?? '') }}" placeholder="Contoh: susu, kacang, atau tidak ada" required>
            </div>
            <div class="col-12">
                <label for="deskripsi">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
            </div>
        </div>
        <div class="resto-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('menu.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
@endsection
