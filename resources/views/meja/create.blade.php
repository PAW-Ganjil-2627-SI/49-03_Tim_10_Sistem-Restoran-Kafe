@extends('layouts.app')
@section('title', 'Tambah Meja')
@section('indexUrl', route('meja.index'))
@section('icon', 'bi-grid-3x3-gap')
@section('width', 'resto-form')

@section('content')
    <form class="p-3 p-md-4 resto-fields" action="{{ route('meja.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label for="nomor_meja">Nomor Meja</label>
                <input type="text" name="nomor_meja" id="nomor_meja" class="form-control" placeholder="Contoh: M-01" value="{{ old('nomor_meja') }}" required>
            </div>

            <div class="col-md-6">
                <label for="kapasitas">Kapasitas Kursi</label>
                <select name="kapasitas" id="kapasitas" class="form-select" required>
                    <option value="2" {{ old('kapasitas') == '2' ? 'selected' : '' }}>2 Kursi</option>
                    <option value="4" {{ old('kapasitas', '4') == '4' ? 'selected' : '' }}>4 Kursi</option>
                    <option value="8" {{ old('kapasitas') == '8' ? 'selected' : '' }}>8 Kursi</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="lokasi">Zonasi</label>
                <select name="lokasi" id="lokasi" class="form-select" required>
                    <option value="Indoor" {{ old('lokasi') == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                    <option value="VIP" {{ old('lokasi') == 'VIP' ? 'selected' : '' }}>VIP</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Terisi" {{ old('status') == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="Reservasi" {{ old('status') == 'Reservasi' ? 'selected' : '' }}>Reservasi</option>
                </select>
            </div>

            <div class="col-12">
                <label for="gambar">Foto / Gambar Meja (Opsional)</label>
                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                <small class="form-text">Format: JPG, JPEG, PNG (Maks 2MB). Jika dikosongkan akan memakai foto default.</small>
            </div>
        </div>
        <div class="resto-footer">
            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="{{ route('meja.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
@endsection
