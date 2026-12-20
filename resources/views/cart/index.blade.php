@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Keranjang &amp; Pemesanan</h1>
@if(empty($cart))
  <div class="alert alert-info">Keranjang masih kosong. <a href="{{ route('products.index') }}">Lihat katalog</a>.</div>
@else
  <table class="table table-bordered align-middle">
    <thead>
      <tr><th>Produk</th><th>Ukuran</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      @foreach($cart as $key => $item)
        <tr>
          <td>{{ $item['name'] }}</td>
          <td>{{ $item['size'] }}</td>
          <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
          <td>{{ $item['qty'] }}</td>
          <td>Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</td>
          <td>
            <form method="POST" action="{{ route('cart.remove', $key) }}">@csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr><th colspan="4" class="text-end">Total</th><th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th></tr>
    </tfoot>
  </table>

  <form method="POST" action="{{ route('cart.checkout') }}" class="card card-body mt-3">
    @csrf
    <div class="mb-3">
      <label class="form-label">Alamat Pengiriman</label>
      <textarea name="shipping_address" rows="2" class="form-control" required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Catatan (opsional)</label>
      <input type="text" name="note" class="form-control" value="{{ old('note') }}">
    </div>
    @if(auth()->user()->points >= 50)
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="use_voucher" value="1" id="useVoucher">
        <label class="form-check-label" for="useVoucher">
          Tukarkan 50 poin untuk voucher diskon Rp10.000 (Poin Anda: {{ auth()->user()->points }})
        </label>
      </div>
    @endif
    <button type="submit" class="btn btn-success">Konfirmasi Pesanan</button>
  </form>
@endif
@endsection
