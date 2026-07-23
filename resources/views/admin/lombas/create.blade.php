@extends('layouts.admin')

@section('heading', 'Tambah Lomba')
@section('title', 'Tambah Lomba')

@section('content')
    <form method="POST" action="{{ route('admin.lombas.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-4 rounded-md border border-hijau/10 bg-white p-6">
        @csrf
        @include('admin.lombas._form')
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.lombas.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
