@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <!-- Left Side: Hostel Details -->
        <div class="col-md-6 mb-4" >
            <div class="card">
                @if($hostel->image)
                    <img src="{{ asset('storage/' . $hostel->image) }}" class="card-img-top" alt="Hostel Image" style="height: 300px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h4 class="card-title">{{ $hostel->hostel_name }}</h4>
                    <p class="card-text"><strong>Description:</strong> {{ $hostel->description }}</p>
                    <p class="card-text"><strong>Location:</strong> {{ $hostel->location }}</p>
                    <p class="card-text"><strong>Capacity:</strong> {{ $remainingCapacity }} available out of {{ $hostel->capacity }}</p>
            </div>
        </div>
        </div>

        <!-- Right Side: Booking Form -->
        <div class="col-md-6" style="margin-top: 100px;"> 
           <form action="{{ route('khalti.initiate') }}" method="POST">
                @csrf
                <input type="hidden" name="hostel_id" value="{{ $hostel->id }}">

                <!-- Start Date -->
                <div class="form-group mb-3">
                    <label for="booking_date">Check-in Date</label>
                    <input type="date" name="booking_date" id="booking_date" class="form-control" required>
                </div>

              <div class="form-group mb-3" id="end_date_wrapper">
    <label for="end_date">Check-out Date</label>
    <input type="date" name="end_date" id="end_date" class="form-control" required>
</div>

                <!-- Booking Time -->
                <div class="form-group mb-3" id="time_wrapper">
                    <label for="booking_time">Select Time</label>
                    <select name="booking_time" id="booking_time" class="form-control" required>
                        <option value="">-- Select Time --</option>
                        @for ($i = 8; $i <= 20; $i++)
                            <option value="{{ sprintf('%02d:00', $i) }}">{{ sprintf('%02d:00', $i) }}</option>
                        @endfor
                    </select>
                </div>
                
                <!-- Payment -->
                <div class="form-group mb-3">
                    <label for="payment">Token Amount</label>
                    <input type="number" step="0.01" name="payment" id="payment" class="form-control" value="{{ $hostel->price }}" required readonly>
                </div>

                <!-- Service Type -->
                <div class="form-group mb-3">
                    <label><strong>Select Service Type:</strong></label><br>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="service_type" id="stay" value="Stay" checked   {{ $remainingCapacity == 0 ? 'disabled' : 'checked' }}>
                        <label class="form-check-label" for="stay">Stay</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="service_type" id="grooming" value="Grooming">
                        <label class="form-check-label" for="grooming">Grooming</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="service_type" id="health" value="Health Checkup">
                        <label class="form-check-label" for="health">Health Checkup</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-success">Confirm Booking</button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dateInput = document.getElementById('booking_date');
    const endDateInput = document.getElementById('end_date');
    const serviceRadios = document.querySelectorAll('input[name="service_type"]');
    const endDateWrapper = document.getElementById('end_date_wrapper');
    const timeInput = document.getElementById('booking_time');

    // Toggle End Date based on Service Type
 function toggleEndDateField() {
    const selectedService = document.querySelector('input[name="service_type"]:checked').value;

    if (selectedService === 'Stay') {
        endDateWrapper.style.display = 'block';
        endDateInput.required = true;  
    } else {
        endDateWrapper.style.display = 'none';
        endDateInput.required = false;
        endDateInput.value = '';  
    }
    document.querySelector('form').addEventListener('submit', function (e) {
    console.log("SERVICE:", document.querySelector('input[name="service_type"]:checked').value);
    console.log("BOOKING DATE:", dateInput.value);
    console.log("END DATE:", endDateInput.value);
});
}

    // Set End Date min value when Check-in changes
    dateInput.addEventListener('change', function () {
        endDateInput.min = dateInput.value;
    });

    // Initial call
    toggleEndDateField();

    // Change listener for service type
    serviceRadios.forEach(radio => {
        radio.addEventListener('change', toggleEndDateField);
    });

    // Existing booking logic remains same
    function formatDate(date) {
        const yyyy = date.getFullYear();
        const mm = String(date.getMonth() + 1).padStart(2, '0');
        const dd = String(date.getDate()).padStart(2, '0');
        return `${yyyy}-${mm}-${dd}`;
    }

    function setDateLimits() {
        const today = new Date();
        const maxDate = new Date();
        maxDate.setDate(today.getDate() + 2);

        dateInput.min = formatDate(today);
        dateInput.max = formatDate(maxDate);

        if (dateInput.value) {
            if (dateInput.value < dateInput.min || dateInput.value > dateInput.max) {
                dateInput.value = '';
                timeInput.value = '';
            }
        }
    }

    function updateMinTime() {
        if (!dateInput.value) {
            Array.from(timeInput.options).forEach(option => {
                option.disabled = false;
                option.style.color = '';
                option.textContent = option.value === '' ? '-- Select Time --' : option.value;
            });
            timeInput.value = '';
            return;
        }

        const selectedDate = new Date(dateInput.value);
        const now = new Date();

        if (selectedDate.toDateString() === now.toDateString()) {
            const currentHour = now.getHours();
            const currentMinute = now.getMinutes() + 1;

            Array.from(timeInput.options).forEach(option => {
                if (option.value === '') return;

                const [hour, minute] = option.value.split(':').map(Number);

                if (hour < currentHour || (hour === currentHour && minute < currentMinute)) {
                    option.disabled = true;
                    option.style.color = 'gray';
                } else {
                    option.disabled = false;
                    option.style.color = '';
                }
            });

            if (timeInput.value) {
                const selectedOption = timeInput.options[timeInput.selectedIndex];
                if (selectedOption.disabled) {
                    timeInput.value = '';
                }
            }
        } else {
            Array.from(timeInput.options).forEach(option => {
                if (option.value === '') return;
                option.disabled = false;
                option.style.color = '';
            });
        }
    }

    function fetchBookedTimes(date) {
        fetch(`/bookings/booked-times?date=${date}&hostel_id={{ $hostel->id }}`)
            .then(response => response.json())
            .then(data => {
                const bookedTimes = data.booked_times;

                Array.from(timeInput.options).forEach(option => {
                    if (option.value === '') return;

                    if (option.disabled && option.style.color === 'gray') {
                        option.style.color = 'gray';
                    } else {
                        option.disabled = false;
                        option.style.color = '';
                    }

                    if (bookedTimes.includes(option.value)) {
                        option.disabled = true;
                        option.style.color = 'red';
                        option.textContent = `${option.value} (Booked)`;
                    }
                });

                if (timeInput.value) {
                    const selectedOption = timeInput.options[timeInput.selectedIndex];
                    if (selectedOption.disabled) {
                        timeInput.value = '';
                    }
                }
            })
            .catch(error => {
                console.error('Failed to fetch booked times:', error);
            });
    }

    setDateLimits();
    updateMinTime();

    dateInput.addEventListener('change', () => {
        updateMinTime();
        if (dateInput.value) {
            fetchBookedTimes(dateInput.value);
        }
    });

    window.addEventListener('load', () => {
        setDateLimits();
        updateMinTime();
        if (dateInput.value) {
            fetchBookedTimes(dateInput.value);
        }
    });
});
document.querySelector('form').addEventListener('submit', function (e) {
    const selectedService = document.querySelector('input[name="service_type"]:checked').value;

    if (selectedService === 'Stay' && !endDateInput.value) {
        e.preventDefault();
        alert('Please select a check-out date for Stay service.');
    }
});
</script>
@endsection
