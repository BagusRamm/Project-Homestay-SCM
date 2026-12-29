@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
<div class="mx-auto" style="max-width: 720px;">
    <a href="{{ route('admin.rooms.index') }}" class="btn btn-noir-outline btn-sm mb-3">&larr; Kembali ke Kelola Kamar</a>
    <h1 class="h3 noir-section-title mb-3">Tambah Kamar</h1>
    <div class="noir-card p-4" style="border-top: 4px solid var(--noir-purple);">
        <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.rooms._form')
        </form>
    </div>
</div>
@endsection
