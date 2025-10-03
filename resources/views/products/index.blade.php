@extends('products.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Daftar Produk</h3>
  <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
</div>

<form class="row g-2 mb-3" method="GET" action="{{ route('products.index') }}">
  <div class="col-sm-10">
    <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Cari nama/desk...">
  </div>
  <div class="col-sm-2 d-grid">
    <button class="btn btn-outline-secondary">Cari</button>
  </div>
</form>

<div class="card">
  <div class="table-responsive">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Dibuat</th>
          <th width="160">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($products as $i => $p)
          <tr>
            <td>{{ ($products->currentPage()-1)*$products->perPage() + $i + 1 }}</td>
            <td>{{ $p->name }}</td>
            <td>Rp {{ number_format($p->price,0,',','.') }}</td>
            <td>{{ $p->stock }}</td>
            <td>{{ $p->created_at->format('d/m/Y') }}</td>
            <td>
              <a href="{{ route('products.edit',$p) }}" class="btn btn-sm btn-warning">Edit</a>
              <form action="{{ route('products.destroy',$p) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Hapus produk ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted">Belum ada data</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">
  {{ $products->links() }}
</div>
@endsection
