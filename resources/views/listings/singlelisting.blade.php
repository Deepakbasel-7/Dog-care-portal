<!-- @extends('layouts.app')

@section('content')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $hostel->hostel_name }} - Hostel Details</title>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <style>
        .container {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .hostel-image img {
            width: 100%;
            height: auto;
            object-fit: contain;
            border-radius: 8px;
            margin-bottom: 15px;
            display: block;
        }
        .hostel-details h1 {
            color: #333;
            margin-bottom: 15px;
        }
        .hostel-details p {
            color: #555;
            margin: 5px 0;
        }
        #map {
            height: 400px;
            margin-top: 20px;
            border-radius: 6px;
        }
        .book-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #28a745;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }
        .book-btn:hover {
            background-color: #218838;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
<div class="container">
    <div class="hostel-details">
        <h1>{{ $hostel->hostel_name }}</h1>

        @if($hostel->image)
            <div class="hostel-image">
                <img src="{{ asset('storage/' . $hostel->image) }}" alt="Hostel Image">
            </div>
        @endif

        <p><strong>Location:</strong> {{ $hostel->location }}</p>
        <p><strong>Contact:</strong> {{ $hostel->contact }}</p>
        <p><strong>Description:</strong> {{ $hostel->description }}</p>
        <p><strong>Capacity:</strong> {{ $remainingCapacity }} available out of {{ $hostel->capacity }}</p>

        <div id="map"></div>

        {{-- ================= BOOKING BUTTON LOGIC ================= --}}
        @auth
            @if(auth()->user()->role === 'dog_owner')
                <a href="{{ route('bookings.create', ['hostel_id' => $hostel->id]) }}" class="book-btn">
                    Book Now
                </a>
            @else
                <p style="color: red; font-weight: bold; margin-top: 15px;">
                    Only dog owners can book hostels.
                </p>
            @endif
        @else
            <a href="{{ route('login') }}" class="book-btn" style="background-color:#ffc107; color:black;">
                Login to Book
            </a>
        @endauth
        {{-- ========================================================== --}}

    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var lat = {{ $hostel->latitude ?? 0 }};
        var lng = {{ $hostel->longitude ?? 0 }};

        if (lat && lng) {
            var map = L.map('map').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            L.marker([lat, lng]).addTo(map);
        } else {
            document.getElementById('map').innerHTML = "<p style='color:red;'>Location not set for this hostel.</p>";
        }
    });
</script>

@if(session('success'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    </script>
@endif

</body>
@endsection
