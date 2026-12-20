@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Dashboard Admin &amp; Owner CRM</h1>

<div class="row g-3 mb-4">
  <div class="col-md-2"><div class="border rounded p-3"><div class="small text-muted">Pelanggan</div><strong>{{ $stats['customers'] }}</strong></div></div>
  <div class="col-md-2"><div class="border rounded p-3"><div class="small text-muted">Produk</div><strong>{{ $stats['products'] }}</strong></div></div>
  <div class="col-md-3"><div class="border rounded p-3"><div class="small text-muted">Pesanan</div><strong>{{ $stats['orders'] }}</strong></div></div>
  <div class="col-md-3"><div class="border rounded p-3"><div class="small text-muted">Omzet Tercatat</div><strong>Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</strong></div></div>
  <div class="col-md-2"><div class="border rounded p-3"><div class="small text-muted">Keluhan Aktif</div><strong>{{ $stats['open_complaints'] }}</strong></div></div>
</div>

<div class="row g-4 mb-4">
  <div class="col-md-6">
    <form method="POST" action="{{ route('admin.products.store') }}" class="card card-body">
      @csrf
      <h2 class="h6 mb-2">Tambah Produk Baru</h2>
      <div class="mb-2">
        <select name="category_id" class="form-select form-select-sm" required>
          @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="mb-2"><input type="text" name="name" class="form-control form-control-sm" placeholder="Nama produk" required></div>
      <div class="row g-2 mb-2">
        <div class="col-6"><input type="number" name="price" class="form-control form-control-sm" placeholder="Harga (Rp)" required></div>
        <div class="col-3"><input type="text" name="size" class="form-control form-control-sm" placeholder="Ukuran" required></div>
        <div class="col-3"><input type="number" name="stock" class="form-control form-control-sm" placeholder="Stok" required></div>
      </div>
      <textarea name="description" rows="2" class="form-control form-control-sm mb-2" placeholder="Deskripsi"></textarea>
      <button class="btn btn-sm btn-dark">Simpan Produk</button>
    </form>
  </div>

  <div class="col-md-6">
    <form method="POST" action="{{ route('admin.promos.store') }}" class="card card-body">
      @csrf
      <h2 class="h6 mb-2">Tambah Promo</h2>
      <div class="row g-2 mb-2">
        <div class="col-5"><input type="text" name="code" class="form-control form-control-sm" placeholder="Kode (mis. JOGJA20)" required></div>
        <div class="col-7"><input type="text" name="title" class="form-control form-control-sm" placeholder="Judul promo" required></div>
      </div>
      <div class="row g-2 mb-2">
        <div class="col-6"><input type="number" name="discount" class="form-control form-control-sm" placeholder="Diskon (Rp)" required></div>
        <div class="col-6"><input type="date" name="valid_until" class="form-control form-control-sm" required></div>
      </div>
      <button class="btn btn-sm btn-dark">Simpan Promo</button>
    </form>
  </div>
</div>

<h2 class="h5 mb-2">Kelola Pesanan</h2>
<table class="table table-bordered mb-4">
  <thead><tr><th>No. Order</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Ubah</th></tr></thead>
  <tbody>
    @foreach($orders as $o)
      <tr>
        <td>{{ $o->order_number }}</td>
        <td>{{ $o->user->name ?? '-' }}</td>
        <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
        <td>{{ $o->status }}</td>
        <td>
          <form method="POST" action="{{ route('admin.orders.status', $o) }}" class="d-flex gap-1">@csrf @method('PATCH')
            <select name="status" class="form-select form-select-sm">
              @foreach(['pending','confirmed','shipped','completed','cancelled'] as $st)
                <option value="{{ $st }}" @selected($o->status === $st)>{{ $st }}</option>
              @endforeach
            </select>
            <button class="btn btn-sm btn-outline-dark">Simpan</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

<h2 class="h5 mb-2">Tanggapi Pengaduan</h2>
<table class="table table-bordered">
  <thead><tr><th>Pelanggan</th><th>Pesan</th><th>Status</th><th>Tanggapan</th></tr></thead>
  <tbody>
    @foreach($complaints as $c)
      <tr>
        <td>{{ $c->user->name ?? '-' }}</td>
        <td>{{ $c->message }}</td>
        <td>{{ $c->status }}</td>
        <td>
          <form method="POST" action="{{ route('admin.complaints.reply', $c) }}" class="d-flex gap-1">@csrf @method('PATCH')
            <input type="text" name="response" class="form-control form-control-sm" value="{{ $c->response }}" placeholder="Balasan..." required>
            <select name="status" class="form-select form-select-sm" style="max-width: 120px;">
              @foreach(['open','process','resolved'] as $st)
                <option value="{{ $st }}" @selected($c->status === $st)>{{ $st }}</option>
              @endforeach
            </select>
            <button class="btn btn-sm btn-dark">Kirim</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
