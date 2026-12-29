{{-- Navigasi area admin dan tombol logout. --}}
<div class="admin-nav">
  <nav aria-label="Navigasi admin">
    <a class="button outline" href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Ringkasan</a>
    @foreach(\App\Http\Controllers\AdminController::RESOURCES as $key => [$model, $label])
      <a class="button outline" href="{{ route('admin.index', $key) }}" @if(request()->route('jenis') === $key) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
  </nav>
  <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="button outline" type="submit">Keluar</button></form>
</div>
