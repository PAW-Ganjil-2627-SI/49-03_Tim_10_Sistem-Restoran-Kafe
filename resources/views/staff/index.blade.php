@extends('layouts.app')
@section('title', 'Staff & Pegawai')
@section('indexUrl', route('staff.index'))
@section('icon', 'bi-people')

@section('toolbar')
    @if(auth()->user()?->role === 'admin')
        <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="collapse"
                data-bs-target="#tambah-staff" aria-controls="tambah-staff" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}">
            <i class="bi bi-plus-circle me-1"></i>Tambah Staff
        </button>
    @endif
@endsection

@section('content')
    @if(auth()->user()?->role === 'admin')
        <div id="tambah-staff" class="collapse {{ $errors->any() ? 'show' : '' }}">
            <form action="{{ route('staff.store') }}" method="POST" class="p-3 p-md-4 resto-fields">
                @csrf
                <h2 class="h6 fw-bold mb-3">Tambah Staff Baru</h2>
                @include('staff.fields')
                <div class="resto-footer">
                    <button type="submit" class="btn btn-primary">Tambah Pegawai</button>
                    <button type="button" class="btn btn-secondary" data-bs-toggle="collapse" data-bs-target="#tambah-staff">Batal</button>
                </div>
            </form>
        </div>
    @endif
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0 staff-list">
            <thead class="table-dark">
                <tr><th>No</th><th>Nama Pegawai</th><th class="action-col">Detail</th></tr>
            </thead>
            <tbody>
                @forelse($staffs as $staff)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="item-name">{{ $staff->nama }}</td>
                        <td class="action-col">
                            <a href="{{ route('staff.detail') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    @include('layouts.empty', ['columns' => 3, 'text' => 'Belum ada pegawai.'])
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
