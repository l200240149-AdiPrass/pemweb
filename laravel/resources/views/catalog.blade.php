{{-- Halaman daftar organisasi atau kegiatan, termasuk form pencarian/filter dan navigasi pagination. --}}
@extends('layout')
@php($isActivity = $kind === 'activities')
@section('title', $isActivity ? 'Kegiatan' : 'Organisasi & UKM')
@section('content')
  <section class="page">
    <p class="eyebrow">{{ $isActivity ? 'AGENDA KAMPUS' : 'JELAJAHI KOMUNITAS' }}</p>
    <h1>{{ $isActivity ? 'Kegiatan Kampus' : 'Organisasi & UKM' }}</h1>
    <p class="intro">{{ $isActivity ? 'Temukan agenda dari berbagai organisasi kampus.' : 'Kenali komunitas yang mewarnai kehidupan kampus.' }}</p>
    <form class="filters" method="get" action="{{ route($kind) }}">
      <label>Pencarian<input type="search" name="q" value="{{ $q }}" maxlength="120" placeholder="{{ $isActivity ? 'Cari kegiatan…' : 'Cari organisasi…' }}"></label>
      <label>Kategori<select name="kategori"><option value="">Semua kategori</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected($category === $c->id)>{{ $c->name }}</option>@endforeach</select></label>
      @if($isActivity)<label>Status<select name="status"><option value="">Semua status</option>@foreach(\App\Models\Activity::STATUSES as $value => $label)<option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>@endforeach</select></label>@endif
      <button class="button primary" type="submit">Terapkan filter</button>
      @if($q !== '' || $category || $status)<a class="button outline" href="{{ route($kind) }}">Reset</a>@endif
    </form>
    <p class="result-count">{{ $items->total() }} {{ $isActivity ? 'kegiatan' : 'organisasi' }} ditemukan</p>
    @if($isActivity)
      @include('activity-grid')
    @else
      <div class="activity-grid">
        @forelse($items as $org)
          <article class="panel">
            <span class="icon-box">@include('icon', ['icon' => 'people'])</span>
            <p class="badge">{{ $org->category->name }}</p>
            <h2 class="small-title">{{ $org->name }}</h2>
            <p>{{ \Illuminate\Support\Str::limit($org->description, 140) }}</p>
            <a class="text-link" href="{{ route('organization', $org) }}">Lihat profil @include('icon', ['icon' => 'arrow', 'size' => 18])</a>
          </article>
        @empty
          <p class="empty">Tidak ada organisasi yang cocok.</p>
        @endforelse
      </div>
    @endif
    @include('pagination')
  </section>
@endsection
