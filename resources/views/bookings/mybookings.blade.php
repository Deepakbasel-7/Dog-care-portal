@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">My Bookings</h2>

    @if($bookings->isEmpty())
        <div class="alert alert-info">You have no bookings yet.</div>
    @else
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
        <th>Dog Hostel</th>
        <th>Contact</th>
        <th>Location</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
                </tr>
            </thead>
            <tbody>
    @foreach($bookings as $booking)
        <tr>
            <td>
                @if($booking->hostel && $booking->hostel->image)
                    <img src="{{ asset('storage/' . $booking->hostel->image) }}" alt="Hostel Image" width="80" height="60" style="object-fit: cover;">
                @else
                    <span>No image</span>
                @endif
            </td>
            <td>{{ $booking->hostel ? $booking->hostel->hostel_name : 'N/A' }}</td>
            <td>{{ $booking->hostel ? $booking->hostel->contact : 'N/A' }}</td>
            <td>{{ $booking->hostel ? $booking->hostel->location : 'N/A' }}</td>
            <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d') }}</td>
            <td>{{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}</td>
            <td>
                @if($booking->status === 'Verified')
                    <span class="badge bg-success">Verified</span>
                @elseif($booking->status === 'Pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @elseif($booking->status === 'Canceled')
                    <span class="badge bg-danger">Canceled</span>
                @else
                    <span class="badge bg-secondary">Unknown</span>
                @endif
            </td>
        </tr>
    @endforeach
</tbody>

        </table>
    @endif
</div>

{{-- SweetAlert2 CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.querySelectorAll('.cancel-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to cancel this booking!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel it!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form after confirmation
                    form.submit();
                }
            });
        });
    });

    @if(session('cancel_success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "{{ session('cancel_success') }}",
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true
        });
    @endif
</script>

<style>
    /* Simple styling */
    .btn-danger {
        background-color: #e63946;
        border-color: #e63946;
    }
    .btn-danger:hover {
        background-color: #c5303f;
        border-color: #c5303f;
    }
    .badge.bg-warning {
        background-color: #f4a261 !important;
    }
    td img {
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
</style>
@endsection
