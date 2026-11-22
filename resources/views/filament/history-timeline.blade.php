@assets
    @vite('resources/css/office-history.css')
@endassets

<section class="office-history" aria-label="History">
    <header class="office-history-header">
        <h3>History</h3>
        <span>{{ $events->count() }} {{ $events->count() === 1 ? 'update' : 'updates' }}</span>
    </header>
    @if($events->isNotEmpty())
        <ol class="office-timeline" aria-label="History, latest updates first">
            @foreach($events as $event)
                <li @class(['office-timeline-event', 'is-latest' => $loop->first])>
                    <div class="office-timeline-heading">
                        <h4>{{ ucfirst($event->action) }}</h4>
                        <time datetime="{{ $event->created_at->toIso8601String() }}">{{ $event->created_at->setTimezone('Asia/Manila')->format('M d, Y · H:i') }}</time>
                    </div>
                    @if($event->staff_id || ($showMissingStaff ?? false))
                        <p class="office-timeline-actor">{{ $event->staff?->getFilamentName() ?? 'Former employee' }}</p>
                    @endif
                    @if($event->note)
                        <p class="office-timeline-note">{{ $event->note }}</p>
                    @endif
                    @foreach(($event->details['allocations'] ?? $event->details['reservations'] ?? []) as $allocation)
                        <p class="office-timeline-allocation">Resource #{{ $allocation['resource_item_id'] }}: requested {{ $allocation['requested_quantity'] }}, allocated {{ $allocation['approved_quantity'] }} · {{ $allocation['starts_at'] }} – {{ $allocation['ends_at'] }}</p>
                    @endforeach
                </li>
            @endforeach
        </ol>
    @else
        <p class="office-history-empty">No history recorded yet.</p>
    @endif
</section>
