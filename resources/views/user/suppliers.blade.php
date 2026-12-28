@extends('layouts.app')
@section('title', 'Supplier Bahan Baku')
@section('icon', 'bi-truck')
@section('indexUrl', route('suppliers.index'))

@section('content')
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0 viewer-directory">
            <thead class="table-dark">
                <tr><th>No</th><th>Nama Supplier</th><th>Jenis Pasokan</th></tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="item-name">{{ $supplier['nama_supplier'] }}</td>
                        <td><span class="badge bg-secondary">{{ $supplier['jenis_pasokan'] }}</span></td>
                    </tr>
                @empty
                    @include('layouts.empty', ['columns' => 3, 'text' => filled($cari) ? 'Supplier tidak ditemukan.' : 'Belum ada data supplier.'])
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
