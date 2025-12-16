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
      background: #007bff;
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

    /* Button loading */
    .btn-loading {
      pointer-events: none;
      opacity: 0.8;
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

    /* Mobile Responsive */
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

  <div class="login-card mx-5 @if(session('error') || $errors->any()) shake @endif">

    <!-- Left section -->
    <div class="login-left d-none d-md-flex flex-column justify-content-center align-items-center" data-aos="fade-right">
      <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="School Logo">
      <h3>Pedro T. Orata NHS</h3>
      <p class="text-white-50">Automated Student Council Voting System</p>
    </div>

    <!-- Right section -->
    <div class="login-right" data-aos="fade-left">

      <div class="mobile-header d-md-none">
        <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="School Logo">
      </div>

      <h2 class="fw-bold mb-2 text-center text-md-start">Welcome Students!</h2>
      <p class="text-muted mb-4 text-center text-md-start">Login to your student account</p>

      <!-- Login Form -->
      <form action="{{ route('student.login.submit') }}" method="POST" id="loginForm">
        @csrf

        <div class="mb-3">
          <label for="lrn" class="form-label fw-semibold">Learner Reference Number (LRN)</label>
          <input type="text" class="form-control" id="lrn" name="lrn" placeholder="Enter your LRN" required>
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

      <div class="mt-4 text-center">
        <a href="{{ url('/') }}" class="text-decoration-none text-primary fw-semibold">← Back to Landing Page</a>
      </div>
    </div>
  </div>

  @include('layout.alert')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <!-- AOS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

  <script>
    AOS.init({ duration: 1000, easing: 'ease-in-out', once: true });

    // Show/Hide password
    document.getElementById('togglePassword').addEventListener('click', function() {
      let pass = document.getElementById('password');
      if (pass.type === "password") {
        pass.type = "text";
        this.classList.replace("bi-eye-fill", "bi-eye-slash-fill");
      } else {
        pass.type = "password";
        this.classList.replace("bi-eye-slash-fill", "bi-eye-fill");
      }
    });

    // Loading animation
    document.getElementById("loginForm").addEventListener("submit", function() {
      const btn = document.getElementById("loginBtn");
      document.getElementById("btnText").classList.add("d-none");
      document.getElementById("btnSpinner").classList.remove("d-none");
      btn.classList.add("btn-loading");
    });
  </script>

</body>
</html>
