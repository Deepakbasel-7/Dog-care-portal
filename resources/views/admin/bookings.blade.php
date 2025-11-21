<h2>Booking Details</h2>

@if(session('success'))
    <p class="success-message">{{ session('success') }}</p>
@endif

<table class="styled-table">
    <thead>
        <tr>
            <th>Booking ID</th>
            <th>Hostel Name</th>
            <th>Booked By</th>
            <th>Booking Date</th>
            <th>Booking Time</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($bookings as $booking)
            <tr>
                <td>{{ $booking->id }}</td>
                <td>{{ $booking->hostel->hostel_name ?? 'N/A' }}</td>
                <td>{{ $booking->user->name ?? 'N/A' }}</td>
                <td>{{ $booking->booking_date->format('Y-m-d') }}</td>
               <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d') }}</td>
                <td>{{ ucfirst($booking->status ?? 'pending') }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty-row">No bookings found.</td></tr>
        @endforelse
    </tbody>
</table>
