<?php
include "database.php";
session_start();


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #fefefe;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-container {
      background: #ffffff;
      padding: 35px;
      border-radius: 15px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 420px;
    }
    .login-container h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: bold;
      color: #dc3545;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Admin Login</h2>

    <?php

    if(isset($_POST["login"])){

      $sql="select * from admin where aname='{$_POST["adminUsername"]}' and apass='{$_POST["adminPassword"]}' ";
      $res= $db->query($sql);
      if($res->num_rows>0)
      {

        $ro=$res->fetch_assoc();
        $_SESSION["aid"]=$ro["aid"];
        $_SESSION["aname"]=$ro["aname"];
        echo"<script>window.open('admin_home.php');</script>";

      }else{

        echo"<div class='error' style='color: red;
        text-align: center;
        margin-bottom: 15px;'>Invalid Username or Password</div>";

      }

    }

    if(isset($_GET["mes"]))
    {

      echo "<div class='error'>{$_GET["mes"]}</div>";

    }

    ?>

    <form action="#" method="post">
      <div class="mb-3">
        <label for="adminUsername" class="form-label">Username</label>
        <input type="text" class="form-control" id="adminUsername" name="adminUsername"  required  />
      </div>
      <div class="mb-3">
        <label for="adminPassword" class="form-label">Password</label>
        <input type="password" class="form-control" id="adminPassword" name="adminPassword"  required  />
      </div>
      <div class="d-grid">
        <button type="submit" name="login" class="btn btn-danger">Login</button>
      </div>
      <div class="text-center mt-3">
        <a href="#">Forgot Password?</a>
      </div>
    </form>
  </div>
</body>
</html>
