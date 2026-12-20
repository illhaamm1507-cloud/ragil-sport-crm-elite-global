@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-7">
    <span class="text-muted small">{{ $product->category->name ?? '-' }}</span>
    <h1 class="h3 mt-1">{{ $product->name }}</h1>
    <p class="fs-5 fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
    <p>{{ $product->description }}</p>

    <form method="POST" action="{{ route('cart.add') }}" class="mt-4">
      @csrf
      <input type="hidden" name="product_id" value="{{ $product->id }}">
      <div class="mb-3">
        <label class="form-label">Pilih Ukuran &amp; Stok</label>
        <select name="size_id" class="form-select" required>
          @foreach($product->sizes as $sz)
            <option value="{{ $sz->id }}" @disabled($sz->stock < 1)>
              {{ $sz->size }} (Stok: {{ $sz->stock }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="mb-3" style="max-width: 160px;">
        <label class="form-label">Jumlah</label>
        <input type="number" name="qty" value="1" min="1" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-dark">Tambah ke Keranjang</button>
    </form>
  </div>
</div>
@endsection
