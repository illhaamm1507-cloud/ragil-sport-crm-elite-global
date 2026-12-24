@extends('layouts.app')

@section('title', $product->name . ' — Ragil Sport Jogja')

@section('content')
    @php
        $rawPhoto = $product->photo ?: $product->image;
        $imgUrl = $rawPhoto
            ? (\Illuminate\Support\Str::startsWith($rawPhoto, ['http://', 'https://'])
                ? $rawPhoto
                : asset(ltrim($rawPhoto, '/')))
            : 'https://placehold.co/800x600?text=Ragil+Sport';
    @endphp

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/produk') }}">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm overflow-hidden">
                <img
                    src="{{ $imgUrl }}"
                    alt="{{ $product->name }}"
                    class="w-100"
                    style="max-height: 440px; object-fit: cover;"
                >
            </div>
        </div>

        <div class="col-md-6">
            @if ($product->relationLoaded('category') && $product->category)
                <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
            @endif

            <h1 class="h3 fw-bold">{{ $product->name }}</h1>
            <p class="fs-4 fw-bold text-primary mb-3">
                Rp {{ number_format((int) $product->price, 0, ',', '.') }}
            </p>

            <p class="text-muted mb-4">
                {{ $product->description ?: 'Deskripsi produk belum ditambahkan.' }}
            </p>

            <form action="{{ url('/keranjang/tambah') }}" method="POST" class="d-flex flex-column gap-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if ($product->relationLoaded('sizes') && $product->sizes->isNotEmpty())
                    <div>
                        <label for="size_id" class="form-label fw-semibold">Pilih Ukuran</label>
                        <select name="size_id" id="size_id" class="form-select" required>
                            @foreach ($product->sizes as $size)
                                <option value="{{ $size->id }}" {{ (int) ($size->stock ?? 0) <= 0 ? 'disabled' : '' }}>
                                    {{ $size->size ?? $size->name }}
                                    @if (isset($size->stock))
                                        (Stok: {{ $size->stock }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div style="max-width: 160px;">
                    <label for="qty" class="form-label fw-semibold">Jumlah</label>
                    <input type="number" name="qty" id="qty" value="1" min="1" class="form-control" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark px-4">Tambah ke Keranjang</button>
                    <a href="{{ url('/produk') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection
