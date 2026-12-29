@extends('layouts.app')

@section('title', 'Kelola Kamar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h1 class="h3 noir-section-title mb-0">Kelola Kamar</h1>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-noir-purple">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Kamar
    </a>
</div>

@if (session('error'))
    <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
@endif

<div class="noir-table-card">
    <div class="table-responsive">
        <table class="table noir-table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Kapasitas</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rooms as $room)
                    <tr>
                        <td>
                            @if ($room->image_url)
                                <img src="{{ $room->image_url }}" class="rounded-3 border" style="height: 52px; width: 78px; object-fit: cover;" alt="{{ $room->name }}">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $room->name }}</td>
                        <td class="fw-bold tabular-nums">Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                        <td>{{ $room->capacity }} orang</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-sm btn-noir-dark">Edit</a>
                                <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kamar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">Belum ada kamar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">{{ $rooms->links() }}</div>
@endsection
