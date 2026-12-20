<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ragil Sport Jogja — e-CRM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --rs-ink: #0f172a;
      --rs-accent: #ea580c;
      --rs-accent-dark: #c2410c;
      --rs-surface: #f8fafc;
      --rs-border: #e2e8f0;
    }
    body {
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      background: var(--rs-surface);
      color: var(--rs-ink);
    }
    .navbar-rs {
      background: rgba(15, 23, 42, 0.96);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255,255,255,0.08);
    }
    .brand-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-weight: 800;
      letter-spacing: -0.02em;
    }
    .brand-dot {
      width: 10px;
      height: 10px;
      border-radius: 999px;
      background: linear-gradient(135deg, #f97316, #facc15);
    }
    .hero-rs {
      position: relative;
      overflow: hidden;
      border-radius: 20px;
      background: linear-gradient(125deg, #0f172a 0%, #1e293b 55%, #7c2d12 100%);
      color: #fff;
      box-shadow: 0 18px 40px -20px rgba(15, 23, 42, 0.55);
    }
    .hero-rs::after {
      content: "";
      position: absolute;
      right: -80px;
      top: -80px;
      width: 260px;
      height: 260px;
      border-radius: 999px;
      background: radial-gradient(circle, rgba(251,146,60,0.35), transparent 70%);
      pointer-events: none;
    }
    .card-rs {
      border: 1px solid var(--rs-border);
      border-radius: 16px;
      background: #fff;
      transition: transform .18s ease, box-shadow .18s ease;
    }
    .card-rs:hover {
      transform: translateY(-3px);
      box-shadow: 0 14px 28px -18px rgba(15, 23, 42, 0.35);
    }
    .btn-rs {
      background: var(--rs-accent);
      border-color: var(--rs-accent);
      color: #fff;
      font-weight: 600;
    }
    .btn-rs:hover {
      background: var(--rs-accent-dark);
      border-color: var(--rs-accent-dark);
      color: #fff;
    }
    .promo-pill {
      border-left: 4px solid var(--rs-accent);
      border-radius: 14px;
      background: #fff;
    }
    .footer-rs {
      border-top: 1px solid var(--rs-border);
      background: #fff;
      color: #64748b;
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark navbar-rs sticky-top mb-4 py-3">
  <div class="container">
    <a class="navbar-brand brand-badge" href="{{ route('home') }}">
      <span class="brand-dot"></span>
      <span>Ragil Sport</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navRS">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navRS">
      <ul class="navbar-nav me-auto gap-lg-1">
        <li class="nav-item"><a class="nav-link @if(request()->routeIs('home')) active fw-semibold @endif" href="{{ route('home') }}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link @if(request()->routeIs('products.*')) active fw-semibold @endif" href="{{ route('products.index') }}">Katalog</a></li>
        <li class="nav-item"><a class="nav-link @if(request()->routeIs('testimonials.*')) active fw-semibold @endif" href="{{ route('testimonials.index') }}">Testimoni</a></li>
        @auth
          <li class="nav-item">
            <a class="nav-link @if(request()->routeIs('cart.*')) active fw-semibold @endif" href="{{ route('cart.index') }}">
              Keranjang
              @php $cartCount = collect(session('cart', []))->sum('qty'); @endphp
              @if($cartCount > 0)
                <span class="badge rounded-pill bg-warning text-dark ms-1">{{ $cartCount }}</span>
              @endif
            </a>
          </li>
          <li class="nav-item"><a class="nav-link @if(request()->routeIs('complaints.*')) active fw-semibold @endif" href="{{ route('complaints.index') }}">Pengaduan</a></li>
          @if(in_array(auth()->user()->role, ['admin', 'owner'], true))
            <li class="nav-item"><a class="nav-link text-warning fw-semibold" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
          @endif
        @endauth
      </ul>
      <div class="d-flex gap-2 mt-2 mt-lg-0">
        @auth
          <a class="btn btn-sm btn-outline-light px-3" href="{{ route('profile.index') }}">{{ auth()->user()->name }}</a>
          <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="btn btn-sm btn-outline-danger">Keluar</button>
          </form>
        @else
          <a class="btn btn-sm btn-outline-light px-3" href="{{ route('login') }}">Masuk</a>
          <a class="btn btn-sm btn-rs px-3" href="{{ route('register') }}">Daftar</a>
        @endauth
      </div>
    </div>
  </div>
</nav>

<main class="container flex-grow-1 mb-5">
  @if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3">{{ $errors->first() }}</div>
  @endif
  @yield('content')
</main>

<footer class="footer-rs py-4 mt-auto">
  <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
    <div><strong>Ragil Sport Selokan Mataram</strong> · Seturan, Sleman, Yogyakarta</div>
    <div>e-CRM Kelompok Elite Global (Laravel)</div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
