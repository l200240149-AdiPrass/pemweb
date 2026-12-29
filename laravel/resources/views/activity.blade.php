{{-- Halaman detail kegiatan, informasi jadwal/lokasi, dan tampilan pamflet. --}}
@extends('layout')
@section('title', $activity->name)
@section('content')
  <section class="page">
    <a class="text-link" href="{{ route('activities') }}">← Kembali ke kegiatan</a>
    <p class="eyebrow detail-tag">{{ $activity->organization->category->name }}</p>
    <h1>{{ $activity->name }}</h1>
    <p class="intro">Oleh <a class="underlined" href="{{ route('organization', $activity->organization) }}">{{ $activity->organization->name }}</a></p>
    <div class="detail-grid">
      <div class="panel detail">
        <span class="badge">{{ \App\Models\Activity::STATUSES[$activity->status] }}</span>
        <h2>Informasi kegiatan</h2>
        <dl class="facts">
          <div><dt>@include('icon', ['icon' => 'calendar']) Tanggal</dt><dd>{{ $activity->starts_on->translatedFormat('l, d F Y') }}</dd></div>
          <div><dt>@include('icon', ['icon' => 'clock']) Waktu</dt><dd>{{ substr($activity->starts_at, 0, 5) }} ({{ config('app.timezone') }})</dd></div>
          <div><dt>@include('icon', ['icon' => 'pin']) Lokasi</dt><dd>{{ $activity->location }}</dd></div>
        </dl>
        <h2>Deskripsi</h2><p class="prose-text">{{ $activity->description }}</p>
      </div>
      <div class="panel detail">
        <h2>Pamflet kegiatan</h2>
        @if($activity->poster)
          <div class="poster-box">
            <p class="muted">Gambar tidak dapat dimuat.</p>
            <img src="{{ asset('storage/'.$activity->poster) }}" alt="Pamflet {{ $activity->name }}" data-fallback>
          </div>
          <a class="button outline" href="{{ asset('storage/'.$activity->poster) }}" data-dialog="poster-dialog">Perbesar pamflet @include('icon', ['icon' => 'external', 'size' => 17])</a>
          <dialog id="poster-dialog" aria-labelledby="poster-title"><h2 id="poster-title">Pamflet {{ $activity->name }}</h2><form method="dialog"><button class="button outline" autofocus>Tutup @include('icon', ['icon' => 'close', 'size' => 17])</button></form><div class="poster-box"><p class="muted">Gambar tidak dapat dimuat.</p><img src="{{ asset('storage/'.$activity->poster) }}" alt="Pamflet {{ $activity->name }}" data-fallback></div></dialog>
        @else
          <p class="empty">Pamflet belum tersedia.</p>
        @endif
      </div>
    </div>
  </section>
@endsection
