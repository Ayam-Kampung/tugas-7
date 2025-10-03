@extends('products.app')

@section('content')
<h3 class="mb-3">Edit Produk</h3>

<form method="POST" action="{{ route('products.update',$product) }}" class="card card-body">
  @csrf @method('PUT')

  <div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="name" value="{{ old('name',$product->name) }}" class="form-control" required>
    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control">{{ old('description',$product->description) }}</textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Harga</label>
    <input type="number" step="0.01" name="price" value="{{ old('price',$product->price) }}" class="form-control" required>
    @error('price') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Stok</label>
    <input type="number" name="stock" value="{{ old('stock',$product->stock) }}" class="form-control" required>
    @error('stock') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="d-flex gap-2">
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
  </div>
</form>
@endsection
