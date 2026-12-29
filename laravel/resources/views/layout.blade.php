{{-- Layout utama seluruh halaman. Menyediakan kerangka HTML, navigasi, area konten, aset CSS/JavaScript, dan notifikasi. --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Beranda') · RuangKampus</title>
  <link rel="stylesheet" href="{{ asset('kampus.css') }}">
  <script src="{{ asset('kampus.js') }}" defer></script>
</head>
<body>
  <a class="skip" href="#main">Lewati ke konten</a>
  <header class="site-header">
    <div class="wrap header-inner">
      <a class="brand" href="{{ route('home') }}"><span class="brand-icon">@include('icon', ['icon' => 'logo', 'size' => 24])</span> RuangKampus<span>.</span></a>
      <nav aria-label="Navigasi utama">
        @foreach (['home' => 'Beranda', 'organizations' => 'Organisasi', 'categories' => 'Kategori', 'activities' => 'Kegiatan'] as $link => $label)
          @php($active = request()->routeIs($link) || ($link === 'organizations' && request()->routeIs('organization')) || ($link === 'activities' && request()->routeIs('activity')))
          <a href="{{ route($link) }}" @if($active) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
      </nav>
      <a class="button outline admin-link" href="{{ route('login') }}">@include('icon', ['icon' => 'lock', 'size' => 17]) {{ auth()->user()?->is_admin ? 'Dashboard' : 'Masuk Admin' }}</a>
    </div>
  </header>
  <main id="main" class="wrap">
    @if(session('success')) <p class="notice" role="status">{{ session('success') }}</p> @endif
    @if(session('warning')) <p class="notice warning" role="alert">{{ session('warning') }}</p> @endif
    @yield('content')
  </main>
  <footer><div class="wrap footer-inner"><a class="brand" href="{{ route('home') }}"><span class="brand-icon">@include('icon', ['icon' => 'logo'])</span> RuangKampus<span>.</span></a><p>Sistem Informasi Kegiatan Organisasi Kampus</p><p>© {{ now()->year }} RuangKampus</p></div></footer>
</body>
</html>
