@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Profil &amp; Riwayat Pelanggan</h1>
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="border rounded p-3"><div class="small text-muted">Level Member</div><strong>{{ $user->level_member }}</strong></div></div>
  <div class="col-md-4"><div class="border rounded p-3"><div class="small text-muted">Poin Loyalitas</div><strong>{{ $user->points }} pts</strong></div></div>
  <div class="col-md-4"><div class="border rounded p-3"><div class="small text-muted">Total Pesanan</div><strong>{{ $orders->count() }}</strong></div></div>
</div>

<form method="POST" action="{{ route('profile.update') }}" class="card card-body mb-4">
  @csrf
  @method('PUT')
  <div class="row g-3">
    <div class="col-md-4"><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
    <div class="col-md-4"><input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
    <div class="col-md-4"><input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}"></div>
  </div>
  <button type="submit" class="btn btn-dark mt-3 align-self-start">Simpan Perubahan</button>
</form>

<h2 class="h5 mb-2">Riwayat Pesanan</h2>
<table class="table table-bordered mb-4">
  <thead>
    <tr><th>No. Order</th><th>Item</th><th>Diskon</th><th>Total</th><th>Status</th><th>Tanggal</th></tr>
  </thead>
  <tbody>
    @forelse($orders as $order)
      <tr>
        <td>{{ $order->order_number }}</td>
        <td>
          @foreach($order->items as $it)
            <div>{{ $it->product->name ?? '-' }} ({{ $it->size }}) x{{ $it->qty }}</div>
          @endforeach
        </td>
        <td>Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
        <td>{{ $order->status }}</td>
        <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center">Belum ada transaksi.</td></tr>
    @endforelse
  </tbody>
</table>

<h2 class="h5 mb-2">Mutasi Poin Loyalitas</h2>
<table class="table table-bordered">
  <thead>
    <tr><th>Jenis</th><th>Poin</th><th>Keterangan</th><th>Tanggal</th></tr>
  </thead>
  <tbody>
    @forelse($pointTransactions as $pt)
      <tr>
        <td>{{ $pt->type }}</td>
        <td>{{ $pt->points }}</td>
        <td>{{ $pt->description }}</td>
        <td>{{ $pt->created_at->format('d-m-Y H:i') }}</td>
      </tr>
    @empty
      <tr><td colspan="4" class="text-center">Belum ada mutasi poin.</td></tr>
    @endforelse
  </tbody>
</table>
@endsection
