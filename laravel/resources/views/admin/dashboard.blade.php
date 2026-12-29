{{-- Dashboard admin yang menampilkan jumlah kategori, organisasi, dan kegiatan. --}}
@extends('layout')
@section('title', 'Dashboard Admin')
@section('content')
  <section class="page">
    @include('admin.nav')
    <p class="eyebrow">AREA ADMINISTRATOR</p>
    <h1>Dashboard Admin</h1>
    <p class="intro">Selamat datang, {{ auth()->user()->name }}. Kelola informasi kampus dari sini.</p>
    <div class="activity-grid">
      @foreach($counts as $kind => [$title, $count])
        <a class="panel metric" href="{{ route('admin.index', $kind) }}"><strong>{{ $count }}</strong><span>{{ $title }}</span></a>
      @endforeach
    </div>
  </section>
@endsection
