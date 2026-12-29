{{-- Komponen kartu kegiatan yang dapat digunakan ulang. --}}
<div class="activity-grid">
  @forelse($items as $event)
    <article class="activity-card">
      <a class="event-art event-{{ $loop->index % 3 }}" href="{{ route('activity', $event) }}" aria-label="Detail {{ $event->name }}">
        @include('icon', ['icon' => ['book','people','palette'][$loop->index % 3], 'size' => 58])
        @if($event->poster)<img src="{{ asset('storage/'.$event->poster) }}" alt="" loading="lazy" data-fallback>@endif
        <span class="event-date"><strong>{{ $event->starts_on->format('d') }}</strong>{{ $event->starts_on->translatedFormat('M') }}</span>
      </a>
      <div class="card-body">
        <span class="badge">{{ \App\Models\Activity::STATUSES[$event->status] }}</span>
        <h3><a href="{{ route('activity', $event) }}">{{ $event->name }}</a></h3>
        <p>{{ $event->organization->name }}</p>
        <p class="inline">@include('icon', ['icon' => 'pin', 'size' => 17]) {{ $event->location }}</p>
      </div>
    </article>
  @empty
    <p class="empty">Belum ada kegiatan yang cocok.</p>
  @endforelse
</div>
