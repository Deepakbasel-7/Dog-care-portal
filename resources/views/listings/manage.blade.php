@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Manage Hostels</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .hostel-item {
            display: flex;
            gap: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 20px;
            background-color: #fdfdfd;
        }
        .hostel-image img {
            width: 150px;
            height: 120px;
            object-fit: cover;
            border-radius: 5px;
        }
        .hostel-info {
            flex-grow: 1;
        }
        .hostel-info h3 {
            margin-top: 0;
            color: #333;
        }
        .hostel-info p {
            margin: 5px 0;
            color: #555;
        }
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .edit-btn, .delete-btn {
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: #fff;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
        }
        .edit-btn {
            background-color: #007bff;
        }
        .edit-btn:hover {
            background-color: #0056b3;
        }
        .delete-btn {
            background-color: #dc3545;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Manage Your Hostels</h2>

    @if($hostels->isEmpty())
        <p>You have no hostels listed.</p>
    @else
        @foreach($hostels as $hostel)
            <div class="hostel-item">
                <div class="hostel-image">
                    @if($hostel->image)
                        <img src="{{ asset('storage/' . $hostel->image) }}" alt="Hostel Image" style="max-width: 150px;">
                    @else
                        <img src="https://via.placeholder.com/150x120?text=No+Image" alt="No Image">
                    @endif
                </div>
                <div class="hostel-info">
                    <h3>{{ $hostel->hostel_name }}</h3>
                    <p><strong>Location:</strong> {{ $hostel->location }}</p>
                    <p><strong>Contact:</strong> {{ $hostel->contact }}</p>
                </div>
                <div class="action-buttons">
                    @if($hostel->status === 'approved')
                        <a href="{{ route('listings.edit', $hostel->id) }}" class="edit-btn">Edit</a>
                        <form action="{{ route('listings.destroy', $hostel->id) }}" method="POST" class="delete-form" data-hostel="{{ $hostel->hostel_name }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                    @elseif($hostel->status === 'pending')
                        <button type="button" class="delete-btn" disabled style="background-color: #ffc107; cursor: not-allowed;">Pending</button>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
</div>

<script>
    // SweetAlert confirmation for deletion
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const hostelName = this.dataset.hostel;

            Swal.fire({
                title: 'Are you sure?',
                text: `Do you want to delete "${hostelName}"? This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Show success toast if session has success message
    @if(session('success'))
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
    @endif
</script>

</body>
</html>

@endsection
