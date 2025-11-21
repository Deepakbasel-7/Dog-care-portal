<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Dog Care Portal') }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
    /* Body and basic layout */
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f9f9f9;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        margin: 0;
    }

    .navbar {
        background-color: #111;
        padding: 8px 30px;
        display: flex !important;
        align-items: center;
        height: 93px;
    }

    .container-fluid {
        display: flex;
        align-items: center;
        padding: 0;
    }

    .logo img {
        width: 95px;
        border-radius: 8px;
    }

    .navbar .nav-link,
    .navbar .dropdown-toggle {
        color: white !important;
        margin: 0;
        padding: 0 10px;
        line-height: normal;
        transition: 0.3s ease;
    }

    .navbar .nav-link:hover,
    .navbar .dropdown-toggle:hover {
        color: #f8d90f !important;
    }

    .navbar .dropdown-toggle img {
        border: 2px solid #f8d90f;
        transition: 0.3s ease;
    }

   /* Enhanced Dropdown Styling */
.dropdown-menu {
    border-radius: 12px;
    overflow: hidden;
    border: none;
    padding: 0;
    background-color: #fff;
    min-width: 200px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.dropdown-menu .dropdown-item {
    padding: 12px 20px;
    font-weight: 500;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: background 0.2s ease, padding-left 0.2s ease;
}

.dropdown-menu .dropdown-item:hover {
    background-color: #f8f9fa;
    padding-left: 25px;
    color: #000;
}

.dropdown-menu .dropdown-item.text-danger {
    color: #e74c3c;
}

.dropdown-menu .dropdown-item.text-danger:hover {
    background-color: #ffe6e6;
    color: #c0392b;
}

.dropdown-divider {
    margin: 0;
    border-color: #eaeaea;
}


    /* Footer */
    .footer {
        background-color: #111;
        color: #ccc;
        text-align: center;
        padding: 15px 0;
        font-size: 16px;
    }

    /* Styles for the dog hostel listing grid */
    .hostel-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
        padding: 20px;
        background-color: #f7f7f7;
        border-radius: 8px;
        box-shadow: 0 0 10px #0000000d;
        margin: 0 auto;
    }

    .hostel-item {
        padding: 20px;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.08);
        transition: box-shadow 0.3s ease;
    }

    input[type="button"] {
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        padding: 10px 20px;
        margin-top: 10px;
        transition: background-color 0.3s ease;
    }

    input[type="button"]:hover {
        background-color: #0056b3;
    }

    input[type="button"]:focus {
        outline: none;
    }
    </style>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand logo" 
               href="{{ auth()->check() ? (auth()->user()->role === 'dog_owner' ? route('dogowner.dashboard') : route('hostelowner.dashboard')) : url('/') }}">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
            </a>

            <!-- Right Side Action Buttons -->
            @if (!Request::routeIs('login') && !Request::routeIs('register'))
                <div class="d-flex align-items-center" style="margin-left: 800px;">
                    @if(auth()->check() && auth()->user()->role === 'hostel_owner') 
                        <a href="{{ route('listings.create') }}" class="btn btn-success">Add Hostel</a>
                    @elseif(auth()->check() && auth()->user()->role === 'dog_owner')
                        @if (
                            !Request::routeIs('dogprofile.create') &&
                            !Request::routeIs('dogprofile.index') &&
                            !Request::routeIs('editprofile') &&
                            !Request::routeIs('singlelisting*')  
                        )
                            <a href="{{ route('dogprofile.create') }}" class="btn btn-success me-2">Create Dog Profile</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-success">Add Hostel</a>
                    @endif
                </div>
            @endif

            <div class="ms-3 d-flex align-items-center">
                @if (Route::has('login') && !Request::routeIs('login') && !Request::routeIs('register'))
                    @auth
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ asset('images/profile.jpeg') }}" alt="User Image" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                <span style="color: white;">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                @if (auth()->user()->role === 'dog_owner')
                                    <li><a class="dropdown-item" href="{{ route('dogprofile.index') }}">Dog Profiles</a></li>
                                     <li><a class="dropdown-item" href="{{ route('mybookings') }}">My Bookings</a></li>
                                    <li><a class="dropdown-item" href="{{ route('profile') }}">Edit Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            Logout
                                        </a>
                                    </li>
                                @elseif (auth()->user()->role === 'hostel_owner')
                                    <li><a class="dropdown-item" href="{{ route('hostelowner.hostels') }}">Manage Hostels</a></li>
   <a class="dropdown-item" href="{{ route('bookings.bookingdetails') }}">Booking Details</a>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="{{ route('profile') }}">Edit Profile</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            Logout
                                        </a>
                                    </li>
                                @endif
                            </ul>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    @else
                        <div class="d-flex align-items-center">
                            <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-outline-light">Register</a>
                            @endif
                        </div>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer mt-auto">
        <p>&copy; {{ date('Y') }} Dog Care Portal — All rights reserved.</p>
    </footer>

    @if(session('success'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
</html>
