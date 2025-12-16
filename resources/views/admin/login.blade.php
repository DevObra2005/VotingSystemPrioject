<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VoteEase | Admin Login</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons (for password eye icon) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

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
      top: 0;1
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

    /* Shake animation */
    .shake {
      animation: shake 0.3s ease-in-out;
    }

    @keyframes shake {
      0% { transform: translateX(0); }
      20% { transform: translateX(-6px); }
      40% { transform: translateX(6px); }
      60% { transform: translateX(-6px); }
      80% { transform: translateX(6px); }
      100% { transform: translateX(0); }
    }

    /* Password eye icon */
    .password-wrapper {
      position: relative;
    }

    .password-wrapper i {
      position: absolute;
      top: 50%;
      right: 12px;
      transform: translateY(-50%);
      cursor: pointer;
      color: gray;
    }

    /* Button loading state */
    .btn-loading {
      pointer-events: none;
      opacity: 0.8;
    }
  </style>
</head>
<body>

  <div class="login-card d-flex flex-column flex-md-row mx-5 shadow">

    <div class="login-left col-md-5" data-aos="fade-right">
      <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="School Logo">
      <h3>Pedro T. Orata NHS</h3>
      <p class="text-white-50">Automated Student Council Voting System</p>
    </div>

    <div class="login-right col-md-7" data-aos="fade-left">

      <div class="mobile-header">
        <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="School Logo">
      </div>

      <h2 class="fw-bold mb-2 text-center text-md-start">Admin Login</h2>
      <p class="text-muted mb-4 text-center text-md-start">Access your administrator account</p>

      <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-3">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label fw-semibold">Password</label>

          <div class="password-wrapper">
            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
            <i class="bi bi-eye-fill" id="togglePassword"></i>
          </div>
        </div>

        <button type="submit" class="btn btn-primary w-100" id="loginBtn">
          <span id="btnText">Login</span>
          <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
        </button>
      </form>

      @include('layout.alert')

      <div class="mt-4 text-center">
        <a href="{{ url('/') }}" class="text-decoration-none text-primary fw-semibold">← Back to Landing Page</a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- AOS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

  <script>
    AOS.init({ duration: 1000, easing: 'ease-in-out', once: true });

    // Show / Hide Password
    document.getElementById('togglePassword').addEventListener('click', function() {
      const passField = document.getElementById('password');
      const icon = this;

      if (passField.type === "password") {
        passField.type = "text";
        icon.classList.replace("bi-eye-fill", "bi-eye-slash-fill");
      } else {
        passField.type = "password";
        icon.classList.replace("bi-eye-slash-fill", "bi-eye-fill");
      }
    });

    // Loading Animation On Login Button
    document.querySelector("form").addEventListener("submit", function() {
      const btn = document.getElementById("loginBtn");
      document.getElementById("btnText").classList.add("d-none");
      document.getElementById("btnSpinner").classList.remove("d-none");
      btn.classList.add("btn-loading");
    });

    // Shake Animation When Error
    @if(session('error') || $errors->any())
      const card = document.querySelector('.login-card');
      card.classList.add('shake');
      setTimeout(() => card.classList.remove('shake'), 500);
    @endif
  </script>

</body>
</html>
