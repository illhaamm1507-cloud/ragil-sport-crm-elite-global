@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Pengaduan &amp; Layanan Pelanggan</h1>

<form method="POST" action="{{ route('complaints.store') }}" class="card card-body mb-4">
  @csrf
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Kategori</label>
      <input type="text" name="category" class="form-control" required placeholder="Ukuran / Stok / Pengiriman">
    </div>
    <div class="col-md-4">
      <label class="form-label">No. Pesanan (opsional)</label>
      <select name="order_id" class="form-select">
        <option value="">-</option>
        @foreach($orders as $o)
          <option value="{{ $o->id }}">{{ $o->order_number }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-12">
      <label class="form-label">Pesan / Keluhan</label>
      <textarea name="message" rows="2" class="form-control" required></textarea>
    </div>
  </div>
  <button class="btn btn-dark mt-3 align-self-start">Kirim Pengaduan</button>
</form>

<table class="table table-bordered">
  <thead>
    <tr><th>Kategori</th><th>Pesan</th><th>Status</th><th>Tanggapan Admin</th></tr>
  </thead>
  <tbody>
    @forelse($complaints as $c)
      <tr>
        <td>{{ $c->category }}</td>
        <td>{{ $c->message }}</td>
        <td>{{ $c->status }}</td>
        <td>{{ $c->response ?? '-' }}</td>
      </tr>
    @empty
      <tr><td colspan="4" class="text-center">Belum ada pengaduan.</td></tr>
    @endforelse
  </tbody>
</table>
@endsection
