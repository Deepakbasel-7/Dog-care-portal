<h2>Dog Hostel Details</h2>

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
            <th>Status</th>
            <th>Delete</th>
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
                <td>{{ ucfirst($hostel->status ?? 'pending') }}</td>
                 <td>
                   <form id="delete-form-{{ $hostel->id }}" 
      action="{{ route('admin.dog.hostel.delete', $hostel->id) }}"  
      method="POST">
    @csrf
    @method('DELETE')
    <button type="button" class="btn btn-danger" 
            onclick="confirmDelete({{ $hostel->id }})">
        Delete
    </button>
</form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty-row">No dog hostels found.</td></tr>
        @endforelse
    </tbody>
</table>
<style>
.btn-danger {
    background-color: #e3342f;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 4px;
    cursor: pointer;
}
.btn-danger:hover {
    background-color: #cc1f1a;
}
</style>
