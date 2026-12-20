@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4 mb-0">Katalog Produk / Layanan</h1>
  <form method="GET" action="{{ route('products.index') }}">
    <select name="kategori" class="form-select form-select-sm" onchange="this.form.submit()">
      <option value="">Semua Kategori</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->slug }}" @selected(request('kategori') === $cat->slug)>{{ $cat->name }}</option>
      @endforeach
    </select>
  </form>
</div>

<div class="row g-3">
  @forelse($products as $product)
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body d-flex flex-column">
          <span class="badge bg-secondary align-self-start mb-2">{{ $product->category->name ?? '-' }}</span>
          <h2 class="h6">{{ $product->name }}</h2>
          <p class="small text-muted">{{ \Illuminate\Support\Str::limit($product->description, 90) }}</p>
          <p class="fw-bold mt-auto">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
          <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-dark">Pilih Ukuran &amp; Pesan</a>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12"><div class="alert alert-info">Belum ada produk.</div></div>
  @endforelse
</div>
@endsection
