<?php

namespace App\Http\Controllers;

use App\Models\DogProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DogProfileController extends Controller
{
    /**
     * Show the dog profile creation form.
     */
    public function create()
    {
        return view('dogprofile.create');
    }

    /**
     * Store the new dog profile.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
            'breed' => 'required|string|max:255|regex:/^[A-Za-z\s]+$/',
            'age' => 'required|integer|min:0',
            'weight' => 'required|numeric|min:0',
            'gender' => 'required|string|in:Male,Female',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'eating_habit' => 'required|string|in:Normal,Overeating,Under-eating',
            'activity_level' => 'required|in:Active,Moderate,Low',
            'last_vet_visit_days' => 'required|integer|min:0',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('dog_images', 'public');
        } else {
            $imagePath = null; // or default image path
        }

        // Create Dog Profile for logged-in owner
        $dogProfile = new DogProfile();
        $dogProfile->owner_id = Auth::id();
        $dogProfile->name = $request->name;
        $dogProfile->breed = $request->breed;
        $dogProfile->age = $request->age;
        $dogProfile->weight = $request->weight;
        $dogProfile->gender = $request->gender;
        $dogProfile->eating_habit = $request->eating_habit;
        $dogProfile->activity_level = $request->activity_level;
        $dogProfile->last_vet_visit_days = $request->last_vet_visit_days;
        $dogProfile->image_path = $imagePath;
        $dogProfile->save();

        return redirect()->route('dogprofile.index')->with('success', 'Dog profile created successfully.');
    }

    public function index()
    {
        $ownerId = Auth::id();
        $dogProfiles = DogProfile::where('owner_id', $ownerId)->latest()->get();

        return view('dogprofile.index', compact('dogProfiles'));
    }

    public function edit(DogProfile $dogprofile)
    {
        return view('dogprofile.edit', compact('dogprofile'));
    }

    public function update(Request $request, DogProfile $dogprofile)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z ]+$/'],
            'breed' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z ]+$/'],
            'age' => 'required|integer|min:0',
            'weight' => 'required|numeric|min:0',
            'gender' => 'required|string|in:Male,Female',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'eating_habit' => 'required|string|in:Normal,Overeating,Under-eating',
            'activity_level' => 'required|string|in:Low,Moderate,Active',
            'last_vet_visit_days' => 'required|integer|min:0',
        ]);

        // Update dog profile fields
        $dogprofile->name = $request->name;
        $dogprofile->breed = $request->breed;
        $dogprofile->age = $request->age;
        $dogprofile->weight = $request->weight;
        $dogprofile->gender = $request->gender;
        $dogprofile->eating_habit = $request->eating_habit;
        $dogprofile->activity_level = $request->activity_level;
        $dogprofile->last_vet_visit_days = $request->last_vet_visit_days;

        // Handle new image if uploaded
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('dog_images', 'public');
            $dogprofile->image_path = $imagePath;
        }

        $dogprofile->save();

        return redirect()->route('dogprofile.index')->with('success', 'Dog profile updated successfully.');
    }

    public function destroy(DogProfile $dogprofile)
    {
        $dogprofile->delete();

        return redirect()->route('dogprofile.index')->with('success', 'Dog profile deleted successfully.');
    }

    public function selectDogForHealth(Request $request)
    {
        $dogId = $request->dog_id;

        if (!$dogId) {
            return back()->with('error', 'Please select a dog.');
        }

        return redirect()->route('dogprofile.checkHealth', $dogId);
    }


    public function checkHealth($dogId)
    {
        $dog = DogProfile::findOrFail($dogId);

        $genderMap = ['Male' => 0, 'Female' => 1];
        $eatingMap = ['Normal' => 0, 'Overeating' => 1, 'Under-eating' => 2];
        $activityMap = ['Low' => 0, 'Moderate' => 1, 'Active' => 2];

        $genderEncoded = $genderMap[$dog->gender] ?? 0;
        $eatingEncoded = $eatingMap[$dog->eating_habit] ?? 0;
        $activityEncoded = $activityMap[$dog->activity_level] ?? 1;

        $features = [
            (int) $dog->age,
            (float) $dog->weight,
            $genderEncoded,
            $eatingEncoded,
            $activityEncoded,
            (int) $dog->last_vet_visit_days,
        ];

        $json = json_encode($features);
        $pythonScript = base_path('python_ml/predict_cart.py'); // Laravel base path + your script

        $descriptorSpec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open('python "' . $pythonScript . '"', $descriptorSpec, $pipes);

        if (is_resource($process)) {
            fwrite($pipes[0], $json);
            fclose($pipes[0]);

            $output = stream_get_contents($pipes[1]);
            fclose($pipes[1]);

            $errors = stream_get_contents($pipes[2]);
            fclose($pipes[2]);

            $return_value = proc_close($process);

            if ($return_value === 0) {
                $prediction = trim($output);
            } else {
                \Log::error('Python error: ' . trim($errors));
                $prediction = 'Error in prediction';
            }
        } else {
            \Log::error('Failed to start Python process.');
            $prediction = 'Error in prediction';
        }

        return response()->json(['prediction' => $prediction]);
    }

}
