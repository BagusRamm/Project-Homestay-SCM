@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
<div class="container py-4" style="max-width:700px">
    <h1 class="mb-4">Tambah Kamar</h1>
    <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.rooms._form')
    </form>
</div>
@endsection