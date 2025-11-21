<h2>Hostel Owners</h2>

@if(session('success'))
    <p class="success-message">{{ session('success') }}</p>
@endif

<table class="styled-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Registered At</th>
             <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($owners as $owner)
            <tr>
                <td>{{ $owner->name }}</td>
                <td>{{ $owner->email }}</td>
                <td>{{ $owner->created_at->format('Y-m-d') }}</td>
                  <td>
                    <form id="delete-form-{{ $owner->id }}" 
                          action="{{ route('admin.hostel.owners.delete', $owner->id) }}" 
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger" 
                                onclick="confirmDelete({{ $owner->id }})">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="empty-row">No hostel owners found.</td></tr>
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
