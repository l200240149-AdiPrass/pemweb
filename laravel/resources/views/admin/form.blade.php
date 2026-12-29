{{-- Form tambah/edit kategori, organisasi, atau kegiatan; termasuk unggah dan hapus pamflet. --}}
@extends('layout')
@php($title = ($item ? 'Edit ' : 'Tambah ').\App\Http\Controllers\AdminController::RESOURCES[$jenis][1])
@section('title', $title)
@section('content')
  <section class="page">
    @include('admin.nav')
    <h1>{{ $title }}</h1>
    <div class="panel detail form-panel">
      @include('errors')
      <form action="{{ $item ? route('admin.update', [$jenis, $item->id]) : route('admin.store', $jenis) }}" method="post" enctype="multipart/form-data" class="stack">
        @csrf
        @if($item) @method('PUT') @endif
        <label>Nama<input name="name" value="{{ old('name', $item?->name) }}" required maxlength="120"></label>
        @if($jenis !== 'kategori')
          @php($field = $jenis === 'organisasi' ? 'category_id' : 'organization_id')
          <label>{{ $jenis === 'organisasi' ? 'Kategori' : 'Organisasi / UKM' }}
            <select name="{{ $field }}" required><option value="">Pilih salah satu</option>@foreach($options as $option)<option value="{{ $option->id }}" @selected((string) old($field, $item?->{$field}) === (string) $option->id)>{{ $option->name }}</option>@endforeach</select>
          </label>
          @if($options->isEmpty())<p class="notice warning">Tambahkan {{ $jenis === 'organisasi' ? 'kategori' : 'organisasi' }} terlebih dahulu.</p>@endif
        @endif
        <label>Deskripsi @if($jenis === 'kategori')(opsional)@endif<textarea name="description" rows="5" maxlength="10000" @required($jenis !== 'kategori')>{{ old('description', $item?->description) }}</textarea></label>
        @if($jenis === 'kegiatan')
          <div class="form-pair">
            <label>Tanggal<input type="date" name="starts_on" value="{{ old('starts_on', $item?->starts_on?->format('Y-m-d')) }}" required></label>
            <label>Waktu<input type="time" name="starts_at" value="{{ old('starts_at', substr($item?->starts_at ?? '', 0, 5)) }}" required></label>
          </div>
          <label>Lokasi<input name="location" value="{{ old('location', $item?->location) }}" maxlength="180" required></label>
          <label>Status<select name="status" required>@foreach(\App\Models\Activity::STATUSES as $key => $label)<option value="{{ $key }}" @selected(old('status', $item?->status) === $key)>{{ $label }}</option>@endforeach</select></label>
          <label>Pamflet (JPG, PNG, WebP, maksimal 5 MB)<input type="file" name="poster" accept="image/jpeg,image/png,image/webp"></label>
          @if($item?->poster)
            <a class="text-link" href="{{ asset('storage/'.$item->poster) }}">Lihat pamflet saat ini</a>
            <label class="checkbox"><input type="checkbox" name="remove_poster" value="1" @checked(old('remove_poster'))> Hapus pamflet saat ini jika tidak ada gambar pengganti</label>
          @endif
        @endif
        <div class="actions"><button class="button primary" type="submit">Simpan</button><a class="button outline" href="{{ route('admin.index', $jenis) }}">Batal</a></div>
      </form>
    </div>
  </section>
@endsection
