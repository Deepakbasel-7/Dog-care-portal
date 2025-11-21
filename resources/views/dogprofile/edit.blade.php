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

    /* Ensure image fits nicely */
    .dog-image {
        max-width: 100%;
        border-radius: 8px;
        object-fit: cover;
    }
</style>

<div class="container">
    <div class="dog-profile-form">
        <h2 class="mb-4 text-center">Edit Dog Profile</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('dogprofile.update', $dogprofile->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                {{-- Left side: dog image --}}
                <div class="col-md-4 mb-3 text-center">
                    @if($dogprofile->image_path)
                        <img src="{{ asset('storage/' . $dogprofile->image_path) }}" 
                             alt="{{ $dogprofile->name }}" class="dog-image mb-3" />
                    @else
                        <img src="{{ asset('images/default-dog.png') }}" alt="Default Dog" class="dog-image mb-3" />
                    @endif
                    <label for="image" class="form-label">Change Image (optional):</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                </div>

                {{-- Right side: form inputs --}}
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="name" class="form-label">Dog Name:</label>
                        <input type="text" name="name" id="name" class="form-control" 
                               value="{{ old('name', $dogprofile->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="breed" class="form-label">Breed:</label>
                        <input type="text" name="breed" id="breed" class="form-control" 
                               value="{{ old('breed', $dogprofile->breed) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="age" class="form-label">Age (in years):</label>
                        <input type="number" name="age" id="age" class="form-control" 
                               value="{{ old('age', $dogprofile->age) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="weight" class="form-label">Weight (in kg):</label>
                        <input type="number" step="0.1" name="weight" id="weight" class="form-control" 
                               value="{{ old('weight', $dogprofile->weight) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="gender" class="form-label">Gender:</label>
                        <select name="gender" id="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ (old('gender', $dogprofile->gender) == 'Male') ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ (old('gender', $dogprofile->gender) == 'Female') ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                    {{-- New fields added here --}}
                    <div class="mb-3">
                        <label for="eating_habit" class="form-label">Eating Habit:</label>
                        <select name="eating_habit" id="eating_habit" class="form-select" required>
                            <option value="">Select Eating Habit</option>
                            <option value="Normal" {{ (old('eating_habit', $dogprofile->eating_habit) == 'Normal') ? 'selected' : '' }}>Normal</option>
                            <option value="Overeating" {{ (old('eating_habit', $dogprofile->eating_habit) == 'Overeating') ? 'selected' : '' }}>Overeating</option>
                            <option value="Under-eating" {{ (old('eating_habit', $dogprofile->eating_habit) == 'Under-eating') ? 'selected' : '' }}>Under Eating</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="activity_level" class="form-label">Activity Level:</label>
                        <select name="activity_level" id="activity_level" class="form-select" required>
                            <option value="">Select Activity Level</option>
                           <option value="Low" {{ old('activity_level', $dogprofile->activity_level) == 'Low' ? 'selected' : '' }}>Inactive</option>
                            <option value="Moderate" {{ (old('activity_level', $dogprofile->activity_level) == 'Moderate') ? 'selected' : '' }}>Moderate</option>
                            <option value="Active" {{ (old('activity_level', $dogprofile->activity_level) == 'Active') ? 'selected' : '' }}>Active</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="last_vet_visit_days" class="form-label">Last Vet Visit (Days Ago):</label>
                        <input type="number" name="last_vet_visit_days" id="last_vet_visit_days" class="form-control" 
                               value="{{ old('last_vet_visit_days', $dogprofile->last_vet_visit_days) }}" min="0" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update Profile</button>
                    <a href="{{ route('dogprofile.index') }}" class="btn btn-secondary w-100 mt-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
