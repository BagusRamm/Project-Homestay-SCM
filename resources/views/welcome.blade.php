@extends('layouts.app')
@section('content')
    <h1>Selamat datang di Homestay</h1>

    <div class="mt-3">
    @auth
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-dark">Kelola Kamar</a>
        @else
            <a href="{{ route('rooms.index') }}" class="btn btn-dark">Kamar</a>
        @endif
    @else
        <a href="{{ route('rooms.index') }}" class="btn btn-dark">Kamar</a>
    @endauth
</div>
@endsection

