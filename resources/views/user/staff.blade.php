@extends('layouts.app')
@section('title', 'Staff & Pegawai')
@section('icon', 'bi-people')
@section('indexUrl', route('staff.index'))

@section('content')
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle mb-0 viewer-directory">
            <thead class="table-dark">
                <tr><th>No</th><th>Nama Depan</th><th>Jabatan</th></tr>
            </thead>
            <tbody>
                @forelse($people as $person)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="item-name">{{ $person['nama'] }}</td>
                        <td><span class="badge bg-secondary">{{ $person['pangkat'] }}</span></td>
                    </tr>
                @empty
                    @include('layouts.empty', ['columns' => 3, 'text' => 'Belum ada data pegawai.'])
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
