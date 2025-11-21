<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Listing;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function dogOwnerDashboard()
    {
        $hostels = Listing::where('status', 'approved')->get();

        foreach ($hostels as $hostel) {
            $activeStays = Booking::where('hostel_id', $hostel->id)
                ->where('service_type', 'Stay')
                ->whereDate('end_date', '>=', now())
                ->count();

            $hostel->remainingCapacity = max($hostel->capacity - $activeStays, 0);
        }

        return view('dashboard.dogowner', compact('hostels'));
    }

    public function hostelOwnerDashboard()
    {
        $hostels = Listing::where('status', '!=', 'rejected')->get();
        return view('dashboard.hostelowner', compact('hostels'));
    }
}
