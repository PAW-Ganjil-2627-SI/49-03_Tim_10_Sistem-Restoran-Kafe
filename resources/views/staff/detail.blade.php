@extends('layouts.app')
@section('title', 'Data Lengkap Pegawai')
@section('indexUrl', route('staff.index'))
@section('icon', 'bi-people')
@section('toolbar')
    <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-list-ul me-1"></i>Daftar Staff
    </a>
@endsection

@section('content')
    @php($admin = auth()->user()?->role === 'admin')
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th><th>Nama Pegawai</th><th>Jabatan</th><th>No. Telepon</th>
                    <th>Daerah</th><th>Shift</th><th>Jam Kerja</th>
                    @if($admin)
                        <th class="action-col">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($staffs as $staff)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="item-name">{{ $staff->nama }}</td>
                        <td><span class="badge bg-secondary">{{ $staff->pangkat }}</span></td>
                        <td>{{ $staff->telp }}</td>
                        <td>{{ $staff->daerah }}</td>
                        <td>{{ $staff->shift }}</td>
                        <td>{{ $staff->jam }}</td>
                        @if($admin)
                            <td class="action-col">
                                @include('layouts.actions', [
                                    'editUrl' => route('staff.edit', $staff),
                                    'deleteUrl' => route('staff.destroy', $staff),
                                    'confirm' => 'Yakin ingin menghapus data ini?',
                                ])
                            </td>
                        @endif
                    </tr>
                @empty
                    @include('layouts.empty', ['columns' => $admin ? 8 : 7, 'text' => 'Belum ada data.'])
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
