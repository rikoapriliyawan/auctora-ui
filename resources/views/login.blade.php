@extends('layout')
@section('judul', 'Masuk')
@section('isi')
<div class="login kartu">
  <h1>Masuk</h1>
  <form method="POST" action="{{ route('login.proses') }}">
    @csrf
    <label>Username
      <input name="username" value="{{ old('username') }}" autofocus required>
    </label>
    <label>Password
      <input name="password" type="password" required>
    </label>
    @if($errors->any())<div class="notif galat">{{ $errors->first() }}</div>@endif
    <button type="submit">Masuk</button>
  </form>
</div>
@endsection
