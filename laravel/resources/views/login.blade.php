{{-- Form login administrator dengan token CSRF dan validasi input. --}}
@extends('layout')
@section('title', 'Masuk Admin')
@section('content')
  <section class="page login-page">
    <div class="panel">
      <span class="icon-box">@include('icon', ['icon' => 'lock'])</span>
      <p class="eyebrow detail-tag">AREA ADMINISTRATOR</p>
      <h1>Masuk Admin</h1>
      <p class="intro">Masuk untuk mengelola informasi RuangKampus.</p>
      @include('errors')
      <form method="post" action="{{ route('login.submit') }}" class="stack">
        @csrf
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label>
        <label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label>
        <button class="button primary" type="submit">Masuk @include('icon', ['icon' => 'arrow', 'size' => 18])</button>
      </form>
    </div>
  </section>
@endsection
