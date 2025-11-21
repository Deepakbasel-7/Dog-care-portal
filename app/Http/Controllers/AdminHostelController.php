<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;


class AdminHostelController extends Controller
{
    // Show all pending hostels
    public function pendingHostels()
    {
        $hostels = Listing::where('status', 'pending')->with('owner')->get();
        return view('admin.pending_hostels', compact('hostels'));
    }

    // Approve a hostel
    public function approveHostel($id): RedirectResponse
    {
        $hostel = Listing::findOrFail($id);
        $hostel->status = 'approved';
        $hostel->save();

        return redirect()->back()->with('success', 'Dog Hostel Approved.');

    }

    // Reject a hostel
    public function rejectHostel($id): RedirectResponse
    {
        $hostel = Listing::findOrFail($id);
        $hostel->delete();

        return redirect()->back()->with('success', 'Dog Hostel Rejected.');

    }

    public function fetchDogOwners()
    {
        $owners = User::where('role', 'dog_owner')->get();
        return view('admin.dog_owners', compact('owners'));
    }
    public function destroy($id)
    {
        $owner = User::findOrFail($id);
        $owner->delete();

        return redirect()->back()->with('success', 'Dog owner deleted successfully.');
    }

    public function fetchHostelOwners()
    {
        $owners = User::where('role', 'hostel_owner')->get();
        return view('admin.hostel_owners', compact('owners'));
    }

    public function deleteHostelOwner($id)
    {
        $owner = User::findOrFail($id);
        $owner->delete();

        return redirect()->back()->with('success', 'Hostel owner deleted successfully.');
    }

    public function fetchBookingDetails()
    {
        $bookings = Booking::with('user', 'hostel')
            ->orderBy('booking_date', 'desc')
            ->get();

        return view('admin.bookings', compact('bookings'));
    }

    public function fetchDogHostels()
    {
        $hostels = Listing::with('owner')->get();  // eager load owner for efficiency
        return view('admin.dog_hostel_details', compact('hostels'));
    }

    public function deleteDogHostel($id, Request $request): RedirectResponse
    {
        $hostel = Listing::findOrFail($id);
        $hostel->delete();

        return redirect()->back()->with('success', 'Dog Hostel deleted successfully.');
    }
}
