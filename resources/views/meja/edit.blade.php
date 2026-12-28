@extends('layouts.app')
@section('title', 'Edit Data Meja')
@section('indexUrl', route('meja.index'))
@section('icon', 'bi-grid-3x3-gap')
@section('width', 'resto-form')

@section('content')
    <form class="p-3 p-md-4 resto-fields" action="{{ route('meja.update', $meja->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label for="nomor_meja">Nomor Meja</label>
                <input type="text" name="nomor_meja" id="nomor_meja" class="form-control" value="{{ old('nomor_meja', $meja->nomor_meja) }}" required>
            </div>

            <div class="col-md-6">
                <label for="kapasitas">Kapasitas Kursi</label>
                <select name="kapasitas" id="kapasitas" class="form-select" required>
                    <option value="2" {{ old('kapasitas', $meja->kapasitas) == 2 ? 'selected' : '' }}>2 Kursi</option>
                    <option value="4" {{ old('kapasitas', $meja->kapasitas) == 4 ? 'selected' : '' }}>4 Kursi</option>
                    <option value="8" {{ old('kapasitas', $meja->kapasitas) == 8 ? 'selected' : '' }}>8 Kursi</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="lokasi">Zonasi</label>
                <select name="lokasi" id="lokasi" class="form-select" required>
                    <option value="Indoor" {{ old('lokasi', $meja->lokasi) == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                    <option value="VIP" {{ old('lokasi', $meja->lokasi) == 'VIP' ? 'selected' : '' }}>VIP</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="Tersedia" {{ old('status', $meja->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Terisi" {{ old('status', $meja->status) == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="Reservasi" {{ old('status', $meja->status) == 'Reservasi' ? 'selected' : '' }}>Reservasi</option>
                </select>
            </div>

            <div class="col-12">
                <label for="gambar">Foto / Gambar Meja</label>
                <div class="mb-2">
                    @php
                        $imgSrc = asset('images/OIP.jpeg');
                        if (!empty($meja->gambar) && file_exists(public_path($meja->gambar))) {
                            $imgSrc = asset($meja->gambar);
                        }
                    @endphp
                    <img src="{{ $imgSrc }}" alt="Gambar Sekarang" class="rounded border photo">
                    <span class="text-muted small ms-2">Gambar saat ini</span>
                </div>
                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                <small class="form-text">Pilih file baru jika ingin mengganti gambar (Format: JPG, JPEG, PNG, Maks 2MB).</small>
            </div>
        </div>
        <div class="resto-footer">
            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="{{ route('meja.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection
