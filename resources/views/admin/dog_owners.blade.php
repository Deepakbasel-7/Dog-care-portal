<h2>Dog Owners</h2>

<!-- Load SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                          action="{{ route('admin.dog.owners.delete', $owner->id) }}" 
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
            <tr>
                <td colspan="4" class="empty-row">No dog owners found.</td>
            </tr>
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

<script>
    // confirm delete function
    function confirmDelete(ownerId) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to delete this dog owner?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${ownerId}`).submit();
            }
        });
    }

    // success toast
    @if(session('success'))
        Swal.fire({
            toast: true,
            icon: 'success',
            title: '{{ session("success") }}',
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    @endif
</script>
