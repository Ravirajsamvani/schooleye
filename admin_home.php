<?php
session_start();

// Fix undefined warning
$admin_name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #1e1e2f;
      color: #fff;
      overflow-x: hidden;
    }
    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 240px;
      height: 100%;
      background-color: #151521;
      padding-top: 60px;
      transition: all 0.3s;
    }
    .sidebar a {
      display: block;
      color: #bbb;
      padding: 12px 25px;
      text-decoration: none;
      font-size: 15px;
      transition: 0.3s;
    }
    .sidebar a:hover {
      background-color: #2b2b45;
      color: #fff;
    }
    .sidebar i {
      margin-right: 10px;
    }

    /* Topbar */
    .topbar {
      position: fixed;
      top: 0;
      left: 240px;
      right: 0;
      height: 60px;
      background-color: #222237;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.4);
    }
    .topbar .admin-name {
      font-weight: 500;
    }

    /* Main Content */
    .main-content {
      margin-left: 240px;
      padding: 90px 30px;
      background-color: #1e1e2f;
      min-height: 100vh;
    }
    .card {
      border-radius: 15px;
      background-color: #2c2c3e;
      transition: 0.3s ease;
      color: #ddd;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
    }
    .card h5 {
      color: #fff;
    }
    .btn-custom {
      background-color: #007bff;
      border: none;
      color: white;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center text-light mb-4"><img src="./IMAGES/schleyelogo.png" alt="Logo" style="height:30px; width:auto; vertical-align:middle; margin-right:8px;"></i>SCHOOLEYE</h4>
    <a href="admin_home.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    <a href="view_students.php"><i class="fa-solid fa-chart-line"></i> Reports</a>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
  </div>

  <!-- Topbar -->
  <div class="topbar">
    <h5 class="admin-name mb-0">Welcome, <?php echo htmlspecialchars($admin_name); ?> 👋</h5>
    <a href="logout.php" class="btn btn-danger btn-sm"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="container-fluid">
      <div class="text-center mb-5">
        <h2 class="mb-3 text-info">Admin Dashboard</h2>
        <p class="text-secondary">Manage your system modules efficiently from here.</p>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card text-center p-4">
            <i class="fa-solid fa-calendar-days fa-2x mb-3 text-primary"></i>
            <h5>Add Events</h5>
            <p>Edit, delete, see all upcoming or past events.</p>
            <a href="add_events.php" class="btn btn-custom">Manage</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-center p-4">
            <i class="fa-solid fa-envelope fa-2x mb-3 text-primary"></i>
            <h5>View Contact Query</h5>
            <p>Check all user queries and their details.</p>
            <a href="https://docs.google.com/spreadsheets/d/1yL6DKIWcBpTRufGjXnKOIaIigPKgGHsU5BxcXGQ8B-U/edit?usp=sharing" class="btn btn-custom">Manage</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-center p-4">
            <i class="fa-solid fa-users fa-2x mb-3 text-primary"></i>
            <h5>Manage Users</h5>
            <p>Edit, delete, or add new users.</p>
            <a href="manage_users.php" class="btn btn-custom">Manage</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-center p-4">
            <i class="fa-solid fa-chalkboard-user fa-2x mb-3 text-primary"></i>
            <h5>Manage Classes</h5>
            <p>Edit, delete, or add new Class.</p>
            <a href="manage_class.php" class="btn btn-custom">Manage</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-center p-4">
            <i class="fa-solid fa-book fa-2x mb-3 text-primary"></i>
            <h5>Manage Subjects</h5>
            <p>Edit, delete, or add new Subject.</p>
            <a href="manage_subject.php" class="btn btn-custom">Manage</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card text-center p-4">
            <i class="fa-solid fa-right-from-bracket fa-2x mb-3 text-danger"></i>
            <h5>Logout</h5>
            <p>End your admin session securely.</p>
            <a href="logout.php" class="btn btn-danger">Logout</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
