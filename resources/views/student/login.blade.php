<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VoteEase | Student Login</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      position: relative;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Poppins", sans-serif;
      color: #333;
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
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      max-width: 950px;
      width: 100%;
      display: flex;
    }

    .login-left {
      background: #007bffff;
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 40px 20px;
      flex: 1;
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
      flex: 1.3;
      padding: 50px 40px;
      background-color: #fff;
      position: relative;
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

    /* For smaller screens */
    @media (max-width: 767px) {
      .login-card {
        flex-direction: column;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
      }

      .login-left {
        display: none;
      }

      .mobile-header {
        text-align: center;
        margin-bottom: 20px;
      }

      .mobile-header img {
        width: 120px;
        height: 120px;
        object-fit: contain;
        margin-bottom: 10px;
      }

      .mobile-header h3 {
        color: #003366;
        font-weight: 700;
      }

      .login-right {
        padding: 40px 25px;
      }
    }
  </style>
</head>
<body>

  <div class="login-card mx-5">

    <!-- Left section (visible on large screens) -->
    <div class="login-left d-none d-md-flex flex-column justify-content-center align-items-center">
      <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="School Logo">
      <h3>Pedro T. Orata NHS</h3>
      <p class="text-white-50">Automated Student Council Voting System</p>
    </div>

    <!-- Right section -->
    <div class="login-right">
      
      <!-- Mobile Header (visible only on small screens) -->
      <div class="mobile-header d-md-none mb-0">
        <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="School Logo">
      </div>

      <h2 class="fw-bold mb-2 text-center text-md-start">Welcome Students!</h2>
      <p class="text-muted mb-4 text-center text-md-start">Login to your student account</p>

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
      <form action="{{ route('student.login.submit') }}" method="POST" class="mt-3">
        @csrf
        <div class="mb-3">
          <label for="lrn" class="form-label fw-semibold">Learner Reference Number (LRN)</label>
          <input type="text" class="form-control" id="lrn" name="lrn" placeholder="Enter your LRN" required>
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
