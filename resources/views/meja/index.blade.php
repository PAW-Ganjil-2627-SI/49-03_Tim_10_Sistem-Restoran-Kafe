@extends('layouts.app')
@section('title', 'Master Meja & Area')
@section('indexUrl', route('meja.index'))
@section('icon', 'bi-grid-3x3-gap')

@section('toolbar')
    @if(in_array(auth()->user()->role, ['admin', 'manager']))
        <a href="{{ route('meja.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Tambah Meja
        </a>
    @endif
@endsection

@section('content')
    @php($manage = in_array(auth()->user()->role, ['admin', 'manager']))
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th><th>Foto</th><th>Nomor Meja</th><th>Kapasitas</th><th>Lokasi</th><th>Status</th>
                    @if($manage)
                        <th class="action-col">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($meja as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if(!empty($item->gambar))
                                <img src="{{ asset($item->gambar) }}" alt="Meja {{ $item->nomor_meja }}" class="photo rounded border">
                            @else
                                <span class="text-muted small">Tanpa Foto</span>
                            @endif
                        </td>
                        <td class="item-name">{{ $item->nomor_meja }}</td>
                        <td>{{ $item->kapasitas }} Orang</td>
                        <td><span class="badge bg-secondary">{{ $item->lokasi }}</span></td>
                        <td>
                            @if(strtolower($item->status) === 'tersedia')
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ $item->status }}</span>
                            @endif
                        </td>
                        @if($manage)
                            <td class="action-col">
                                @include('layouts.actions', [
                                    'editUrl' => route('meja.edit', $item->id),
                                    'deleteUrl' => auth()->user()->role === 'admin' ? route('meja.destroy', $item->id) : null,
                                    'confirm' => 'Apakah Anda yakin ingin menghapus meja '.$item->nomor_meja.'?',
                                ])
                            </td>
                        @endif
                    </tr>
                @empty
                    @include('layouts.empty', ['columns' => $manage ? 7 : 6, 'text' => 'Belum ada data meja yang tersimpan.'])
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
