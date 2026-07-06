
<?php
session_start();
include "database.php"; //DB connection file

if (isset($_POST['login'])) {
    $name = $_POST['name'];
    $post = $_POST['post'];
    $password = $_POST['password'];

    // Check user with name, post and password
    $sql = "SELECT * FROM staff WHERE name='$name' AND post='$post' AND password='$password'";
    $result = mysqli_query($db, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['name'] = $row['name'];
        $_SESSION['post'] = $row['post'];

        // Redirect based on role
        if ($row['post'] == "Principal") {
            header("Location: principal_home.php");
        } elseif ($row['post'] == "Admin") {
            header("Location: admin_home.php");
        } elseif ($row['post'] == "Teacher") {
            header("Location: teacher_home.php");
        } else {
            echo "Invalid Role!";
        }
        exit();
    } else {
        echo "<script>alert('Invalid Name, Post or Password!');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Role Based Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .login-card {
      background: #fff;
      padding: 40px 30px;
      width: 380px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      animation: fadeIn 1s ease-in-out;
    }

    .login-card h2 {
      text-align: center;
      margin-bottom: 25px;
      font-size: 26px;
      color: #333;
      letter-spacing: 1px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      font-size: 14px;
      color: #444;
      margin-bottom: 6px;
      display: block;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus {
      border-color: #667eea;
      box-shadow: 0 0 6px rgba(102, 126, 234, 0.6);
      outline: none;
    }

    .btn-login, .btn-back {
      width: 100%;
      padding: 14px;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: transform 0.2s ease, background 0.3s ease;
      margin-top: 10px;
    }

    .btn-login {
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: #fff;
    }

    .btn-login:hover {
      transform: scale(1.05);
      background: linear-gradient(135deg, #5a67d8, #6b46c1);
    }

    .btn-back {
      background: #e0e0e0;
      color: #333;
    }

    .btn-back:hover {
      transform: scale(1.05);
      background: #ccc;
    }


    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h2>Role Based Login</h2>
    <form action="#" method="POST">
      <div class="form-group">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>
      </div>

      <div class="form-group">
        <label for="post">Post</label>
        <select id="post" name="post" required>
          <option value="">-- Select Post --</option>
          <option value="Principal">Principal</option>
          <option value="Admin">Admin</option>
          <option value="Teacher">Teacher</option>
        </select>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter password" required>
      </div>

      <button type="submit" name="login" class="btn-login">Login</button>
      <button type="button" class="btn-back" onclick="history.back()">Back</button>
    </form>

  </div>
</body>
</html>
