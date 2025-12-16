<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Panel Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* Sidebar */
    .sidebar {
      width: 250px;
      min-height: 100vh;
      background-color: #ffffff;
      border-right: 1px solid #ddd;
      position: fixed;
      top: 0;
      left: 0;
      display: flex;
      flex-direction: column;
      transition: all 0.3s ease;
      z-index: 1000;
    }

    .sidebar-top {
      background-color: #0737a1;
      padding: 25px 15px;
      color: white;
      text-align: center;
    }

    .sidebar-top img {
      max-width: 120px;
      margin-bottom: 10px;
    }

    .nav-link {
      color: #333;
      font-weight: 500;
      padding: 12px 15px;
      border-radius: 8px;
      transition: all 0.2s ease-in-out;
    }

    .nav-link i {
      margin-right: 10px;
    }

    .nav-link:hover,
    .nav-link.active {
      background-color: #0737a1;
      color: white;
    }

    .main-content {
      margin-left: 250px;
      padding: 30px;
      transition: margin-left 0.3s ease, background-color 0.3s ease;
    }

    .card-blue {
      background-color: #007bff;
      color: #fff;
      border-radius: 10px;
    }

    .card-green {
      background-color: #28a745;
      color: #fff;
      border-radius: 10px;
    }

    .card-red {
      background-color: #dc3545;
      color: #fff;
      border-radius: 10px;
    }

    .metric-number {
      font-size: 2rem;
      font-weight: bold;
    }

    .upcoming-election {
      background-color: #f8f9fa;
      padding: 1rem;
      border-radius: 8px;
    }

    /* Toggle button for mobile */
    @media (max-width: 992px) {
      .sidebar {
        width: 220px;
        left: -220px;
      }
      .sidebar.show {
        left: 0;
      }
      .main-content {
        margin-left: 0;
        padding: 20px;
      }
      .toggle-btn {
        display: inline-block;
        position: fixed;
        top: 20px;
        left: 20px;
        background-color: #4a99f3ff;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 8px 12px;
        z-index: 1100;
      }
    }

    /* ===== DARK MODE STYLES ===== */
    body.dark-mode {
      background-color: #000000ff;
      color: #e0e0e0;
    }

    body.dark-mode .sidebar {
      background-color: #000000ff;
      border-right: 1px solid #333;
    }

    body.dark-mode .sidebar-top {
      background-color: #0a2b70;
      color: #fff;
    }

    body.dark-mode .nav-link {
      color: #ccc;
    }

    body.dark-mode .nav-link:hover,
    body.dark-mode .nav-link.active {
      background-color: #0737a1;
      color: #fff;
    }

    body.dark-mode .main-content {
      background-color: #000000ff;
      color: #e0e0e0;
    }

    body.dark-mode .btn-secondary {
      background-color: #444;
      color: #fff;
      border: 1px solid #555;
    }

    body.dark-mode .btn-danger {
      background-color: #b33;
      border-color: #900;
    }
    /* Dark mode table */
    body.dark-mode th,
    body.dark-mode td {
        color: #000000ff;
        border-color: #333;
    }

    body.dark-mode .table-striped tbody tr:nth-of-type(odd) {
        background-color: #2a2a2a; /* striped rows for dark mode */
    }

    body.dark-mode .table-hover tbody tr:hover {
        background-color: #3b3b3b; /* hover row color */
    }

    body.dark-mode .table thead th {
        background-color: #0a2b70; 
        color: #fff;
        border-color: #0737a1;
    }
    /* Modal Dark Mode */
    body.dark-mode .modal-content {
        background-color: #464444ff;
        color: #e0e0e0;
    }

    body.dark-mode .modal-header,
    body.dark-mode .modal-body,
    body.dark-mode .modal-footer {
        color: #e0e0e0;
    }

    body.dark-mode .modal .text-muted {
        color: #aaa !important; 
    }

    body.dark-mode .modal .btn-close {
        filter: invert(1); 
    }


  </style>
</head>
<body>

  <!-- Toggle Button for Mobile -->
  <button class="toggle-btn d-lg-none">
    <i class="bi bi-list fs-4"></i>
  </button>

  <!-- Sidebar -->
  <div id="sidebar" class="sidebar">
    <div class="sidebar-top">
      <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="Pedro Orata Logo">
      <h5 class="fw-bold mb-0">Admin Panel</h5>
    </div>

    <nav class="nav flex-column mt-3 px-3">
      <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-fill"></i> Dashboard</a>
      <a class="nav-link" href="{{route('admin.elections')}}"><i class="bi bi-check2-circle"></i> Elections</a>
      <a class="nav-link" href="{{route('admin.positions')}}"><i class="bi bi-person-badge-fill"></i> Positions</a>
      <a class="nav-link" href="{{route('admin.candidates')}}"><i class="bi bi-people-fill"></i> Candidates</a>
      <a class="nav-link" href="{{route('admin.voters')}}"><i class="bi bi-person-lines-fill"></i> Voters</a>
      <a class="nav-link" href="{{route('admin.results')}}"><i class="bi bi-bar-chart-fill"></i> Results</a>
    </nav>

    <!-- Dark Mode Toggle -->
  <div class="mt-2 px-5">
    <button id="darkModeToggle" class="btn btn-secondary w-100">
      <i id="darkModeIcon" class="bi bi-moon-fill"></i> <span id="darkModeText">Dark Mode</span>
    </button>
  </div>

    <div class="mt-3 px-5">
      <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger w-100">
          <i class="bi bi-box-arrow-right"></i> Logout
        </button>
      </form>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content mt-5 mt-lg-0">
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.querySelector('.toggle-btn');

    // Mobile sidebar toggle
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('show');
    });

    // Dark mode toggle
    const darkToggle = document.getElementById('darkModeToggle');
    const darkIcon = document.getElementById('darkModeIcon');
    const darkText = document.getElementById('darkModeText');

    // Function to update button icon/text based on mode
    function updateDarkModeButton() {
      if(document.body.classList.contains('dark-mode')) {
        darkIcon.className = 'bi bi-sun-fill'; // sun icon
        darkText.textContent = 'Light Mode';
      } else {
        darkIcon.className = 'bi bi-moon-fill'; // moon icon
        darkText.textContent = 'Dark Mode';
      }
    }

    // Toggle dark mode
    darkToggle.addEventListener('click', () => {
      document.body.classList.toggle('dark-mode');
      updateDarkModeButton();

      // Save preference
      if(document.body.classList.contains('dark-mode')){
          localStorage.setItem('darkMode', 'enabled');
      } else {
          localStorage.setItem('darkMode', 'disabled');
      }
    });

    // Apply saved preference on page load
    if(localStorage.getItem('darkMode') === 'enabled'){
        document.body.classList.add('dark-mode');
    }
    updateDarkModeButton(); // Update icon on page load

   
  </script>

</body>
</html>
