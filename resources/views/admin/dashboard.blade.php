<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Admin Dashboard</title>
<style>
    * {
        box-sizing: border-box;
    }
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f5f7fa;
        color: #333;
    }
    a {
        color: #333;
        text-decoration: none;
    }
    a:hover {
        color: #007bff;
    }
    .dashboard-container {
        display: flex;
        min-height: 100vh;
    }
    .sidebar {
        width: 250px;
        background-color: #2c3e50;
        color: #ecf0f1;
        display: flex;
        flex-direction: column;
        padding-top: 20px;
    }
    .sidebar h2 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: 700;
        font-size: 24px;
        letter-spacing: 1.2px;
    }
    .sidebar a {
        padding: 15px 20px;
        border-left: 4px solid transparent;
        transition: background-color 0.3s, border-left 0.3s;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
         color: #fff;
    }
    .sidebar a:hover {
        background-color: #34495e;
        border-left: 4px solid #3498db;
        color: yellow;
    }

    .sidebar a.active {
        background-color: #34495e;
        border-left: 4px solid #3498db;
        color: #fff;
    }
    .main-content {
        flex-grow: 1;
        padding: 30px;
        background-color: #fff;
        box-shadow: inset 0 0 10px #ddd;
    }
    .main-content h1 {
        margin-top: 0;
        font-weight: 700;
        font-size: 28px;
        margin-bottom: 20px;
    }
    .logout-btn {
        float: right;
        background: #e74c3c;
        border: none;
        padding: 8px 16px;
        color: #fff;
        font-weight:
        cursor: pointer;
        border-radius: 4px;
        text-decoration: none;
    }
    .logout-btn:hover {
        background: #c0392b;
    }

.success-message {
    color: #2ecc71;
    font-weight: 600;
    margin-bottom: 15px;
}

.styled-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background-color: #fff;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
}

.styled-table thead {
    background-color: #3498db;
    color: #ffffff;
}

.styled-table th,
.styled-table td {
    padding: 14px 18px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
    font-size: 15px;
}

.styled-table tbody tr:hover {
    background-color: #f1f7ff;
}

.approve-link {
    color: #2ecc71;
    font-weight: bold;
    margin-right: 12px;
    text-decoration: none;
}

.approve-link:hover {
    color: #27ae60;
    text-decoration: underline;
}

.reject-link {
    color: #e74c3c;
    font-weight: bold;
    text-decoration: none;
}

.reject-link:hover {
    color: #c0392b;
    text-decoration: underline;
}

.empty-row {
    text-align: center;
    color: #888;
    font-style: italic;
}

    @media (max-width: 768px) {
        .dashboard-container {
            flex-direction: column;
        }
        .sidebar {
            width: 100%;
            flex-direction: row;
            overflow-x: auto;
            padding: 10px 0;
        }
        .sidebar a {
            flex: 1 0 auto;
            text-align: center;
            border-left: none;
            border-bottom: 3px solid transparent;
            padding: 10px 0;
            font-size: 14px;
            color: white;
        }
        .sidebar a:hover {
            border-bottom: 3px solid #3498db;
            background: none;
            color: #3498db;
        }
        .main-content {
            padding: 15px;
        }
        .logout-btn {
            float: none;
            display: block;
            margin: 10px 0 20px;
            text-align: center;
        }
    }
</style>
</head>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
   function confirmDelete(hostelId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to delete this dog hostel?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`delete-form-${hostelId}`).submit();
        }
    });
}
</script>
<body>
<div class="dashboard-container">
    <nav class="sidebar">
        <h2>Admin Panel</h2>
        <a href="#" data-page="dogOwners">Dog Owner's details</a>
        <a href="#" data-page="hostelOwners">Hostel Owner's details</a>
        <a href="#" data-page="dogHostels">Dog Hostel details</a>
        <a href="#" data-page="bookingDetails">Booking details</a>
        <a href="#" data-page="pendingHostels">Pending Hostels</a>
        <a href="{{ route('admin.logout') }}" class="logout-btn">Logout</a>
    </nav>
    <main class="main-content">
       
        <div class="content-area">
            Loading pending hostels...
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('.sidebar a[data-page]');
    const contentArea = document.querySelector('.content-area');

    // Function to set active sidebar link
    function setActiveLink(selectedLink) {
        links.forEach(link => link.classList.remove('active'));
        selectedLink.classList.add('active');
    }

    // Function to load page content
    async function loadPage(page, linkElement) {
        setActiveLink(linkElement);

        const routes = {
            pendingHostels: '{{ route('admin.hostels.pending') }}',
             dogOwners: '{{ route('admin.dog.owners.partial') }}',
             hostelOwners: '{{ route('admin.hostel.owners.partial') }}',
            bookingDetails: '{{ route('admin.booking.details.partial') }}',
             dogHostels: '{{ route('admin.dog.hostels.partial') }}',
        };

        if (routes[page]) {
            try {
                const response = await fetch(routes[page]);
                if (!response.ok) throw new Error('Network response was not ok');
                const html = await response.text();
                contentArea.innerHTML = html;
            } catch (err) {
                contentArea.innerHTML = `<p style="color:red;">Failed to load ${page}.</p>`;
                console.error(err);
            }
        } else {
            // Fallback static content
            const pageContent = {
                hostelOwners: `<h2>Hostel Owner's Details</h2><p>Details about hostel owners will be shown here.</p>`,
                dogHostels: `<h2>Dog Hostel Details</h2><p>Details about dog hostels will be shown here.</p>`,
                bookings: `<h2>Booking Details</h2><p>Booking information will be shown here.</p>`
            };
            contentArea.innerHTML = pageContent[page] || '<p>Content not found.</p>';
        }
    }

    // Attach click events to sidebar links
    links.forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            const page = link.getAttribute('data-page');
            loadPage(page, link);
        });
    });

    // Load default page
    const defaultLink = [...links].find(link => link.getAttribute('data-page') === 'pendingHostels');
    if (defaultLink) {
        loadPage('pendingHostels', defaultLink);
    }
});
</script>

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
            // Redirect to the actual route to perform approve/reject
            window.location.href = url;
        }
    });
};
</script>


</body>
</html>
