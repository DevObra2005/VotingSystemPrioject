<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoteEase</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        .bg-image {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: url('{{ asset('images/Background.jpg') }}') center/cover no-repeat;
            z-index: -2;
        }

        .overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(to bottom right, rgba(0, 38, 66, 0.6), rgba(0, 0, 0, 0.93));
            z-index: -1;
        }

        .content-box {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border-radius: 20px;
            padding: 50px 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        h1 {
            font-weight: 700;
            color: #ffffff;
        }

        p {
            color: #e8e8e8;
            font-size: 1.1rem;
        }

        .btn-custom {
            border-radius: 30px;
            padding: 10px 30px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .footer {
            position: absolute;
            bottom: 10px;
            width: 100%;
            text-align: center;
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="bg-image"></div>
    <div class="overlay"></div>

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-10 col-md-6 text-center content-box">
            <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="Pedro Orata Logo" class="logo">
            <h1>VoteEase</h1>
            <p>Automated Student Council Voting System<br>for Pedro T. Orata National High School</p>
            <div class="mt-4">
                <a href="{{ route('student.login') }}" class="btn btn-primary btn-custom my-2 my-md-0 mx-2">Student Login</a>
                <a href="{{ route('admin.login') }}" class="btn btn-danger btn-custom my-2 my-md-0 mx-2">Admin Login</a>
            </div>
        </div>
    </div>

    <div class="footer">
        &copy; 2025 VoteEase. All rights reserved.
    </div>
</body>
</html>
