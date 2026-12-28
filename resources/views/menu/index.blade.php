@extends('layouts.app')
@section('title', 'Buku Menu')
@section('indexUrl', route('menu.index'))
@section('icon', 'bi-journal-text')

@section('toolbar')
    @if(auth()->user()?->role === 'admin')
        <a class="btn btn-primary btn-sm" href="{{ route('menu.create') }}">
            <i class="bi bi-plus-circle me-1"></i>Tambah Menu
        </a>
    @endif
@endsection

@section('content')
    @php($admin = auth()->user()?->role === 'admin')
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th>Alergen</th><th>Halal</th><th>Deskripsi</th>
                    @if($admin)
                        <th class="action-col">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="item-name">{{ $menu->nama }}</td>
                        <td><span class="badge bg-secondary">{{ $menu->kategori }}</span></td>
                        <td class="text-nowrap">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td>{{ $menu->alergen }}</td>
                        <td>
                            <span class="badge {{ $menu->halal === 'Ya' ? 'bg-success' : ($menu->halal === 'Tidak' ? 'bg-danger' : 'bg-warning text-dark') }}">{{ $menu->halal }}</span>
                        </td>
                        <td class="description">{{ $menu->deskripsi }}</td>
                        @if($admin)
                            <td class="action-col">
                                @include('layouts.actions', [
                                    'editUrl' => route('menu.edit', $menu->id),
                                    'deleteUrl' => route('menu.destroy', $menu->id),
                                    'confirm' => 'Yakin ingin menghapus menu ini?',
                                ])
                            </td>
                        @endif
                    </tr>
                @empty
                    @include('layouts.empty', ['columns' => $admin ? 8 : 7, 'text' => 'Belum ada data menu.'])
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
