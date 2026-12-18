@extends('layouts.app')

@section('title', 'Edit Kamar')

@section('content')
<div class="container py-4" style="max-width:700px">
    <h1 class="mb-4">Edit Kamar</h1>
    <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.rooms._form')
    </form>
</div>
@endsection