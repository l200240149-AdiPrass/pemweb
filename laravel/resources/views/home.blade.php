{{-- Halaman beranda: ringkasan jumlah data, kategori, dan beberapa kegiatan mendatang. --}}
@extends('layout')
@section('content')
  <section class="hero">
    <img src="{{ asset('images/kampus.webp') }}" alt="" class="hero-photo" data-fallback>
    <div class="hero-shade"></div>
    <svg class="hero-lines" aria-hidden="true" viewBox="0 0 400 260" fill="none"><circle cx="335" cy="230" r="91"/><circle cx="335" cy="230" r="114"/><circle cx="335" cy="230" r="137"/><circle cx="335" cy="230" r="160"/><circle cx="335" cy="230" r="183"/></svg>
    <div class="hero-copy">
      <p class="hero-tag"><span></span> PUSAT INFORMASI KAMPUS</p>
      <h1>Temukan Ruang,<br><em>Jalin Koneksi.</em></h1>
      <p>Jelajahi organisasi, unit kegiatan mahasiswa, dan berbagai agenda yang menghidupkan kampus.</p>
      <div class="actions">
        <a class="button light" href="{{ route('organizations') }}">Jelajahi Organisasi @include('icon', ['icon' => 'arrow', 'size' => 18])</a>
        <a class="button glass" href="{{ route('activities') }}">@include('icon', ['icon' => 'calendar', 'size' => 17]) Lihat Kegiatan</a>
      </div>
    </div>
    <span class="hero-note">01 / KEHIDUPAN KAMPUS</span>
  </section>

  <section class="stats" aria-label="Ringkasan kampus">
    @foreach ([['people', $organizationCount, 'Organisasi & UKM'], ['calendar', $activityCount, 'Kegiatan Kampus'], ['grid', $categoryCount, 'Kategori Organisasi']] as [$icon, $amount, $label])
      <div class="stat"><span class="icon-box">@include('icon', ['icon' => $icon])</span><div><strong>{{ $amount }}</strong><span>{{ $label }}</span></div></div>
    @endforeach
  </section>
  <section class="section">
    <div class="section-head"><div><p class="eyebrow">JELAJAHI KOMUNITAS</p><h2>Kategori Organisasi</h2><p>Temukan komunitas yang sesuai dengan minatmu.</p></div><a class="text-link" href="{{ route('categories') }}">Lihat semua kategori @include('icon', ['icon' => 'arrow', 'size' => 18])</a></div>
    @include('category-grid')
  </section>
  <section class="section">
    <div class="section-head"><div><p class="eyebrow">AGENDA KAMPUS</p><h2>Kegiatan Mendatang</h2><p>Catat tanggalnya dan jangan lewatkan agenda terdekat.</p></div><a class="text-link" href="{{ route('activities') }}">Lihat semua kegiatan @include('icon', ['icon' => 'arrow', 'size' => 18])</a></div>
    @include('activity-grid', ['items' => $activities])
  </section>
@endsection
