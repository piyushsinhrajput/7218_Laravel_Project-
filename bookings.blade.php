@extends('layouts.app')
@section('title', 'Event Bookings & Attendees – VYNTRA')

@section('content')
<h1 class="h2 fw-bold text-white mb-4">Event Bookings &amp; Attendees</h1>
<div class="glass-card glow-purple p-4">
    <div class="table-responsive">
        <table class="vyntra-table">
            <thead>
                <tr><th>Ref</th><th>Event</th><th>Attendee</th><th>Qty</th><th>Amount</th><th>Status</th><th>Ticket Ref</th></tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td class="text-info">{{ $booking->booking_reference }}</td>
                        <td>{{ $booking->event->title }}</td>
                        <td>{{ $booking->user->name }}<br><span class="small text-secondary">{{ $booking->user->email }}</span></td>
                        <td>{{ $booking->ticket_quantity }}</td>
                        <td>{{ config('vyntra.currency_symbol') }}{{ number_format($booking->total_amount, 2) }}</td>
                        <td><span class="status-pill status-{{ $booking->booking_status }}">{{ ucfirst($booking->booking_status) }}</span></td>
                        <td>{{ $booking->tickets->first()?->ticket_reference ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-5">No attendees booked yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $bookings->links() }}</div>
</div>
@endsection
