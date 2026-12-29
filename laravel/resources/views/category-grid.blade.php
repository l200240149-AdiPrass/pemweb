{{-- Komponen kartu kategori yang dapat digunakan ulang. --}}
<div class="category-grid">
  @forelse ($categories as $categoryItem)
    @php($look = ['Organisasi Mahasiswa' => ['people','green'], 'Seni & Budaya' => ['palette','peach'], 'Olahraga' => ['sport','yellow'], 'Akademik & Riset' => ['book','blue'], 'Sosial & Lingkungan' => ['leaf','sage'], 'Minat & Bakat' => ['spark','violet']][$categoryItem->name] ?? ['grid','green'])
    <a href="{{ route('organizations', ['kategori' => $categoryItem->id]) }}" class="category-card">
      <span class="icon-box {{ $look[1] }}">@include('icon', ['icon' => $look[0]])</span>
      <span class="card-arrow">@include('icon', ['icon' => 'external', 'size' => 17])</span>
      <strong>{{ $categoryItem->name }}</strong><span class="muted">{{ $categoryItem->organizations_count }} organisasi</span>
      @if(request()->routeIs('categories') && $categoryItem->description)<span class="muted">{{ $categoryItem->description }}</span>@endif
    </a>
  @empty
    <p class="empty">Belum ada kategori organisasi.</p>
  @endforelse
</div>
