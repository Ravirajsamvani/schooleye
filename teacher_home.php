<?php 
  session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Portal</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: #f0f2f5;
      color: #333;
    }

    header {
      background: linear-gradient(135deg, #1abc9c, #16a085);
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
      position: relative;
    }

    header h1 {
      font-size: 22px;
      font-weight: 600;
    }

    nav {
      display: flex;
      align-items: center;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin-left: 25px;
      font-size: 15px;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover {
      color: #f1c40f;
    }

    /* Hamburger menu */
    .menu-toggle {
      display: none;
      font-size: 24px;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      nav {
        display: none;
        flex-direction: column;
        background: #16a085;
        position: absolute;
        top: 60px;
        right: 0;
        width: 200px;
        padding: 15px;
        border-radius: 0 0 10px 10px;
      }

      nav a {
        margin: 12px 0;
      }

      .menu-toggle {
        display: block;
      }

      nav.active {
        display: flex;
      }
    }

    .container {
      padding: 40px;
    }

    /* Full width welcome card */
    .welcome-card {
      background: white;
      padding: 40px 25px;
      border-radius: 15px;
      text-align: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }

    .welcome-card i {
      font-size: 60px;
      color: #1abc9c;
      margin-bottom: 15px;
    }

    .welcome-card h2 {
      font-size: 28px;
      margin-bottom: 10px;
      color: #2c3e50;
    }

    .welcome-card p {
      font-size: 16px;
      color: #555;
      margin-bottom: 20px;
    }

    .btn {
      display: inline-block;
      background: #1abc9c;
      color: white;
      padding: 10px 18px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }

    .btn:hover {
      background: #16a085;
    }

    /* Grid for other cards */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      margin-bottom: 30px;
    }

    .card {
      background: white;
      padding: 25px;
      border-radius: 15px;
      text-align: center;
      transition: 0.3s;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .card i {
      font-size: 40px;
      color: #1abc9c;
      margin-bottom: 15px;
    }

    .card h2 {
      font-size: 20px;
      margin-bottom: 10px;
      color: #2c3e50;
    }

    .card p {
      font-size: 14px;
      color: #555;
      margin-bottom: 20px;
    }

    footer {
      text-align: center;
      padding: 18px;
      background: #2c3e50;
      color: white;
      margin-top: 30px;
      font-size: 14px;
    }
  </style>
</head>
<body>

  <header>
    <h1><img src="./IMAGES/schleyelogo.png" alt="Logo" style="height:30px; width:auto; vertical-align:middle; margin-right:8px;"> SCHOOLEYE Teacher</h1>
    <i class="fas fa-bars menu-toggle" onclick="toggleMenu()"></i>
    <nav id="nav-links">
      <a href="#"><i class="fas fa-home"></i> Home</a>
      <a href="add_exam.php"><i class="fas fa-pen"></i> Exams</a>
      <a href="https://drive.google.com/drive/folders/1fWbSutOyawWF7ewPAb_giMsk6VsvB02j?usp=sharing"><i class="fas fa-calendar-alt"></i> Timetable</a>
      <a href="https://drive.google.com/drive/folders/1JQ7KXv3qJSMWBgymPj1ZJj-ZgxmG4BDn?usp=sharing"><i class="fas fa-book"></i> Assignments</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
  </header>

  <div class="container">

    <!-- Full width welcome card -->
    <div class="welcome-card">
      <i class="fas fa-user-circle"></i>
      <h2>Welcome, <?php echo $_SESSION["name"]; ?></h2>
      <p>Manage your classes, assignments, and students all in one place.</p>
    </div>

    <!-- First row -->
    <div class="grid">
      <div class="card">
        <i class="fas fa-pen"></i>
        <h2>Manage Exams</h2>
        <p>Edit, delete, or add new exam with details.</p>
        <a href="add_exam.php" class="btn">Go to Students</a>
      </div>

      <div class="card">
        <i class="fas fa-book"></i>
        <h2>Manage Assignments</h2>
        <p>Create, assign, and evaluate assignments quickly.</p>
        <a href="https://drive.google.com/drive/folders/1JQ7KXv3qJSMWBgymPj1ZJj-ZgxmG4BDn?usp=sharing" class="btn">Manage Assignments</a>
      </div>

      <div class="card">
        <i class="fas fa-calendar-alt"></i>
        <h2>Timetable</h2>
        <p>View and manage your teaching schedule with ease.</p>
        <a href="https://drive.google.com/drive/folders/1fWbSutOyawWF7ewPAb_giMsk6VsvB02j?usp=sharing" class="btn">View Timetable</a>
      </div>
    </div>

    <!-- Second row -->
    <div class="grid">
      <div class="card">
        <i class="fas fa-user-check"></i>
        <h2>Manage Attendance</h2>
        <p>Mark, track, and review student attendance records.</p>
        <a href="attendance.php" class="btn">Go to Attendance</a>
      </div>

      <div class="card">
        <i class="fas fa-calendar-check"></i>
        <h2>View Events</h2>
        <p>Stay updated with upcoming school events.</p>
        <a href="events_view.php" class="btn">View Events</a>
      </div>
    </div>

  </div>

  <footer>
    <p>&copy; 2025 Teacher Portal  | Designed by SchoolEye</p>
  </footer>

  <script>
    function toggleMenu() {
      document.getElementById("nav-links").classList.toggle("active");
    }
  </script>

</body>
</html>
