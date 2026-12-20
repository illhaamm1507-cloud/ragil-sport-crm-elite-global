@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-5">
    <h1 class="h4 mb-3">Login Pelanggan</h1>
    <form method="POST" action="{{ route('login') }}" class="card card-body">
      @csrf
      <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
      <button type="submit" class="btn btn-dark">Masuk</button>
    </form>
  </div>
</div>
@endsection
