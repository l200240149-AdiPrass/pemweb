{{-- Komponen untuk menampilkan pesan validasi dan notifikasi kesalahan. --}}
@if($errors->any())
  <div class="notice warning" role="alert">
    <strong>Periksa kembali isian berikut:</strong>
    <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
  </div>
@endif
