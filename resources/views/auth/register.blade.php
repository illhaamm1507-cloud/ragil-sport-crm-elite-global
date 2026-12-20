@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h1 class="h4 mb-3">Registrasi Pelanggan</h1>
    <form method="POST" action="{{ route('register') }}" class="card card-body">
      @csrf
      <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
      <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
      <div class="mb-3"><label class="form-label">No. HP</label><input type="text" name="phone" class="form-control" value="{{ old('phone') }}"></div>
      <div class="mb-3"><label class="form-label">Alamat</label><textarea name="address" rows="2" class="form-control">{{ old('address') }}</textarea></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
      <button type="submit" class="btn btn-dark">Daftar</button>
    </form>
  </div>
</div>
@endsection
