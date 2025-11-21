@extends('layouts.app')

@section('content')
<div style="max-width: 900px; margin: 2rem auto; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #2D3748;">

    <h1 style="font-size: 1.75rem; font-weight: 700; margin-bottom: 2rem; text-align: center;">
    Booking Overview
    </h1>

    {{-- Summary Cards --}}
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 2rem;">
    <div style="flex: 1 1 180px; background: #000000; color: white; border-radius: 8px; padding: 1rem; box-shadow: 0 3px 6px rgba(79, 70, 229, 0.2); text-align: center;">
        <div style="font-size: 1rem; font-weight: 600; margin-bottom: 0.4rem; opacity: 0.9;">
            Total Bookings
        </div>
        <div style="font-size: 2rem; font-weight: 900; letter-spacing: 0.05em;">
            {{ $bookings->count() }}
        </div>
    </div>
</div>

        <div style="flex: 1 1 450px; background: #F9FAFB; border-radius: 8px; padding: 1.5rem; box-shadow: 0 4px 8px rgb(0 0 0 / 0.05);  background: burlywood;">
            <div style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: black;">
                Bookings This Week
            </div>
           <div style="width: 100%; max-width: 900px; height: 450px; padding: 0 0.5rem; box-sizing: border-box;">
    <canvas id="bookingChart" style="width: 100%; height: 100%;"></canvas>
</div>

        </div>
    </div>

    {{-- Booking Table --}}
    @if($bookings->isEmpty())
        <p style="text-align: center; font-size: 1rem; color: black;">No bookings found.</p>
    @else
        <div style="background: white; border-radius: 8px; padding: 1rem; box-shadow: 0 4px 8px rgb(0 0 0 / 0.05); overflow-x: auto;">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: black; margin-bottom: 1rem; text-align: center;">
                All Booking Details
            </h2>
            <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px; font-size: 0.9rem; min-width: 600px;">
                <thead>
                    <tr style="background: #008000; color: white; font-weight: 600; text-align: left;">
                        <th style="padding: 0.75rem 1rem; border-top-left-radius: 8px;">Booking ID</th>
                        <th style="padding: 0.75rem 1rem;">Hostel Name</th>
                        <th style="padding: 0.75rem 1rem;">Booked By</th>
                        <th style="padding: 0.75rem 1rem;">Booking Date</th>
                        <th style="padding: 0.75rem 1rem; border-top-right-radius: 8px;">Booking Time</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr style="background: white; box-shadow: 0 2px 4px rgb(0 0 0 / 0.05); transition: transform 0.15s ease, box-shadow 0.15s ease; cursor: default;">
                            <td style="padding: 0.75rem 1rem; font-weight: 600; color: black;">{{ $booking->id }}</td>
                            <td style="padding: 0.75rem 1rem; font-weight: 500; color: black;">{{ $booking->hostel->hostel_name ?? 'N/A' }}</td>
                            <td style="padding: 0.75rem 1rem; color: black;">{{ $booking->user->name ?? 'N/A' }}</td>
                            <td style="padding: 0.75rem 1rem; color: black;">{{ \Carbon\Carbon::parse($booking->booking_date)->format('Y-m-d') }}</td>
                            <td style="padding: 0.75rem 1rem; color: black;">{{ \Carbon\Carbon::parse($booking->booking_time)->format('H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

{{-- Chart Initialization --}}
<script>
    const ctx = document.getElementById('bookingChart').getContext('2d');
    const bookingChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($last7Days) !!},
            datasets: [{
                label: 'Bookings',
                data: {!! json_encode($bookingsPerDay) !!},
                backgroundColor: 'rgba(79, 70, 229, 0.85)',  
                borderColor: 'black',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: true,
                    precision: 0,
                    grid: {
                        color: 'black'
                    },
                    ticks: {
                        color: 'black',
                        font: {
                            size: 14,
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: 'black',
                        font: {
                            size: 12,
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        font: {
                            size: 14
                        },
                        color: '#4A5568'
                    }
                },
                tooltip: {
                    backgroundColor: '#4F46E5',
                    titleColor: '#fff',
                    bodyColor: '#fff'
                }
            }
        }
    });
</script>
@endsection
