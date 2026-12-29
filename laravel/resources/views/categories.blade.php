{{-- Halaman daftar kategori organisasi dan jumlah organisasi di setiap kategori. --}}
@extends('layout')
@section('title', 'Kategori')
@section('content')
  <section class="page">
    <p class="eyebrow">JELAJAHI KOMUNITAS</p>
    <h1>Kategori Organisasi</h1>
    <p class="intro">Pilih kategori untuk menemukan organisasi yang sesuai dengan minatmu.</p>
    @include('category-grid')
  </section>
@endsection
