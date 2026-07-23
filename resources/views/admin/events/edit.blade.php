@extends('layouts.admin')

@section('heading', 'Edit Event')
@section('title', 'Edit Event')

@section('content')
    <form method="POST" action="{{ route('admin.events.update', $event) }}" class="max-w-2xl space-y-4 rounded-md border border-hijau/10 bg-white p-6">
        @csrf
        @method('PUT')
        @include('admin.events._form')
        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Perbarui</button>
            <a href="{{ route('admin.events.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
