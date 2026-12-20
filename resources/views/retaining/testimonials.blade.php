@extends('layouts.app')

@section('content')
<h1 class="h4 mb-3">Testimoni &amp; Ulasan Pelanggan</h1>

@auth
  <form method="POST" action="{{ route('testimonials.store') }}" class="card card-body mb-4">
    @csrf
    <div class="row g-3">
      <div class="col-md-5">
        <label class="form-label">Produk (opsional)</label>
        <select name="product_id" class="form-select">
          <option value="">Umum / Toko Ragil Sport</option>
          @foreach($products as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Rating</label>
        <select name="rating" class="form-select" required>
          @for($i = 5; $i >= 1; $i--)
            <option value="{{ $i }}">{{ $i }} / 5</option>
          @endfor
        </select>
      </div>
      <div class="col-md-5">
        <label class="form-label">Komentar</label>
        <input type="text" name="comment" class="form-control" required placeholder="Tulis ulasan Anda...">
      </div>
    </div>
    <button class="btn btn-dark mt-3 align-self-start">Kirim Testimoni</button>
  </form>
@endauth

@forelse($testimonials as $t)
  <div class="border rounded p-3 mb-2">
    <strong>{{ $t->user->name ?? 'Pelanggan' }}</strong> · Rating {{ $t->rating }}/5
    @if($t->product) <span class="text-muted">({{ $t->product->name }})</span> @endif
    <div class="mt-1">{{ $t->comment }}</div>
  </div>
@empty
  <div class="alert alert-info">Belum ada testimoni.</div>
@endforelse
@endsection
