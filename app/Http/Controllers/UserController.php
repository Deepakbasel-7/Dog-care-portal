<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', ['user' => $user]);
    }

    //update profile
    public function editprofile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z ]+$/'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // Decide redirect URL based on user type
        if ($user->role === 'dog_owner') {
            $redirectUrl = route('dogowner.dashboard');
        } elseif ($user->role === 'hostel_owner') {
            $redirectUrl = route('hostelowner.dashboard');
        } else {
            $redirectUrl = route('home');
        }

        return redirect($redirectUrl)->with('success', 'Profile updated successfully!');
    }
}
