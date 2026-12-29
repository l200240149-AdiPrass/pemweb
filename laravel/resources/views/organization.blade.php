{{-- Halaman profil organisasi beserta kategori dan daftar kegiatan terkait. --}}
@extends('layout')
@section('title', $organization->name)
@section('content')
  <section class="page">
    <a class="text-link" href="{{ route('organizations') }}">← Kembali ke organisasi</a>
    <p class="eyebrow detail-tag">{{ $organization->category->name }}</p>
    <h1>{{ $organization->name }}</h1>
    <div class="panel detail"><h2>Tentang organisasi</h2><p class="prose-text">{{ $organization->description }}</p></div>
    <section class="section"><h2>Kegiatan organisasi</h2>@include('activity-grid', ['items' => $activities]) @include('pagination', ['items' => $activities])</section>
  </section>
@endsection
