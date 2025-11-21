@extends('layouts.app')

@section('content')

@include('partials.hero')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap');

    .hostel-list {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 15px;
    }

    /* On smaller screens, 1 column */
    @media (max-width: 900px) {
        .hostel-list {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .hostel-list {
            grid-template-columns: 1fr;
        }
    }

    .hostel-item {
        background: #ffffff;
        border: 2px solid #ddd;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        transition: box-shadow 0.3s ease, border-color 0.3s ease;
        font-family: 'Montserrat', sans-serif;
    }

    .hostel-item:hover {
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        border-color: #28a745;
    }

    .hostel-item h3 {
        font-weight: 700;
        font-size: 1.5rem;
        color: #2c3e50;
        margin-bottom: 16px;
    }

    .hostel-item img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 18px;
        user-select: none;
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }

    .hostel-item p {
        font-weight: 400;
        font-size: 1rem;
        color: #555;
        margin-bottom: 12px;
        line-height: 1.5;
    }

    .hostel-item strong {
        font-weight: 700;
        color: #34495e;
    }

    .hostel-item input[type="button"] {
        margin-top: auto;
        align-self: flex-start;
        padding: 12px 25px;
        background-color: #28a745;
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        user-select: none;
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.4);
        transition: background-color 0.25s ease, box-shadow 0.25s ease;
    }

    .hostel-item input[type="button"]:hover {
        background-color: #218838;
        box-shadow: 0 6px 14px rgba(33, 136, 56, 0.6);
    }
</style>

<div class="hostel-list">
    @if($hostels->isEmpty())
        <p style="text-align:center; font-family: 'Montserrat', sans-serif; font-size:1.3rem; color:#888;">No dog hostels available.</p>
    @else
        @foreach($hostels as $hostel)
            <div class="hostel-item">
                <h3>{{ $hostel->hostel_name }}</h3>
                @if($hostel->image)
                    <img src="{{ asset('storage/' . $hostel->image) }}" alt="Dog Hostel Image" />
                @endif
                 <p><strong>Contact:</strong> {{ $hostel->contact }}</p>
                   <p><strong>Token Price:</strong> {{ $hostel->price }}</p>
                <p><strong>Location</strong> {{ $hostel->location }}</p>
               
             <div style="display: flex; align-items: center; gap: 10px; margin-top: auto;">
        <input
            type="button"
            value="SEE DETAILS"
            onclick="window.location.href='{{ route('singlelisting', ['id' => $hostel->id]) }}'"
        />

        <input
            type="button"
            value="{{ ucfirst($hostel->status) }}"
            style="
                background-color: {{ $hostel->status === 'approved' ? '#28a745' : '#ffc107' }};
                color: white;
                border: none;
                border-radius: 8px;
                padding: 12px 20px;
                font-weight: 700;
                font-size: 1rem;
                cursor: default;
                user-select: none;
                margin-left: auto; /* Push this button to the right */
            "
            disabled
        />
    </div>
</div>
        
        @endforeach
    @endif
</div>

@auth
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    fetch('/update-location', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status !== 'success') {
                            console.warn('Location update failed:', data);
                        }
                    })
                    .catch(error => console.error('Geolocation fetch error:', error));
                }, function (error) {
                    console.warn('Geolocation error or denied:', error.message);
                });
            } else {
                console.warn('Geolocation is not supported by this browser.');
            }
        });
    </script>
@endauth

@endsection
