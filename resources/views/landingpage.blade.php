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
        /* ANCHOR LINK STYLE */
        .team-link {
        color: #007bff;
        text-decoration: none;
        font-weight: 600;
        cursor: pointer;
        }
        .team-link:hover {
        text-decoration: underline;
        }

        /* MODAL STYLE */
        .modal {
        display: none; 
        position: fixed; 
        z-index: 999; 
        left: 0;
        top: 0;
        width: 100%; 
        height: 100%; 
        background-color: rgba(0,0,0,0.5);
        overflow: auto;
        }

        .modal-content {
        background-color: #fff;
        margin: 8% auto; 
        padding: 25px;
        border-radius: 10px;
        width: 90%;
        max-width: 500px;
        text-align: left;
        position: relative;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        /* CLOSE BUTTON */
        .close {
        position: absolute;
        top: 15px;
        right: 18px;
        font-size: 26px;
        font-weight: bold;
        cursor: pointer;
        color: #aaa;
        }
        .close:hover {
        color: #000;
        }

        /* DEVELOPER LIST */
        .developer-list {
        list-style: none;
        padding: 0;

        }
        .developer-list li strong {
        color: #000000ff;
        }
    </style>
</head>

<body>
    <div class="bg-image"></div>
    <div class="overlay"></div>

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-10 col-md-6 text-center content-box">
            <img src="{{ asset('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="Pedro Orata Logo" class="logo"  data-aos="zoom-in">
            <h1 data-aos="fade-down" data-aos-delay="200" >VoteEase</h1>
            <p data-aos="fade-up" data-aos-delay="400">
                Automated Student Council Voting System<br>
                for Pedro T. Orata National High School</p>
            <div class="mt-4" data-aos="fade-up" data-aos-delay="600">
                <a href="{{ route('student.login') }}" class="btn btn-primary btn-custom my-2 my-md-0 mx-2">Student Login</a>
                <a href="{{ route('admin.login') }}" class="btn btn-danger btn-custom my-2 my-md-0 mx-2">Admin Login</a>
            </div>
        </div>
    </div>

    <div class="footer">
        &copy; 2025 VoteEase. All rights reserved.
        <a href="#" id="teamLink" class="team-link">Project & Team</a>
    </div>

<!-- MODAL -->
<div id="teamModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h3 class="fw-bold">Project Overview</h3>
    <li><hr class="dropdown-divider"></li>
    <p class="text-dark fs-6">
      This Automated Election System is a <strong>school project</strong> developed by 3rd-year IT students, as part of the <strong>requirements for Information Management 2 and Advanced Web Development</strong>. The platform allows administrators to manage elections, schedule voting, and track results in real-time, while voters can cast their votes securely and easily. Designed for clarity and efficiency, it ensures a smooth and transparent voting experience for all users.
    </p>
    <li><hr class="dropdown-divider"></li>
    <h4 class="fw-semibold">Team Members</h4>
    <ul class="developer-list">
      <li><strong>Refugia, Alyssa Shane A.</strong> – Team Leader</li>
      <li><strong>Obra, Mark Joemarie B.</strong> – Programmer</li>
      <li><strong>Serafica, Bea A.</strong> – Designer</li>
      <li><strong>Nitura, John Paul</strong> – Tester</li>
      <li><strong>Callos, Carl Vincent</strong> – Documenter</li>
    </ul>
  </div>
</div>



    <script>
        // Get elements
        const modal = document.getElementById("teamModal");
        const link = document.getElementById("teamLink");
        const closeBtn = document.querySelector(".modal .close");

        // Open modal on link click
        link.addEventListener("click", function(e){
        e.preventDefault();
        modal.style.display = "block";
        });

        // Close modal on X click
        closeBtn.addEventListener("click", function(){
        modal.style.display = "none";
        });

        // Close modal when clicking outside content
        window.addEventListener("click", function(e){
        if (e.target == modal) {
            modal.style.display = "none";
        }
        });
    </script>

    <!-- AOS CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<!-- AOS JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true
    });
</script>

</body>
</html>
