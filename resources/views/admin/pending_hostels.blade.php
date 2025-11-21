<h2>Pending Hostels</h2>

@if(session('success'))
    <p class="success-message">{{ session('success') }}</p>
@endif

<table class="styled-table">
    <thead>
        <tr>
            <th>Hostel Name</th>
            <th>Owner Name</th>
            <th>Hostel Image</th>
            <th>Location</th>
            <th>Contact</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($hostels as $hostel)
            <tr>
                <td>{{ $hostel->hostel_name ?? 'N/A' }}</td>
                <td>{{ $hostel->owner->name ?? 'N/A' }}</td>
                <td>
                    @if($hostel->image)
                        <img src="{{ asset('storage/' . $hostel->image) }}" alt="Hostel Image" style="width: 100px; height: auto;">
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $hostel->location ?? 'N/A' }}</td>
                <td>{{ $hostel->contact ?? 'N/A' }}</td>
                <td>
                    <a href="#" class="approve-link" onclick="confirmAction('{{ route('admin.hostel.approve', $hostel->id) }}', 'approve')">Approve</a>
                    <a href="#" class="reject-link" onclick="confirmAction('{{ route('admin.hostel.reject', $hostel->id) }}', 'reject')">Reject</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty-row">No pending hostels found.</td></tr>
        @endforelse
    </tbody>
</table>

<style>
.approve-link,
.reject-link {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 4px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: background-color 0.3s, color 0.3s;
    cursor: pointer;
}

.approve-link {
    background-color: #2ecc71; 
    color: #fff;
}

.approve-link:hover {
    background-color: #27ae60;
}

.reject-link {
    background-color: #e74c3c; 
    color: #fff;
}

.reject-link:hover {
    background-color: #c0392b;
}

.empty-row {
    text-align: center;
    color: #888;
    font-style: italic;
}
</style>

<script>
window.confirmAction = function(url, actionType) {
    let actionText = actionType === 'approve' ? 'approve' : 'reject';
    let iconType = actionType === 'approve' ? 'success' : 'warning';
    let confirmButtonColor = actionType === 'approve' ? '#2ecc71' : '#e74c3c';

    Swal.fire({
        title: `Are you sure you want to ${actionText} this hostel?`,
        icon: iconType,
        showCancelButton: true,
        confirmButtonColor: confirmButtonColor,
        cancelButtonColor: '#6c757d',
        confirmButtonText: `Yes, ${actionText} it!`
    }).then((result) => {
        if (result.isConfirmed) {
     
            fetch(url)
                .then(response => response.json()) 
                .then(data => {
                    Swal.fire({
                        title: data.message,
                        icon: 'success'
                    }).then(() => {
                       
                        location.reload();
                    });
                })
                .catch(err => {
                    Swal.fire('Error', 'Something went wrong!', 'error');
                    console.error(err);
                });
        }
    });
};
</script>

