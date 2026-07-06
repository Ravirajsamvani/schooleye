<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Home Page</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }
    .navbar {
      background: linear-gradient(90deg, #007bff, #6610f2);
    }
    .navbar-brand, .nav-link {
      color: #fff !important;
      font-weight: 500;
      transition: color 0.3s ease;
    }
    .nav-link:hover {
      color: #ffdd57 !important;
    }
    .hero {
      background: url("https://picsum.photos/1920/600?education") center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 120px 20px;
      position: relative;
    }
    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.55);
    }
    .hero .container {
      position: relative;
      z-index: 2;
    }
    .card {
      border-radius: 15px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    footer {
      background: #343a40;
      color: #fff;
      text-align: center;
      padding: 20px 10px;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#"> <img src="./IMAGES/schleyelogo.png" 
           alt="Logo" 
           class="me-2" 
           style="height: 40px; width: auto;">SCHOOLEYE</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon bg-light rounded"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="https://drive.google.com/file/d/1HDQnB1XAsJflYa-IgVdyHps2ntLRU8_j/view?usp=drive_link">Timetable</a></li>
          <li class="nav-item"><a class="nav-link" href="course.html">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="https://drive.google.com/drive/folders/1JQ7KXv3qJSMWBgymPj1ZJj-ZgxmG4BDn?usp=drive_link">Assignments</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1 class="display-4 fw-bold">Welcome, <?php echo $_SESSION["name"] ?? "Student"; ?>!</h1>
      <p class="lead">Your personalized student dashboard</p>
      <a href="#features" class="btn btn-warning btn-lg mt-3">🚀 Explore Now</a>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="container my-5">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card shadow p-3 h-100">
          <div class="card-body text-center">
            <h5 class="card-title">My attendance</h5>
            <p class="card-text">Show the attendance records.</p>
            <a href="view_attendance.php" class="btn btn-outline-primary">View attendance.</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow p-3 h-100">
          <div class="card-body text-center">
            <h5 class="card-title">Assignments</h5>
            <p class="card-text">Check deadlines and submit assignments.</p>
            <a href="https://drive.google.com/drive/folders/1JQ7KXv3qJSMWBgymPj1ZJj-ZgxmG4BDn?usp=drive_link" class="btn btn-outline-primary">View Assignments</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow p-3 h-100">
          <div class="card-body text-center">
            <h5 class="card-title">Lecture Timetable</h5>
            <p class="card-text">Track your lectures and schedule.</p>
            <a href="https://drive.google.com/file/d/1HDQnB1XAsJflYa-IgVdyHps2ntLRU8_j/view?usp=drive_link" class="btn btn-outline-primary">View Timetable</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Second Row -->
    <div class="row g-4 mt-1">
      <div class="col-md-6">
        <div class="card shadow p-3 h-100">
          <div class="card-body text-center">
            <h5 class="card-title">Events</h5>
            <p class="card-text">Stay updated with upcoming school events.</p>
            <a href="events_view.php" class="btn btn-outline-success">View Events</a>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card shadow p-3 h-100">
          <div class="card-body text-center">
            <h5 class="card-title">Exams</h5>
            <p class="card-text">Check your exam schedule and results.</p>
            <a href="exams_view.php" class="btn btn-outline-danger">View Exam</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p class="mb-0">© 2025 <strong>SCHOOLEYE</strong> | Designed with ❤️ for Students</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
