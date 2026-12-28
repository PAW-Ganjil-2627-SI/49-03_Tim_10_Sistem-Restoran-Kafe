@extends('layouts.app')
@section('title', 'Supplier Bahan Baku')
@section('indexUrl', route('suppliers.index'))
@section('icon', 'bi-truck')

@section('toolbar')
    <form method="GET" action="{{ route('suppliers.index') }}" class="input-group input-group-sm" role="search">
        <input class="form-control" type="search" name="cari" placeholder="Cari nama supplier..." aria-label="Nama supplier" value="{{ $cari }}">
        <button type="submit" class="btn btn-outline-secondary"><i class="bi bi-search me-1"></i>Cari</button>
    </form>
    <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Supplier
    </a>
@endsection

@section('content')
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th><th>Nama Supplier</th><th>Jenis Pasokan</th><th>Alamat</th><th>No. Telepon</th><th>Keterangan</th>
                    <th class="action-col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="item-name">{{ $row->nama_supplier }}</td>
                        <td><span class="badge bg-secondary">{{ $row->jenis_pasokan }}</span></td>
                        <td class="description">{{ $row->alamat }}</td>
                        <td>{{ $row->no_telepon }}</td>
                        <td class="description">{{ $row->keterangan }}</td>
                        <td class="action-col">
                            @include('layouts.actions', [
                                'editUrl' => route('suppliers.edit', $row->id),
                                'deleteUrl' => route('suppliers.destroy', $row->id),
                                'confirm' => 'Yakin ingin menghapus data ini?',
                            ])
                        </td>
                    </tr>
                @empty
                    @include('layouts.empty', ['columns' => 7, 'text' => 'Data tidak ditemukan.'])
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
