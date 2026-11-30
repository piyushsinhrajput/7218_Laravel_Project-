@extends('layouts.app')
@section('title', 'Organizer Portal – VYNTRA')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold text-white mb-1">Organizer Portal</h1>
        <p class="text-secondary mb-0">
            {{ $organizer->organizerProfile->organization_name ?? $organizer->name }}
            <span class="status-pill status-{{ $organizer->organizerProfile->status ?? 'pending' }} ms-2">
                {{ ucfirst($organizer->organizerProfile->status ?? 'pending') }}
            </span>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('organizer.events.create') }}" class="btn-vyntra-pink btn-sm px-3 py-2">+ Create Event</a>
        <a href="{{ route('organizer.events.index') }}" class="btn-vyntra-purple btn-sm px-3 py-2">Manage Events</a>
        <a href="{{ route('organizer.bookings.index') }}" class="btn-vyntra-outline btn-sm">Sales &amp; Attendees</a>
        <a href="{{ route('organizer.profile') }}" class="btn-vyntra-outline btn-sm">Organizer Profile</a>
    </div>
</div>

<div class="row g-3 g-md-4 mb-4">
    <div class="col-md-3">
        <div class="glass-card glow-purple p-4">
            <div class="small text-secondary">Total Events</div>
            <div class="h2 fw-bold text-white mb-0">{{ $totalEvents }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card glow-blue p-4">
            <div class="small text-secondary">Approved Events</div>
            <div class="h2 fw-bold text-info mb-0">{{ $approvedEvents }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card glow-pink p-4">
            <div class="small text-secondary">Tickets Sold</div>
            <div class="h2 fw-bold text-white mb-0">{{ number_format($ticketsSold) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="glass-card glow-gold p-4">
            <div class="small text-secondary">Total Earnings</div>
            <div class="h2 fw-bold text-warning mb-0">{{ config('vyntra.currency_symbol') }}{{ number_format($totalEarnings, 0) }}</div>
        </div>
    </div>
</div>

<div class="glass-card glow-purple p-4">
    <h2 class="h5 fw-bold text-white mb-3">Recent Ticket Sales</h2>
    <div class="table-responsive">
        <table class="vyntra-table">
            <thead><tr><th>Booking Ref</th><th>Event</th><th>Attendee</th><th>Qty</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($recentBookings as $b)
                    <tr>
                        <td class="text-info">{{ $b->booking_reference }}</td>
                        <td>{{ $b->event->title }}</td>
                        <td>{{ $b->user->name }}</td>
                        <td>{{ $b->ticket_quantity }}</td>
                        <td>{{ config('vyntra.currency_symbol') }}{{ number_format($b->total_amount, 2) }}</td>
                        <td><span class="status-pill status-{{ $b->booking_status }}">{{ ucfirst($b->booking_status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-4">No bookings yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
