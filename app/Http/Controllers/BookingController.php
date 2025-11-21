<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Listing;
use Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Show booking form
    public function create(Request $request)
    {
        $hostelId = $request->query('hostel_id');
        $hostel = Listing::findOrFail($hostelId);

        // Count active stays overlapping today or in future
        $activeStays = Booking::where('hostel_id', $hostelId)
            ->where('service_type', 'Stay')
            ->whereDate('end_date', '>=', now())
            ->count();

        $remainingCapacity = $hostel->capacity - $activeStays;

        if ($remainingCapacity < 0) {
            $remainingCapacity = 0;
        }

        return view('bookings.create', compact('hostel', 'remainingCapacity'));
    }

    // Store booking
    public function store(Request $request)
    {
        $request->validate([
            'hostel_id' => 'required|exists:dog_hostels,id',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'payment' => 'required|numeric',
            'service_type' => 'required|string|in:Stay,Grooming,Health Checkup',
            'end_date' => 'required_if:service_type,Stay|date|after_or_equal:booking_date',
        ]);

        $hostel = Listing::findOrFail($request->hostel_id);

        // Check capacity if it's a stay booking
        if ($request->service_type === 'Stay') {
            $startDate = Carbon::parse($request->booking_date);
            $endDate = Carbon::parse($request->end_date);

            // Count current stays overlapping with requested range
            $overlapCount = Booking::where('hostel_id', $request->hostel_id)
                ->where('service_type', 'Stay')
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('booking_date', [$startDate, $endDate])
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        ->orWhere(function ($q) use ($startDate, $endDate) {
                            $q->where('booking_date', '<=', $startDate)
                                ->where('end_date', '>=', $endDate);
                        });
                })
                ->count();

            if ($overlapCount >= $hostel->total_capacity) {
                return back()->withErrors(['message' => 'No space available for selected dates.']);
            }
        }

        // Create the booking
        Booking::create([
            'hostel_id' => $request->hostel_id,
            'user_id' => auth()->id(),
            'booking_date' => $request->booking_date,
            'end_date' => $request->service_type === 'Stay' ? $request->end_date : null,
            'booking_time' => $request->booking_time,
            'payment' => $request->payment,
            'status' => 'Pending',
            'service_type' => $request->service_type,
        ]);

        return redirect()->route('bookings.mybookings', $request->hostel_id)
            ->with('success', 'Booking successful!');
    }

    // Show logged-in user's bookings
    public function myBookings()
    {
        $ownerId = Auth::id();

        $bookings = Booking::with('hostel')
            ->where('user_id', $ownerId)
            ->orderBy('booking_date', 'desc')
            ->get();

        return view('bookings.mybookings', compact('bookings'));
    }

    // Cancel a booking
    public function cancel(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('mybookings')
            ->with('cancel_success', 'Booking canceled successfully.');
    }

    public function showBookingDetails()
    {
        $user = Auth::user();
        $bookings = collect();
        $bookingsPerDay = [];
        $last7Days = [];

        if ($user->role === 'hostel_owner') {
            $bookings = Booking::whereHas('hostel', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
                ->with(['hostel', 'user'])
                ->get();

            // Prepare last 7 days labels and initialize counts to zero
            $today = Carbon::today();
            for ($i = 6; $i >= 0; $i--) {
                $date = $today->copy()->subDays($i)->format('Y-m-d');
                $last7Days[] = $date;
                $bookingsPerDay[$date] = 0;
            }

            // Count bookings per day
            foreach ($bookings as $booking) {
                $bookingDate = Carbon::parse($booking->booking_date)->format('Y-m-d');
                if (isset($bookingsPerDay[$bookingDate])) {
                    $bookingsPerDay[$bookingDate]++;
                }
            }
        }

        return view('bookings.bookingdetails', [
            'bookings' => $bookings,
            'last7Days' => $last7Days,
            'bookingsPerDay' => array_values($bookingsPerDay),
        ]);
    }
}
