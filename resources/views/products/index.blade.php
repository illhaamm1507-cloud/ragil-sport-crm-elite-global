@extends('layouts.app')

@section('title', 'Katalog Produk — Ragil Sport Jogja')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 mb-1">Katalog Produk</h1>
            <p class="text-muted mb-0">Pilih perlengkapan olahraga sesuai kebutuhan tim atau latihanmu.</p>
        </div>
        @if (!empty($categories))
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ url('/produk') }}" class="btn btn-sm {{ request('category') ? 'btn-outline-secondary' : 'btn-dark' }}">
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ url('/produk?category=' . $category->slug) }}"
                        class="btn btn-sm {{ request('category') === $category->slug ? 'btn-dark' : 'btn-outline-secondary' }}"
                    >
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="row g-4">
        @forelse ($products as $product)
            @php
                $rawPhoto = $product->photo ?: $product->image;
                $imgUrl = $rawPhoto
                    ? (\Illuminate\Support\Str::startsWith($rawPhoto, ['http://', 'https://'])
                        ? $rawPhoto
                        : asset(ltrim($rawPhoto, '/')))
                    : 'https://placehold.co/600x400?text=Ragil+Sport';
            @endphp

            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img
                        src="{{ $imgUrl }}"
                        alt="{{ $product->name }}"
                        class="card-img-top w-100"
                        style="height: 220px; object-fit: cover;"
                    >
                    <div class="card-body d-flex flex-column">
                        @if ($product->relationLoaded('category') && $product->category)
                            <small class="text-muted mb-1">{{ $product->category->name }}</small>
                        @endif
                        <h2 class="h6 card-title">{{ $product->name }}</h2>
                        <p class="text-muted small flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($product->description, 95) }}
                        </p>
                        <p class="fw-bold text-primary mb-3">
                            Rp {{ number_format((int) $product->price, 0, ',', '.') }}
                        </p>
                        <a href="{{ url('/produk/' . $product->slug) }}" class="btn btn-dark btn-sm w-100">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center mb-0">
                    Produk belum tersedia.
                </div>
            </div>
        @endforelse
    </div>

    @if (method_exists($products, 'links'))
        <div class="mt-4">
            {{ $products->withQueryString()->links() }}
        </div>
    @endif
@endsection
