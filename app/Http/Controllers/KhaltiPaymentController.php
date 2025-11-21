<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Booking;
use App\Models\Listing;
use Illuminate\Support\Facades\Auth;

class KhaltiPaymentController extends Controller
{
    /**
     * Initiate Khalti Payment
     */
    public function initiate(Request $request)
    {
        $hostelId = $request->hostel_id;
        $amount = $request->payment * 100; // convert to paisa for Khalti API

        $user = Auth::user();

        // Store booking details temporarily in session until payment verifies
        session([
            'booking_data' => $request->only([
                'hostel_id',
                'booking_date',
                'end_date',
                'booking_time',
                'service_type',
                'payment'
            ])
        ]);

        // Prepare payload for Khalti
        $payload = [
            "return_url" => route('khalti.verify'),
            "website_url" => url('/'),
            "amount" => $amount,
            "purchase_order_id" => $hostelId,
            "purchase_order_name" => 'Hostel Booking',
            "customer_info" => [
                "name" => $user->name ?? 'Guest User',
                // "email" => $user->email ?? 'guest@example.com',
            ]
        ];

        // Send request to Khalti API
        $response = Http::withHeaders([
            'Authorization' => 'Key 32b9cf1b9ece4f5684facd96ac2e7020', // Live Public Key
            'Content-Type' => 'application/json',
        ])->post('https://a.khalti.com/api/v2/epayment/initiate/', $payload);

        $responseData = $response->json();

        if (isset($responseData['payment_url'])) {
            return redirect($responseData['payment_url']); // Redirect user to Khalti
        }

        return back()->with('error', 'Failed to initiate Khalti payment.');
    }

    /**
     * Verify Khalti Payment after redirect
     */
    public function verify(Request $request)
    {
        $pidx = $request->query('pidx'); // Khalti sends pidx when redirecting back

        if (!$pidx) {
            return redirect()->route('bookings.failed')->with('error', 'pidx is missing.');
        }

        // Lookup payment on Khalti
        $response = Http::withHeaders([
            'Authorization' => 'Key 32b9cf1b9ece4f5684facd96ac2e7020', // Live Secret key for lookup
            'Content-Type' => 'application/json',
        ])->post('https://a.khalti.com/api/v2/epayment/lookup/', [
                    'pidx' => $pidx
                ]);

        $data = $response->json();

        if (!isset($data['status'])) {
            return redirect()->route('bookings.failed')->with('error', 'Invalid response from Khalti.');
        }

        // Check payment status
        if ($data['status'] === 'Completed') {

            // Get booking details saved in session during initiate()
            $bookingData = session('booking_data');

            if (!$bookingData) {
                return redirect()->route('bookings.failed')->with('error', 'No booking data found in session.');
            }

            // Find hostel for validation
            $hostel = Listing::find($bookingData['hostel_id']);

            // Store booking in database
            Booking::create([
                'hostel_id' => $bookingData['hostel_id'],
                'booking_date' => $bookingData['booking_date'],
                'booking_time' => $bookingData['booking_time'],
                'end_date' => $bookingData['service_type'] === 'Stay' ? $bookingData['end_date'] : null,
                'user_id' => Auth::id(),
                'payment' => $bookingData['payment'],
                'service_type' => $bookingData['service_type'],
                'status' => 'Verified',
            ]);

            // Clear session data
            session()->forget('booking_data');

            return redirect()->route('mybookings')
                ->with('success', 'Payment successful and booking confirmed!');
        }

        // Payment Failed or Cancelled
        return redirect()->route('bookings.failed')->with('error', 'Payment failed or cancelled.');
    }
}
