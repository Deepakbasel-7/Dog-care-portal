@extends('layouts.app')

@section('content')

<div class="form-container">
    <h2>Edit Your Dog Hostel</h2>
    <form action="{{ route('listings.update', $hostel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="hostel-name">Hostel Name</label>
            <input type="text" id="hostel-name" name="hostel_name" value="{{ old('hostel_name', $hostel->hostel_name) }}" placeholder="Enter dog hostel name">
            @error('hostel_name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="contact">Contact Number</label>
            <input type="text" id="contact" name="contact" value="{{ old('contact', $hostel->contact) }}" placeholder="Enter contact number">
            @error('contact')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Token</label>
            <input type="text" id="price" name="price" value="{{ old('price', $hostel->price) }}" placeholder="Enter price per hour">
            @error('price')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
    <label for="capacity">Capacity</label>
    <input type="number" id="capacity" name="capacity" min="1" value="{{ old('capacity', $hostel->capacity) }}" placeholder="Enter capacity of the hostel" required>
    @error('capacity')
        <p class="error-message">{{ $message }}</p>
    @enderror
</div>

        <div class="form-group">
            <label for="location">Hostel Location</label>
            <input type="text" id="location" name="location" value="{{ old('location', $hostel->location) }}" placeholder="Enter location address">
            @error('location')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- Visible read-only latitude and longitude -->
        <div class="form-group">
            <label for="latitude-display">Latitude</label>
            <input type="text" id="latitude-display" value="{{ old('latitude', $hostel->latitude) }}" readonly>
        </div>

        <div class="form-group">
            <label for="longitude-display">Longitude</label>
            <input type="text" id="longitude-display" value="{{ old('longitude', $hostel->longitude) }}" readonly>
        </div>

        <!-- Hidden latitude and longitude inputs for form submission -->
        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $hostel->latitude) }}">
        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $hostel->longitude) }}">

        <div id="map" style="height: 400px; margin: 20px 0;"></div>

        <div class="form-group">
            <label for="image">Hostel Image</label>
            <input type="file" id="image" name="image" accept="image/*">
            @error('image')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        @if($hostel->image)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $hostel->image) }}" alt="Hostel Image" style="max-width: 100%; max-height: 300px; border-radius: 8px;">
            </div>
        @endif

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Enter hostel description">{{ old('description', $hostel->description) }}</textarea>
            @error('description')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="submit-btn">Update Hostel</button>
    </form>
</div>

<!-- Leaflet CSS and JS for map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var lat = parseFloat(document.getElementById('latitude').value) || 27.7172;
        var lng = parseFloat(document.getElementById('longitude').value) || 85.3240;

        var map = L.map('map').setView([lat, lng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var marker = L.marker([lat, lng], { draggable: true }).addTo(map);

        // Update hidden and visible inputs when marker is dragged
        marker.on('dragend', function() {
            var pos = marker.getLatLng();
            var newLat = pos.lat.toFixed(6);
            var newLng = pos.lng.toFixed(6);

            document.getElementById('latitude').value = newLat;
            document.getElementById('longitude').value = newLng;
            document.getElementById('latitude-display').value = newLat;
            document.getElementById('longitude-display').value = newLng;
        });
    });
</script>

<style>
    /* Matching styling with your Dog Care Portal */
    .form-container {
        background-color: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 0 12px rgba(0,0,0,0.1);
        max-width: 600px;
        margin: 40px auto;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #111;
    }

    .form-group {
        margin-bottom: 18px;
    }

    label {
        font-weight: 600;
        color: #222;
        display: block;
        margin-bottom: 6px;
    }

    input[type="text"],
    input[type="file"],
    input[type="number"],
    textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
        resize: vertical;
    }

    textarea {
        min-height: 110px;
    }

    .submit-btn {
        background-color: #111;
        color: #f8d90f;
        font-weight: 600;
        border: none;
        width: 100%;
        padding: 14px;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.25s ease;
        font-size: 18px;
    }

    .submit-btn:hover {
        background-color: #333;
    }

    .error-message {
        color: #d33;
        font-size: 13px;
        margin-top: 4px;
    }

    #map {
        width: 100%;
        border-radius: 8px;
        box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
</style>

@endsection
