
<?php

include"database.php";
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Teacher Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f0f8ff;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .login-box {
      background-color: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 420px;
    }
    .login-box h2 {
      font-weight: bold;
      margin-bottom: 25px;
      color: #1e3a8a;
      text-align: center;
    }
  </style>
</head>
<body>
  
  <div class="login-box">
    <h2>Teacher Login</h2>
    <form action="#" method="post">
      <div class="mb-3">
        <label for="teacherID" class="form-label">Teacher ID</label>
        <input type="text" class="form-control" id="teacherID" name="teacherID" required />
      </div>
      <div class="mb-3">
        <label for="teacherPassword" class="form-label">Password</label>
        <input type="password" class="form-control" id="teacherPassword" name="password" required />
      </div>
      <div class="d-grid gap-2">
        <button type="submit" name="login" class="btn btn-success">Login</button>
      </div>
      <div class="mt-3 text-center">
        <a href="#">Forgot Password?</a>
      </div>
    </form>
  </div>
</body>
</html>
