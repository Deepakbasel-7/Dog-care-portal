@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 text-center">Nearby Dog Hostels Within 5 KM</h3>

    @if($hostels->isEmpty())
        <p class="text-center">No nearby hostels found.</p>
    @else
        <div class="row">
            @foreach($hostels as $hostel)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if($hostel->image)
                            <img src="{{ asset('storage/' . $hostel->image) }}" class="card-img-top" alt="{{ $hostel->hostel_name }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $hostel->hostel_name }}</h5>
                            <p class="card-text">
                                <strong>Location:</strong> {{ $hostel->location }}<br>
                                <strong>Token:</strong> Rs. {{ $hostel->price }}<br>
                                <strong>Contact:</strong> {{ $hostel->contact }}<br>
                                <strong>Distance:</strong> {{ number_format($hostel->distance, 2) }} km
                            </p>
<a href="{{ route('singlelisting', $hostel->id) }}" class="btn btn-primary w-100">View Hostel</a>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
