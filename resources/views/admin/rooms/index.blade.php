@extends('layouts.app')

@section('title', 'Kelola Kamar')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">Kelola Kamar</h1>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">+ Tambah Kamar</a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>Gambar</th><th>Nama</th><th>Harga</th><th>Kapasitas</th><th style="width:170px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rooms as $room)
                <tr>
                    <td>
                        @if ($room->image_url)
                            <img src="{{ $room->image_url }}" style="height:50px" alt="">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $room->name }}</td>
                    <td>Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                    <td>{{ $room->capacity }}</td>
                    <td>
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus kamar ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada kamar.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $rooms->links() }}
</div>
@endsection