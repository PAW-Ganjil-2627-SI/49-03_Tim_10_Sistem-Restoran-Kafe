@extends('layouts.app')
@section('title', 'Edit Data Staff')
@section('indexUrl', route('staff.index'))
@section('icon', 'bi-people')
@section('width', 'resto-form')
@section('content')
    <form action="{{ route('staff.update', $staff) }}" method="POST" class="p-3 p-md-4 resto-fields">
        @csrf
        @method('PUT')
        @include('staff.fields')
        <div class="resto-footer">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('staff.detail') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection
