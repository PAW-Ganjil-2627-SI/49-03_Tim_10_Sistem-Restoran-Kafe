@extends('layouts.app')
@section('title', $supplier->exists ? 'Edit Supplier' : 'Tambah Supplier')
@section('indexUrl', route('suppliers.index'))
@section('icon', 'bi-truck')
@section('width', 'resto-form')

@section('content')
    <form method="POST" action="{{ $supplier->exists ? route('suppliers.update', $supplier->id) : route('suppliers.store') }}" class="p-3 p-md-4 resto-fields">
        @csrf
        @if($supplier->exists)
            @method('PUT')
        @endif
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nama_supplier">Nama Supplier</label>
                <input class="form-control" id="nama_supplier" type="text" name="nama_supplier" value="{{ old('nama_supplier', $supplier->nama_supplier) }}" required>
            </div>
            <div class="col-md-6">
                <label for="jenis_pasokan">Jenis Pasokan</label>
                <select class="form-select" id="jenis_pasokan" name="jenis_pasokan">
                    @foreach(['Bahan Segar', 'Bahan Kering'] as $jenis)
                        <option value="{{ $jenis }}" @selected(old('jenis_pasokan', $supplier->jenis_pasokan) == $jenis)>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label for="alamat">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $supplier->alamat) }}</textarea>
            </div>
            <div class="col-md-6">
                <label for="no_telepon">No. Telepon</label>
                <input class="form-control" id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon', $supplier->no_telepon) }}">
            </div>
            <div class="col-md-6">
                <label for="keterangan">Keterangan</label>
                <input class="form-control" id="keterangan" type="text" name="keterangan" value="{{ old('keterangan', $supplier->keterangan) }}">
            </div>
        </div>
        <div class="resto-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection
