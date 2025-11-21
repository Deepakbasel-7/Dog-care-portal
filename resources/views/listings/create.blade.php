@extends('layouts.app')

@section('content')

<div class="form-container">
    <h2>Register New Dog Hostel</h2>
    <form action="/listings" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="hostel-name">Hostel Name</label>
            <input type="text" id="hostel-name" name="hostel_name" value="{{ old('hostel_name') }}">
            @error('hostel_name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="contact">Contact</label>
            <input type="text" id="contact" name="contact" value="{{ old('contact') }}">
            @error('contact')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Token</label>
            <input type="text" id="price" name="price" value="{{ old('price') }}">
            @error('price')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="form-group">
    <label for="capacity">Capacity</label>
    <input type="number" id="capacity" name="capacity" value="{{ old('capacity') }}" min="1" class="form-control" required>
    @error('capacity')
        <p class="error-message">{{ $message }}</p>
    @enderror
</div>

        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" value="{{ old('location') }}">
            @error('location')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- Map for setting location -->
        <div id="map" style="height: 400px; margin: 20px 0;"></div>

        <!-- Set location button -->
        <div class="form-group text-center">
            <button type="button" id="setLocationBtn" class="btn btn-secondary">Set Location</button>
        </div>

        <!-- Display selected coordinates (read-only) -->
        <div class="form-group">
            <label for="lat-display">Latitude</label>
            <input type="text" id="lat-display" class="form-control" readonly>
        </div>
        <div class="form-group">
            <label for="lng-display">Longitude</label>
            <input type="text" id="lng-display" class="form-control" readonly>
        </div>

        <!-- Hidden fields to store actual values -->
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">

        <div class="form-group">
            <label for="image">Hostel Image</label>
            <input type="file" id="image" name="image" accept="image/*">
            @error('image')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description') }}</textarea>
            @error('description')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="submit-btn">Register Hostel</button>
    </form>
</div>

<!-- Leaflet CSS and JavaScript -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!-- Map setup script -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var map = L.map('map').setView([27.7172, 85.3240], 13); // Kathmandu center

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        var marker = L.marker([27.7172, 85.3240], { draggable: true }).addTo(map);

        function updateFields(lat, lng) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            document.getElementById('lat-display').value = lat;
            document.getElementById('lng-display').value = lng;
        }

        // Initialize with default values
        updateFields(marker.getLatLng().lat, marker.getLatLng().lng);

        document.getElementById('setLocationBtn').addEventListener('click', function () {
            var position = marker.getLatLng();
            updateFields(position.lat, position.lng);
        });
    });
</script>

<!-- Styles -->
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        margin: 0;
        padding: 0;
    }

    .form-container {
        background-color: #ffffff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        max-width: 500px;
        margin: 40px auto;
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        font-weight: bold;
        color: #333;
        display: block;
        margin-bottom: 5px;
    }

    input[type="text"], input[type="file"], textarea, .form-control {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    .submit-btn {
        width: 100%;
        padding: 12px;
        font-size: 18px;
        color: #fff;
        background-color: #28a745;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .submit-btn:hover {
        background-color: #218838;
    }

    .error-message {
        color: #ff0000;
        font-size: 12px;
        margin-top: 4px;
    }

    #map {
        height: 400px;
        width: 100%;
        margin-top: 10px;
        border-radius: 8px;
        overflow: hidden;
    }
</style>

@endsection
