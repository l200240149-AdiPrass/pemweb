{{-- Halaman konfirmasi sebelum data dihapus secara permanen. --}}
@extends('layout')
@section('title', 'Konfirmasi Penghapusan')
@section('content')
  <section class="page">
    @include('admin.nav')
    <div class="panel form-panel">
      <h1 class="small-title">Hapus data?</h1>
      <p>Anda akan menghapus <strong>{{ $item->name }}</strong>. Tindakan ini tidak dapat dibatalkan.</p>
      <form method="post" class="actions" action="{{ route('admin.destroy', [$jenis, $item->id]) }}">
        @csrf
        @method('DELETE')
        <a class="button outline" href="{{ route('admin.index', $jenis) }}">Batal</a>
        <button class="button danger" type="submit">Ya, hapus data</button>
      </form>
    </div>
  </section>
@endsection
