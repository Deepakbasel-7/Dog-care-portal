<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DogProfile;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Booking;

class ListingController extends Controller
{
    // Show all dog hostels
    public function welcome()
    {
        $hostels = Listing::where('status', 'approved')->get();
        return view('welcome', ['hostels' => $hostels]);
    }

    // Show single hostel detail
    public function singlelisting($id)
    {
        $hostel = Listing::find($id);

        $activeStays = Booking::where('hostel_id', $hostel->id)
            ->where('service_type', 'Stay')
            ->whereDate('end_date', '>=', now())
            ->count();

        $remainingCapacity = $hostel->capacity - $activeStays;
        if ($remainingCapacity < 0) {
            $remainingCapacity = 0;
        }
        return view('listings.singlelisting', compact('hostel', 'remainingCapacity'));
    }

    // Create hostel form
    public function create()
    {
        return view('listings.create');
    }

    // Store hostel data
    public function store(Request $request)
    {
        $formFields = $request->validate([
            'hostel_name' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
            'contact' => 'required|string',
            'price' => 'required|numeric',
            'location' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'image' => 'required|image',
            'description' => 'required|string',
            'capacity' => 'required|integer|min:1',
        ]);

        if ($request->hasFile('image')) {
            $formFields['image'] = $request->file('image')->store('images', 'public');
        }

        $formFields['user_id'] = Auth::id();

        Listing::create($formFields);

        return redirect()->route('hostelowner.hostels')->with('success', 'Hostel sent for approval!');
    }

    // Show a hostel detail
    public function show($id)
    {
        $hostel = Listing::find($id);

        return view('listings.show', ['hostel' => $hostel]);
    }

    // Manage user's hostels
    public function manage()
    {
        $hostels = Listing::where('user_id', Auth::id())->get();
        return view('listings.manage', compact('hostels'));
    }

    // Edit a hostel
    public function edit($id)
    {
        $hostel = Listing::find($id);
        return view('listings.edit', ['hostel' => $hostel]);
    }

    // Delete a hostel
    public function destroy($id)
    {
        $hostel = Listing::find($id);
        $hostel->delete();
        return redirect('listings/manage')->with('success', 'Dog Hostel deleted successfully');
    }

    // Update hostel
    public function update(Request $request, Listing $listing)
    {
        if ($listing->user_id != Auth::id()) {
            abort(403, "Unauthorized Action");
        }

        $formFields = $request->validate([
            'hostel_name' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
            'contact' => 'required|string|max:10',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'nullable|string|max:1000',
            'capacity' => 'required|integer|min:1',
        ]);

        if ($request->hasFile('image')) {
            $formFields['image'] = $request->file('image')->store('images', 'public');
        }

        $listing->update($formFields);

        return redirect()->route('hostelowner.hostels')->with('success', 'Dog Hostel details updated');
    }

    // Show booking page
    public function booking($id)
    {
        $hostel = Listing::find($id);
        return view('listings.booking', ['hostel' => $hostel]);
    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('search');

        $hostels = Listing::where(function ($query) use ($searchTerm) {
            $query->where('hostel_name', 'LIKE', "%{$searchTerm}%")
                ->orWhere('location', 'LIKE', "%{$searchTerm}%");
        })->get();

        return view('listings.search', compact('hostels', 'searchTerm'));
    }

    public function findNearbyHostels($dogId)
    {
        // Get the dog profile
        $dog = DogProfile::findOrFail($dogId);

        // Get the owner (user) who created this dog profile
        $owner = User::findOrFail($dog->owner_id);

        // Make sure location exists
        if (!$owner->latitude || !$owner->longitude) {
            return redirect()->back()->with('error', 'Location of dog owner not available.');
        }

        $userLat = $owner->latitude;
        $userLng = $owner->longitude;

        $radius = 5; // Radius in kilometers

        // Get hostels within radius using Haversine
        $hostels = Listing::selectRaw("*, (
            6371 * acos(
                cos(radians(?)) *
                cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) *
                sin(radians(latitude))
            )
        ) AS distance", [$userLat, $userLng, $userLat])
            ->where('status', 'approved')
            ->having("distance", "<=", $radius)
            ->orderBy("distance", "asc")
            ->get();

        return view('listings.nearby', compact('hostels', 'userLat', 'userLng'));
    }

    //Accuracy Check
    public function checkDistanceAccuracy($ownerId)
    {
        // Find the owner (dog owner)
        $owner = User::findOrFail($ownerId);

        // Check if the owner has a location set
        if (!$owner->latitude || !$owner->longitude) {
            return redirect()->back()->with('error', 'Location of dog owner not available.');
        }

        $ownerLat = $owner->latitude;
        $ownerLon = $owner->longitude;

        // OpenRouteService API key from .env
        $apiKey = env('OPENROUTESERVICE_API_KEY');

        // Get all dog hostels
        $hostels = Listing::all();
        $results = [];

        foreach ($hostels as $hostel) {
            if (!$hostel->latitude || !$hostel->longitude) {
                continue;
            }

            // Haversine distance calculation
            $haversine = $this->haversineDistance(
                $ownerLat,
                $ownerLon,
                $hostel->latitude,
                $hostel->longitude
            );

            // OpenRouteService API distance calculation
            $openRouteDist = $this->openRouteServiceDistance(
                $ownerLat,
                $ownerLon,
                $hostel->latitude,
                $hostel->longitude,
                $apiKey
            );

            // Calculate accuracy (how close Haversine is to OpenRouteService)
            if ($openRouteDist > 0) {
                $error = abs($haversine - $openRouteDist);
                $accuracy = (1 - ($error / $openRouteDist)) * 100;
            } else {
                $accuracy = null;
            }

            $results[] = [
                'hostel_name' => $hostel->hostel_name,
                'haversine_distance_km' => round($haversine, 2),
                'openroute_distance_km' => round($openRouteDist, 2),
                'accuracy_percent' => $accuracy ? round($accuracy, 2) : 'N/A'
            ];
        }

        // Show results in a Blade view
        return view('listings.distance-accuracy', compact('results'));
    }

    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        $dLat = $lat2 - $lat1;
        $dLon = $lon2 - $lon1;

        $a = sin($dLat / 2) ** 2 +
            cos($lat1) * cos($lat2) *
            sin($dLon / 2) ** 2;

        $c = 2 * asin(sqrt($a));
        return $earthRadius * $c;
    }

    private function openRouteServiceDistance($lat1, $lon1, $lat2, $lon2, $apiKey)
    {
        $url = "https://api.openrouteservice.org/v2/directions/driving-car";

        $postData = [
            "coordinates" => [
                [$lon1, $lat1],
                [$lon2, $lat2]
            ]
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: $apiKey",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            \Log::error('OpenRouteService curl error: ' . curl_error($ch));
            curl_close($ch);
            return 0;
        }

        curl_close($ch);

        \Log::info("ORS API Response:", ['response' => $response]);

        $data = json_decode($response, true);

        if (isset($data['routes'][0]['summary']['distance'])) {
            return $data['routes'][0]['summary']['distance'] / 1000; // meters → km
        } else {
            \Log::error('OpenRouteService Directions API error: ' . $response);
            return 0;
        }
    }
}
