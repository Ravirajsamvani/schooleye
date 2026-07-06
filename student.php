<?php 
include "database.php"; 
session_start();  

if(isset($_POST["login"])){  
  $sql = "select * from student where name='{$_POST["studentname"]}' and password='{$_POST["password"]}'"; 
  $res = $db->query($sql);  

  if($res->num_rows > 0){  
    $ro = $res->fetch_assoc(); 
    $_SESSION["id"] = $ro["id"]; 
    $_SESSION["name"] = $ro["name"]; 
    echo "<script>window.open('student_home.php','_self');</script>";  
  } else {  
    echo "<script>alert('Invalid Username or Password');</script>";  
  }  
}  

if(isset($_GET["mes"])) {   
  echo "<div class='error'>{$_GET["mes"]}</div>";  
}

?>  

<!DOCTYPE html>
<html lang="en">
<head>  
  <meta charset="UTF-8">  
  <meta name="viewport" content="width=device-width, initial-scale=1">  
  <title>Student Login</title>  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">  
  <style>    
    body {      
      background: #f5f9ff;      
      display: flex;      
      align-items: center;      
      justify-content: center;      
      height: 100vh;    
    }    
    .login-box {      
      background: #fff;      
      padding: 30px;      
      border-radius: 15px;      
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);      
      width: 100%;      
      max-width: 400px;    
    }    
    .login-box h2 {      
      margin-bottom: 25px;      
      font-weight: 600;      
      color: #333;    
    }  
  </style>
</head>
<body>       

<div class="login-box">  
  <h2 class="text-center">Student Login</h2>  
  <form action="#" method="post">  
    <div class="mb-3">  
      <label for="studentname" class="form-label">Student Name</label>  
      <input type="text" class="form-control" id="studentID" name="studentname" required>  
    </div>  
    <div class="mb-3">  
      <label for="studentPassword" class="form-label">Password</label>  
      <input type="password" class="form-control" id="studentPassword" name="password" required>  
    </div>  
    <div class="d-grid gap-2">  
      <button type="submit" name="login" class="btn btn-primary">Login</button>  
      <a href="index.html" class="btn btn-secondary">Back</a>  
    </div>  
 
  </form>  
</div>  

</body>
</html>
