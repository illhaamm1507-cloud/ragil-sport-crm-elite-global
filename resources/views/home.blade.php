@extends('layouts.app')

@section('title', 'Beranda — Ragil Sport Jogja')

@section('content')
    @php
        $featuredProducts = collect($products ?? $featuredProducts ?? []);
        if ($featuredProducts->isEmpty()) {
            $featuredProducts = \App\Models\Product::with('category')
                ->where('is_active', true)
                ->latest('id')
                ->take(3)
                ->get();
        }
    @endphp

    {{-- Hero Section --}}
    <section class="rounded-4 overflow-hidden mb-5 shadow-sm border" style="background: linear-gradient(125deg, #111827 0%, #1f2937 58%, #7c2d12 100%);">
        <div class="row g-0 align-items-center">
            <div class="col-lg-7 p-4 p-md-5 text-white">
                <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background-color: rgba(249, 115, 22, 0.2); color: #fdba74; border: 1px solid rgba(251, 146, 60, 0.4);">
                    Selokan Mataram, Sleman · e-CRM Sport Store
                </span>
                <h1 class="display-6 fw-bold lh-sm mb-3">
                    Perlengkapan Tim &amp; Komunitas Olahraga di Jogja
                </h1>
                <p class="text-light opacity-75 mb-4" style="max-width: 560px;">
                    Belanja jersey dry-fit, sepatu futsal, dan perlengkapan tanding dengan riwayat pesanan terdata, poin loyalitas otomatis, serta kanal pengaduan yang responsif.
                </p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ url('/produk') }}" class="btn fw-semibold px-4 py-2 text-white" style="background-color: #ea580c;">
                        Jelajahi Katalog
                    </a>
                    <a href="{{ url('/testimoni') }}" class="btn btn-outline-light px-4 py-2">
                        Lihat Testimoni
                    </a>
                </div>
                <div class="row g-3 pt-2 border-top border-secondary border-opacity-50" style="max-width: 520px;">
                    <div class="col-4">
                        <div class="fw-bold fs-5 text-white">Bronze–Gold</div>
                        <small class="text-light opacity-75">Tier Member</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-5 text-white">Poin &amp; Promo</div>
                        <small class="text-light opacity-75">Tukar Voucher</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-5 text-white">Fast Support</div>
                        <small class="text-light opacity-75">Tracking Order</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 p-4 p-md-5 pt-0 pt-lg-5">
                <div class="row g-3">
                    @foreach ($featuredProducts->take(2) as $preview)
                        @php
                            $rawPreview = $preview->photo ?: $preview->image;
                            $previewUrl = $rawPreview
                                ? (\Illuminate\Support\Str::startsWith($rawPreview, ['http://', 'https://'])
                                    ? $rawPreview
                                    : asset(ltrim($rawPreview, '/')))
                                : 'https://placehold.co/600x400/1f2937/f8fafc?text=Ragil+Sport';
                        @endphp
                        <div class="{{ $loop->first ? 'col-12' : 'col-12' }}">
                            <a href="{{ url('/produk/' . $preview->slug) }}" class="text-decoration-none">
                                <div class="card border-0 rounded-3 overflow-hidden shadow" style="background-color: rgba(255,255,255,0.06);">
                                    <div class="d-flex align-items-center">
                                        <img
                                            src="{{ $previewUrl }}"
                                            alt="{{ $preview->name }}"
                                            style="width: 112px; height: 84px; object-fit: cover; flex-shrink: 0;"
                                        >
                                        <div class="p-3 text-white">
                                            <div class="small text-warning fw-semibold">Produk Pilihan</div>
                                            <div class="fw-semibold small text-truncate" style="max-width: 220px;">
                                                {{ $preview->name }}
                                            </div>
                                            <div class="small text-light opacity-75">
                                                Rp {{ number_format((int) $preview->price, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Keunggulan Singkat --}}
    <section class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="p-4 rounded-3 border bg-white h-100">
                <div class="fw-bold mb-1">Katalog Siap Tim</div>
                <p class="text-muted small mb-0">
                    Pilihan ukuran dan stok terkelola untuk kebutuhan latihan rutin, turnamen kampus, maupun pesanan satuan.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 rounded-3 border bg-white h-100">
                <div class="fw-bold mb-1">Loyalitas Transparan</div>
                <p class="text-muted small mb-0">
                    Setiap transaksi tercatat di profil pelanggan beserta mutasi perolehan dan penukaran poin voucher.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 rounded-3 border bg-white h-100">
                <div class="fw-bold mb-1">Layanan Purna Jual</div>
                <p class="text-muted small mb-0">
                    Ajukan pengaduan atau ulasan langsung dari akunmu agar tim Ragil Sport dapat menindaklanjuti lebih cepat.
                </p>
            </div>
        </div>
    </section>

    {{-- Produk Unggulan --}}
    <section class="mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Produk Unggulan</h2>
                <p class="text-muted small mb-0">Item terpopuler dari katalog Ragil Sport Jogja.</p>
            </div>
            <a href="{{ url('/produk') }}" class="btn btn-sm btn-outline-dark">Semua produk →</a>
        </div>

        <div class="row g-4">
            @forelse ($featuredProducts as $product)
                @php
                    $rawPhoto = $product->photo ?: $product->image;
                    $imgUrl = $rawPhoto
                        ? (\Illuminate\Support\Str::startsWith($rawPhoto, ['http://', 'https://'])
                            ? $rawPhoto
                            : asset(ltrim($rawPhoto, '/')))
                        : 'https://placehold.co/600x400?text=Ragil+Sport';
                @endphp

                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                        <img
                            src="{{ $imgUrl }}"
                            alt="{{ $product->name }}"
                            class="card-img-top w-100"
                            style="height: 220px; object-fit: cover;"
                        >
                        <div class="card-body d-flex flex-column p-4">
                            @if ($product->category)
                                <span class="badge bg-light text-dark border align-self-start mb-2">
                                    {{ $product->category->name }}
                                </span>
                            @endif
                            <h3 class="h6 fw-bold card-title mb-2">{{ $product->name }}</h3>
                            <p class="text-muted small flex-grow-1 mb-3">
                                {{ \Illuminate\Support\Str::limit($product->description, 90) }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="fw-bold text-dark">
                                    Rp {{ number_format((int) $product->price, 0, ',', '.') }}
                                </span>
                                <a href="{{ url('/produk/' . $product->slug) }}" class="btn btn-sm btn-dark px-3">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center mb-0">
                        Belum ada produk untuk ditampilkan.
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    {{-- CTA Bawah --}}
    <section class="p-4 p-md-5 rounded-4 border bg-light d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h5 fw-bold mb-1">Butuh bantuan ukuran tim atau kendala pesanan?</h2>
            <p class="text-muted small mb-0">
                Masuk ke akunmu untuk memantau status order, riwayat poin, atau menyampaikan pengaduan.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ url('/pengaduan') }}" class="btn btn-dark">Pusat Pengaduan</a>
            <a href="{{ url('/login') }}" class="btn btn-outline-dark">Masuk Akun</a>
        </div>
    </section>
@endsection
