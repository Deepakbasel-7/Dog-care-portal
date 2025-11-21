@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4"></h2>

    @if($dogProfiles->isEmpty())
        <p>You have not created any dog profiles yet.</p>
        <a href="{{ route('dogprofile.create') }}" class="btn btn-primary">Create One Now</a>
    @else
        <div class="row">
            @foreach($dogProfiles as $dog)
                <div class="col-md-4 mb-3">
                    <div class="card h-100 shadow-sm">  
                        @if($dog->image_path)
                            <img src="{{ asset('storage/' . $dog->image_path) }}" class="card-img-top" alt="{{ $dog->name }}">
                        @else
                            <img src="{{ asset('images/default-dog.png') }}" class="card-img-top" alt="Default Dog">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $dog->name }}</h5>
                            <p class="card-text mb-4">
                                <strong>Breed:</strong> {{ $dog->breed }}<br>
                                <strong>Age:</strong> {{ $dog->age }} years<br>
                                <strong>Weight:</strong> {{ $dog->weight }} kg<br>
                                <strong>Gender:</strong> {{ $dog->gender }}
                            </p>

                            <div class="mt-auto d-flex gap-3">
                                <a href="{{ route('dogprofile.edit', $dog->id) }}" class="btn btn-primary btn-md flex-fill">Edit</a>

                                <form action="{{ route('dogprofile.destroy', $dog->id) }}" method="POST" class="flex-fill delete-dog-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-md w-100 delete-dog-btn">Delete</button>
                                </form>
                            </div>

                            <button class="btn btn-info btn-md w-100 mt-3" onclick="checkHealth({{ $dog->id }})">Check Health Status</button>
                            {{-- <p id="health-result-{{ $dog->id }}" class="mt-2 fw-bold text-center"></p> --}}
                        </div>
                    </div>  
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function checkHealth(dogId) {
    const url = `/dogprofile/${dogId}/check-health`;

    fetch(url, { method: 'GET', headers: { 'Accept': 'application/json' } })
        .then(response => response.json())
        .then(data => {
            if (data.prediction) {
                if (data.prediction === 'Needs Vet Checkup') {
                    Swal.fire({
                        title: 'Health Status Prediction',
                        text: data.prediction,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'OK',
                        cancelButtonText: 'Nearby Hostels',
                        reverseButtons: true,
                        customClass: {
                            popup: 'shadow-lg rounded-3'
                        }
                    }).then((result) => {
                        if (result.dismiss === Swal.DismissReason.cancel) {
                            // Redirect or open nearby hostel page
                            window.location.href = `/hostels/nearby/${dogId}`;
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Health Status Prediction',
                        text: data.prediction,
                        icon: 'info',
                        confirmButtonText: 'OK',
                        customClass: {
                            popup: 'shadow-lg rounded-3'
                        }
                    });
                }

                // Optional inline result
                const resultEl = document.getElementById(`health-result-${dogId}`);
                if(resultEl) {
                    resultEl.textContent = `Prediction: ${data.prediction}`;
                }
            } else {
                Swal.fire({
                    title: 'Error',
                    text: 'No prediction returned',
                    icon: 'error'
                });
            }
        })
        .catch(err => {
            Swal.fire({
                title: 'Error',
                text: 'Could not fetch prediction',
                icon: 'error'
            });
        });
}


// Confirm delete forms with SweetAlert
document.addEventListener('DOMContentLoaded', function () {
    const deleteForms = document.querySelectorAll('.delete-dog-form');

    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to delete this dog profile?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                toast: false,
                position: 'center',
                customClass: {
                    popup: 'shadow-lg rounded-3'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>

@endsection
