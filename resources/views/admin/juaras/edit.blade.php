@extends('layouts.admin')

@section('heading', 'Edit Juara')
@section('title', 'Edit Juara')

@section('content')
    <form method="POST" action="{{ route('admin.juaras.update', $juara) }}" class="max-w-2xl space-y-4 rounded-md border border-hijau/10 bg-white p-6">
        @csrf
        @method('PUT')
        @include('admin.juaras._form')
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Perbarui</button>
            <a href="{{ route('admin.juaras.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
