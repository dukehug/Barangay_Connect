@php
    $complaint = $getRecord()->fresh()->load('staff');
    $history = \App\Models\AuditLog::query()
        ->where('table_affected', $complaint->getTable())
        ->where('record_id', $complaint->id)
        ->with('staff')
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->get();
@endphp
<div class="office-record-summary">
    <section>
        <h3><strong>Office record</strong></h3>
        <p>{{ $complaint->reference }} · {{ $complaint->status->getLabel() }}</p>
        <p>Assigned staff: {{ $complaint->staff?->getFilamentName() ?? 'Unassigned' }}</p>
        <p>Submitted: {{ $complaint->created_at->setTimezone('Asia/Manila')->format('M d Y H:i') }}</p>
        <p>Last updated: {{ $complaint->updated_at->setTimezone('Asia/Manila')->format('M d Y H:i') }}</p>
    </section>
    @include('filament.history-timeline', ['events' => $history, 'showMissingStaff' => true])
</div>
