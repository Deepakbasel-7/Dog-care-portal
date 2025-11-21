<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    public function update(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'unauthorized'], 401);
        }

        $user = Auth::user();

        // Check if $user is an object and instance of your User model
        if (!is_object($user) || !method_exists($user, 'save')) {
            return response()->json(['status' => 'error', 'message' => 'User instance invalid.'], 500);
        }

        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);


        $user->latitude = $request->latitude;
        $user->longitude = $request->longitude;

        $user->save();

        return response()->json(['status' => 'success']);
    }

}
