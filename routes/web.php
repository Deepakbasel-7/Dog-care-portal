<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Models\Listing;
use App\Http\Controllers\DogProfileController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminHostelController;
use App\Http\Controllers\BookingController;
use App\Models\Booking;
use Carbon\Carbon;
use App\Http\Controllers\KhaltiPaymentController;



/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Auth::routes();

/*
|--------------------------------------------------------------------------
| Redirect Based on Authenticated User Role
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'dog_owner') {
            return redirect()->route('dogowner.dashboard');
        } elseif (Auth::user()->role === 'hostel_owner') {
            return redirect()->route('hostelowner.dashboard');
        }
    }

    $hostels = Listing::where('status', 'approved')->get();

    return view('welcome', compact('hostels'));
});

/*
|--------------------------------------------------------------------------
| Default Home Route
|--------------------------------------------------------------------------
*/
Route::get('/home', [ListingController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Listing Routes
|--------------------------------------------------------------------------
*/
Route::get('/listings/create', [ListingController::class, 'create'])->middleware('auth')->name('listings.create');
Route::post('/listings', [ListingController::class, 'store']);
Route::get('/listings/manage', [ListingController::class, 'manage'])->name('hostelowner.hostels')->middleware('auth');
Route::get('/listings/edit/{id}', [ListingController::class, 'edit'])->name('listings.edit')->middleware('auth');
Route::put('/listings/edit/{listing}', [ListingController::class, 'update'])->name('listings.update')->middleware('auth');
Route::delete('/listings/delete/{id}', [ListingController::class, 'destroy'])->name('listings.destroy')->middleware('auth');
Route::get('/listings/singlelisting/{id}', [ListingController::class, 'singlelisting'])->name('singlelisting');
// Route::get('/listings/booking/{id}', [ListingController::class, 'booking'])->name('booking')->middleware('auth');
Route::post('/update-location', [LocationController::class, 'update'])->middleware('auth');

//search dog hostels
Route::get('/hostels/search', [ListingController::class, 'search'])->name('hostels.search');

// Dog Owner Dashboard
Route::get('/dog-owner/dashboard', [DashboardController::class, 'dogOwnerDashboard'])->middleware('auth')->name('dogowner.dashboard');

// Hostel Owner Dashboard
Route::get('/hostel-owner/dashboard', [DashboardController::class, 'hostelOwnerDashboard'])->middleware('auth')->name('hostelowner.dashboard');


/*
|--------------------------------------------------------------------------
| User Profile Routes
|--------------------------------------------------------------------------
*/
Route::get('/user/profile', [UserController::class, 'profile'])->name('profile')->middleware('auth');
Route::put('/user/profile', [UserController::class, 'editprofile'])->name('editprofile')->middleware('auth');





/*
Dog Profile Routes
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dogprofile', [DogProfileController::class, 'index'])->name('dogprofile.index');
    Route::get('/dogprofile/create', [DogProfileController::class, 'create'])->name('dogprofile.create');
    Route::post('/dogprofile', [DogProfileController::class, 'store'])->name('dogprofile.store');

    Route::get('/dogprofile/{dogprofile}/edit', [DogProfileController::class, 'edit'])->name('dogprofile.edit');
    Route::put('/dogprofile/{dogprofile}', [DogProfileController::class, 'update'])->name('dogprofile.update');
    Route::delete('/dogprofile/{dogprofile}', [DogProfileController::class, 'destroy'])->name('dogprofile.destroy');
});

//Admin Login Routes

Route::prefix('admin')->middleware(['auth:admin', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});



Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// View all pending hostels
Route::get('/admin/pending-hostels', [AdminHostelController::class, 'pendingHostels'])
    ->name('admin.hostels.pending');

// Approve a hostel
Route::get('/admin/hostels/{id}/approve', [AdminHostelController::class, 'approveHostel'])
    ->name('admin.hostel.approve');

// Reject a hostel
Route::get('/admin/hostels/{id}/reject', [AdminHostelController::class, 'rejectHostel'])
    ->name('admin.hostel.reject');


//adming_dog_owners
Route::get('/admin/dog-owners-partial', [AdminHostelController::class, 'fetchDogOwners'])
    ->name('admin.dog.owners.partial');

//adming_dog_owners_delete
Route::delete('/admin/dog-owners/delete/{id}', [AdminHostelController::class, 'destroy'])->name('admin.dog.owners.delete');


//adming_hostel_owners
Route::get('/admin/hostel-owners-partial', [AdminHostelController::class, 'fetchHostelOwners'])
    ->name('admin.hostel.owners.partial');

//admin_hostel_owners_delete
Route::delete('/admin/hostel-owners/delete/{id}', [AdminHostelController::class, 'deleteHostelOwner'])
    ->name('admin.hostel.owners.delete');

//admin_booking_details
Route::get('/admin/booking-details-partial', [AdminHostelController::class, 'fetchBookingDetails'])
    ->name('admin.booking.details.partial');

//admin_hostel_details
Route::get('/admin/dog-hostels-partial', [AdminHostelController::class, 'fetchDogHostels'])
    ->name('admin.dog.hostels.partial');


//admin_hostel_delete
Route::delete('/admin/dog-hostels/delete/{id}', [AdminHostelController::class, 'deleteDogHostel'])
    ->name('admin.dog.hostel.delete');







//Dog Health
Route::post('/dog/predict', [DogProfileController::class, 'predict']);
Route::get('/dogprofile/select-health', [DogProfileController::class, 'selectDogForHealth'])->name('dogprofile.selectDogForHealth');

// Route::get('/dogprofile/{dogId}/check-health', [DogProfileController::class, 'checkHealth'])->name('dogprofile.checkHealth');
Route::get('/dogprofile/{dog}/check-health', [DogProfileController::class, 'checkHealth'])->name('dogprofile.checkHealth');

//Nearby Hostel using Haversine
Route::get('/hostels/nearby/{dogId}', [ListingController::class, 'findNearbyHostels'])->name('hostels.nearby');
Route::get('/listings/singlelisting/{id}', [ListingController::class, 'singlelisting'])->name('singlelisting');




//Booking Model
Route::middleware(['auth'])->group(function () {
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
});


Route::get('/bookings/booked-times', function (Request $request) {
    $date = $request->query('date');
    $hostelId = $request->query('hostel_id');

    if (!$date || !$hostelId) {
        return response()->json(['error' => 'Missing parameters'], 400);
    }

    $bookedTimes = Booking::where('booking_date', $date)
        ->where('hostel_id', $hostelId)
        ->pluck('booking_time')
        ->map(function ($time) {
            return Carbon::parse($time)->format('H:i'); // Format as "08:00", "09:00", etc.
        })
        ->toArray();

    return response()->json(['booked_times' => $bookedTimes]);
});

//My Bookings and booking details
Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('mybookings')->middleware('auth');
Route::get('/bookings/bookingdetails', [BookingController::class, 'showBookingDetails'])->name('bookings.bookingdetails');



//cancel booking
Route::delete('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

//Khalti-Payment Integration
Route::post('/khalti/initiate', [KhaltiPaymentController::class, 'initiate'])->name('khalti.initiate');
Route::get('/khalti/verify', [KhaltiPaymentController::class, 'verify'])->name('khalti.verify');
