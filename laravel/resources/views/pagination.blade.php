{{-- Komponen navigasi halaman untuk daftar data yang dipaginasi. --}}
@if ($items->hasPages())
  <nav class="pagination" aria-label="Navigasi halaman">
    @if($items->previousPageUrl())<a class="button outline" href="{{ $items->previousPageUrl() }}">Sebelumnya</a>@endif
    <span>Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>
    @if($items->nextPageUrl())<a class="button outline" href="{{ $items->nextPageUrl() }}">Berikutnya</a>@endif
  </nav>
@endif
