<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VoteEase | Admin Login</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      position: relative;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Poppins", sans-serif;
      overflow: hidden;
    }

    body::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('{{ asset('images/image_bg.jpg') }}') center/cover no-repeat;
      z-index: -2;
    }

    body::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(to bottom right, rgba(0, 38, 66, 0.7), rgba(0, 0, 0, 0.6));
      z-index: -1;
    }

    .login-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      max-width: 950px;
      width: 100%;
    }

    .login-left {
      background: rgba(0, 123, 255, 0.9);
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 40px 20px;
    }

    .login-left img {
      width: 150px;
      height: 150px;
      object-fit: contain;
      margin-bottom: 15px;
    }

    .login-left h3 {
      font-weight: 700;
    }

    .login-right {
      padding: 50px 40px;
      background-color: #fff;
    }

    /* Mobile header (shows on small screens) */
    .mobile-header {
      display: none;
      text-align: center;
    }

    .mobile-header img {
      width: 100px;
      height: 100px;
      object-fit: contain;
      margin-bottom: 10px;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px 15px;
    }

    .btn-primary {
      background: #007bff;
      border: none;
      border-radius: 10px;
      padding: 12px;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .btn-primary:hover {
      background: #0056d2;
    }

    .alert {
      border-radius: 3px;
    }

    @media (max-width: 767px) {
      .login-left {
        display: none;
      }
      .login-right {
        padding: 40px 25px;
      }

      .mobile-header {
        display: block;
      }
    }
  </style>
</head>
<body>

  <div class="login-card d-flex flex-column flex-md-row mx-5 shadow">
    
    <!-- Left Section -->
    <div class="login-left col-md-5">
      <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="School Logo">
      <h3>Pedro T. Orata NHS</h3>
      <p class="text-white-50">Automated Student Council Voting System</p>
    </div>

    <!-- Right Section -->
    <div class="login-right col-md-7">

      <!-- Mobile Header -->
      <div class="mobile-header">
        <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="School Logo">
      </div>

      <h2 class="fw-bold mb-2 text-center text-md-start">Admin Login</h2>
      <p class="text-muted mb-4 text-center text-md-start">Access your administrator account</p>

      <!-- Display Errors -->
      @if ($errors->any())
        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
      @endif

      <!-- Display Success Message -->
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <!-- Login Form -->
      <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-3">
        @csrf
        <div class="mb-3">
          <label for="email" class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label fw-semibold">Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>

      <div class="mt-4 text-center">
        <a href="{{ url('/') }}" class="text-decoration-none text-primary fw-semibold">
          ← Back to Landing Page
        </a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
