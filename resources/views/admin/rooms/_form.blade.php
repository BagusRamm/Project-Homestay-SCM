@csrf

<div class="mb-3">
    <label class="form-label">Nama Kamar</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $room->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $room->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga per malam (Rp)</label>
        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
               value="{{ old('price', $room->price ?? '') }}">
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Kapasitas (orang)</label>
        <input type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror"
               value="{{ old('capacity', $room->capacity ?? '') }}">
        @error('capacity') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Gambar (jpg/png, maks 2 MB)</label>
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if (!empty($room->image_url))
        <img src="{{ $room->image_url }}" class="mt-2 rounded" style="height:100px" alt="Gambar saat ini">
    @endif
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Batal</a>