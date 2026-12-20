@extends('layouts.app')

@section('content')
<section class="hero-rs p-4 p-md-5 mb-4">
  <div class="row align-items-center g-4 position-relative" style="z-index:1;">
    <div class="col-lg-8">
      <span class="badge rounded-pill bg-warning text-dark mb-3 px-3 py-2">Acquiring · Katalog &amp; Promo Digital</span>
      <h1 class="display-6 fw-extrabold mb-2">Perlengkapan &amp; Jersey Tim Ragil Sport Jogja</h1>
      <p class="text-white-50 mb-4">
        Cek stok ukuran real-time, kumpulkan poin loyalitas otomatis, dan pantau riwayat pesanan tanpa perlu antre chat di kawasan Selokan Mataram.
      </p>
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('products.index') }}" class="btn btn-rs btn-lg px-4">Jelajahi Katalog</a>
        @guest
          <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">Daftar Member</a>
        @else
          <a href="{{ route('profile.index') }}" class="btn btn-outline-light btn-lg px-4">Profil &amp; Poin Saya</a>
        @endguest
      </div>
    </div>
    <div class="col-lg-4">
      <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.14);">
        <div class="small text-warning fw-semibold mb-2">Program Loyalitas</div>
        <div class="fw-bold fs-5 mb-1">1 Poin / Rp10.000</div>
        <div class="small text-white-50 mb-3">Tukarkan 50 poin untuk voucher Rp10.000 &amp; naik level Bronze → Silver → Gold.</div>
        <div class="d-flex justify-content-between small border-top border-light border-opacity-25 pt-2">
          <span>300–500 trx/bln</span>
          <span class="text-warning">Seturan, DIY</span>
        </div>
      </div>
    </div>
  </div>
</section>

@if($promos->count())
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 fw-bold mb-0">Promo Aktif</h2>
    <span class="small text-muted">Berlaku di transaksi website</span>
  </div>
  <div class="row g-3 mb-4">
    @foreach($promos as $promo)
      <div class="col-md-6">
        <div class="promo-pill p-3 shadow-sm border">
          <div class="d-flex justify-content-between align-items-center">
            <span class="badge bg-dark">{{ $promo->code }}</span>
            <span class="small text-muted">s.d. {{ $promo->valid_until }}</span>
          </div>
          <div class="fw-bold mt-2">{{ $promo->title }}</div>
          <div class="small text-success fw-semibold">Potongan Rp {{ number_format($promo->discount, 0, ',', '.') }}</div>
        </div>
      </div>
    @endforeach
  </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h5 fw-bold mb-0">Produk Pilihan</h2>
  <a href="{{ route('products.index') }}" class="small text-decoration-none fw-semibold">Lihat semua →</a>
</div>
<div class="row g-3">
  @foreach($featuredProducts as $product)
    <div class="col-md-4">
      <div class="card card-rs h-100">
        <div class="card-body d-flex flex-column p-4">
          <span class="badge bg-light text-dark border align-self-start mb-2">{{ $product->category->name ?? 'Umum' }}</span>
          <h3 class="h6 fw-bold mb-2">{{ $product->name }}</h3>
          <p class="small text-muted mb-3">{{ \Illuminate\Support\Str::limit($product->description, 95) }}</p>
          <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
            <span class="fw-bold text-dark">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-dark px-3">Pilih Ukuran</a>
          </div>
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
