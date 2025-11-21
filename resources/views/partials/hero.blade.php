<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dog Hostel Search</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f9f9;
    }

    .hero-section {
      position: relative;
      width: 100%;
      height: 280px;
      overflow: hidden;
    }

    .hero-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      filter: brightness(70%);
    }

    .overlay {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: #fff;
      padding: 20px;
      text-align: center;
      width: 100%;
    }

    .hero-title-row {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 20px;
      gap: 15px;
    }

    .hero-title {
      font-size: 48px;
      font-weight: 700;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
      color: #f8f9fa;
    }

    .health-btn {
      padding: 12px 20px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      background-color: #17a2b8;
      color: white;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }

    .health-btn:hover {
      background-color: #138496;
    }

    .search-bar {
      display: flex;
      justify-content: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .search-bar input[type="text"] {
      padding: 14px 20px;
      border-radius: 5px;
      border: none;
      width: 300px;
      font-size: 16px;
      background-color: #fff;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .search-btn {
      padding: 12px 20px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      font-weight: 600;
      background-color: #28a745;
      color: white;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .search-btn:hover {
      background-color: #218838;
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

  <!-- Hero Section -->
  <div class="hero-section">
    <img src="{{ asset('images/paws.png') }}" alt="paws" class="hero-img" />

    <div class="overlay">
      <div class="hero-title-row">
          @if(auth()->check() && auth()->user()->role === 'dog_owner')
        <div class="hero-title">Worried About Your Dog?</div>
         <a href="{{ route('dogprofile.index') }}" class="health-btn">Check Health Status</a>
         @endif
      </div>

     <form class="search-bar" method="GET" action="{{ route('hostels.search') }}">
        <input type="text" name="search" placeholder="Search Dog Hostels..." />
        <button type="submit" class="search-btn">Search</button>
      </form>
    </div>
  </div>
  
  <script>
  const searchForm = document.querySelector('.search-bar');
  const searchInput = searchForm.querySelector('input[name="search"]');

  searchForm.addEventListener('submit', function(e) {
    if (searchInput.value.trim() === '') {
      e.preventDefault(); // stop form submission
      
      // SweetAlert2 toast
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'warning',
        title: 'Please type something to search',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
      });
    }
  });
</script>

</body>
</html>
