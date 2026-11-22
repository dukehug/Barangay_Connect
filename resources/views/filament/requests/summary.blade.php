@php
    $document = $getRecord()->fresh()->load([
        'reservations.resourceItem',
        'events' => fn (\Illuminate\Database\Eloquent\Relations\HasMany $query): \Illuminate\Database\Eloquent\Relations\HasMany => $query->reorder()->orderByDesc('created_at')->orderByDesc('id')->with('staff'),
    ]);
@endphp
<div class="office-record-summary">
    <section>
        <h3><strong>Office record</strong></h3>
        <p>{{ $document->reference }} · {{ $document->status->getLabel() }} @if($document->application_kind) · {{ ucfirst($document->application_kind) }} application @endif</p>
        @if($document->workflowCategory() === 'clearance')<p>Review → office payment and OR → print → pickup → release.</p>@endif
        @if($document->workflowCategory() === 'certification')<p>Manually verify RBI registration (8 months) → print → officer signature → pickup → release.</p>@endif
        @if($document->rbi_verified_at)<p>RBI eligibility verified: {{ $document->rbi_verified_at->setTimezone('Asia/Manila')->format('M d Y H:i') }}</p>@endif
        @if($document->official_receipt)<p>OR: {{ $document->official_receipt }} · ₱{{ $document->amount_paid }}</p>@endif
        @if($document->confirmation_expires_at)<p>Confirmation deadline: {{ $document->confirmation_expires_at->setTimezone('Asia/Manila')->format('M d Y H:i') }} Philippine time.</p>@endif
    </section>
    @if($document->reservations->isNotEmpty())
        <section><h3><strong>Availability and borrowing</strong></h3><p>Availability excludes this application. Pending applications are warnings only. Check the same listed road segment; neighboring or overlapping segments need manual review.</p>
        @foreach($document->reservations as $line)
            @php($availability = app(\App\ResourceAvailability::class)->check($line->resourceItem, $line->starts_at, $line->ends_at, $document->id))
            <div style="padding: 1rem; margin-top: .75rem; border: 1px solid #94a3b8; border-radius: .5rem;">
                <strong>{{ $line->resourceItem->name }}</strong>
                <p>{{ $line->starts_at->setTimezone('Asia/Manila')->format('M d Y H:i') }} – {{ $line->ends_at->setTimezone('Asia/Manila')->format('M d Y H:i') }}</p>
                <p>Requested: {{ $line->requested_quantity }} · Allocated: {{ $line->approved_quantity }} · Total: {{ $availability['capacity'] }} · Reserved by others (peak): {{ $availability['reserved'] }} · Available: {{ $availability['available'] }}</p>
                @if($line->resourceItem->kind === 'equipment')<p>Collected: {{ $line->issued_quantity }} · Returned: {{ $line->returned_quantity }} · Outstanding: {{ $line->outstanding() }} @if($line->isOverdue())<strong> — OVERDUE</strong>@endif</p>@endif
                @foreach($availability['conflicts'] as $conflict)<p>Reservation / overdue: {{ $conflict }}</p>@endforeach
                @foreach($availability['pending'] as $pending)<p>Pending competition: {{ $pending }}</p>@endforeach
            </div>
        @endforeach
        </section>
    @endif
    @include('filament.history-timeline', ['events' => $document->events])
</div>
