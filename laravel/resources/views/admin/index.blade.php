{{-- Daftar data admin sesuai jenis resource, dengan tautan edit dan hapus. --}}
@extends('layout')
@php($title = \App\Http\Controllers\AdminController::RESOURCES[$jenis][1])
@section('title', 'Kelola '.$title)
@section('content')
  <section class="page">
    @include('admin.nav')
    <div class="section-head"><div><p class="eyebrow">AREA ADMINISTRATOR</p><h1>Kelola {{ $title }}</h1></div><a class="button primary" href="{{ route('admin.create', $jenis) }}">+ Tambah data</a></div>
    <div class="admin-list">
      @forelse($items as $item)
        <article class="panel admin-row">
          <div><h2 class="small-title">{{ $item->name }}</h2>
            @if($jenis === 'organisasi')<p>{{ $item->category->name }}</p>
            @elseif($jenis === 'kegiatan')<p>{{ $item->organization->name }} · {{ $item->starts_on->translatedFormat('d M Y') }} · {{ \App\Models\Activity::STATUSES[$item->status] }}</p>
            @elseif($item->description)<p>{{ \Illuminate\Support\Str::limit($item->description, 120) }}</p>@endif
          </div>
          <div class="actions"><a class="button outline" href="{{ route('admin.edit', [$jenis, $item->id]) }}">Edit<span class="sr-only"> {{ $item->name }}</span></a><a class="button danger-outline" href="{{ route('admin.confirm', [$jenis, $item->id]) }}">Hapus<span class="sr-only"> {{ $item->name }}</span></a></div>
        </article>
      @empty
        <p class="empty">Belum ada data.</p>
      @endforelse
    </div>
    @include('pagination')
  </section>
@endsection
