@extends('layouts.admin')

@section('heading', 'Tambah Event')
@section('title', 'Tambah Event')

@section('content')
    <form method="POST" action="{{ route('admin.events.store') }}" class="max-w-2xl space-y-4 rounded-md border border-hijau/10 bg-white p-6">
        @csrf
        @include('admin.events._form')
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.events.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
