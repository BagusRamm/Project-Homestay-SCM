@csrf

<div class="mb-3">
    <label for="room_name" class="form-label fw-semibold small">Nama Kamar</label>
    <input id="room_name" type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $room->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="room_description" class="form-label fw-semibold small">Deskripsi</label>
    <textarea id="room_description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $room->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="room_price" class="form-label fw-semibold small">Harga per malam (Rp)</label>
        <input id="room_price" type="number" name="price" class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $room->price ?? '') }}">
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="room_capacity" class="form-label fw-semibold small">Kapasitas (orang)</label>
        <input id="room_capacity" type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror"
               value="{{ old('capacity', $room->capacity ?? '') }}">
        @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-4">
    <label for="room_image" class="form-label fw-semibold small">Gambar (jpg/png, maks 2 MB)</label>
    <input id="room_image" type="file" name="image" class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if (!empty($room->image_url))
        <img src="{{ $room->image_url }}" class="mt-2 rounded-3 border" style="height: 110px; object-fit: cover;" alt="Gambar saat ini">
    @endif
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-noir-purple px-4">Simpan</button>
    <a href="{{ route('admin.rooms.index') }}" class="btn btn-noir-outline">Batal</a>
</div>
