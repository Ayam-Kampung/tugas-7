@extends('products.app')

@section('content')
<h3 class="mb-3">Tambah Produk</h3>

<form method="POST" action="{{ route('products.store') }}" class="card card-body">
  @csrf
  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="form-control" required>
    @error('price') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Stok</label>
    <input type="number" name="stock" value="{{ old('stock',0) }}" class="form-control" required>
    @error('stock') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="d-flex gap-2">
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</form>
@endsection
