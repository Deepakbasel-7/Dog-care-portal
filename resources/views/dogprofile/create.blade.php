@extends('layouts.app')

@section('content')
<style>
    .dog-profile-form {
        max-width: 700px;     
        margin: 30px auto;    
        padding: 25px 30px;   
        border: 1px solid #ddd;
        border-radius: 8px;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
</style>

<div class="container">
    <div class="dog-profile-form">
        <h2 class="mb-4 text-center">Create Dog Profile</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dogprofile.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Dog Name:</label>
                <input type="text" name="name" id="name" class="form-control"  required>
            </div>

            <div class="mb-3">
                <label for="breed" class="form-label">Breed:</label>
                <input type="text" name="breed" id="breed" class="form-control"  required>
            </div>

            <div class="mb-3">
                <label for="age" class="form-label">Age (in years):</label>
                <input type="number" name="age" id="age" class="form-control"  required>
            </div>

            <div class="mb-3">
                <label for="weight" class="form-label">Weight (in kg):</label>
                <input type="number" step="0.1" name="weight" id="weight" class="form-control"  required>
            </div>

            <div class="mb-3">
                <label for="gender" class="form-label">Gender:</label>
                <select name="gender" id="gender" class="form-select" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <div class="mb-3">
    <label for="eating_habit" class="form-label">Eating Habit:</label>
    <select name="eating_habit" id="eating_habit" class="form-select" required>
        <option value="">Select Eating Habit</option>
        <option value="Normal">Normal</option>
        <option value="Overeating">Overeating</option>
        <option value="Under-eating">Under Eating</option>
    </select>
</div>

<div class="mb-3">
    <label for="activity_level" class="form-label">Activity Level:</label>
    <select name="activity_level" id="activity_level" class="form-select" required>
        <option value="">Select Activity Level</option>
        <option value="Active">Active</option>
        <option value="Moderate">Moderate</option>
        <option value="Low">Inactive</option>
    </select>
</div>

<div class="mb-3">
    <label for="last_vet_visit_months" class="form-label">Days Since Last Vet Visit:</label>
    <input type="number" name="last_vet_visit_days" id="last_vet_visit_days" class="form-control" required>
</div>

            <div class="mb-3">
                <label for="image" class="form-label">Dog Image:</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Create Profile</button>
        </form>
    </div>
</div>
@endsection
