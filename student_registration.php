<?php 
include "database.php";
session_start();

if (isset($_POST['submit'])) {
  $name = $_POST['fullname'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $gender = $_POST['gender'];
  $dob = $_POST['dob'];
  $course = $_POST['course'];
  $address = $_POST['address'];
  $password = $_POST['password'];
  // $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

  $sql = "INSERT INTO student (name, email, phone, gender, dob, course, address, password) 
          VALUES ('$name', '$email', '$phone', '$gender', '$dob', '$course', '$address', '$password')";
  if (mysqli_query($db, $sql)) {
    echo "<script>alert('Registration successful!');</script>";
  } else {
    echo "Error: " . mysqli_error($db);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Registration Form</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }

    .registration-form {
      background: #fff;
      padding: 35px;
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      width: 420px;
      transition: transform 0.3s ease;
    }

    .registration-form:hover {
      transform: translateY(-5px);
    }

    .registration-form h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
      font-size: 24px;
    }

    .registration-form label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #444;
    }

    .registration-form input,
    .registration-form select,
    .registration-form textarea {
      display: block;
      width: 100%;
      box-sizing: border-box; 
      padding: 12px;
      margin-bottom: 18px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      outline: none;
      transition: border 0.2s ease, box-shadow 0.2s ease;
    }

    .registration-form input:focus, 
    .registration-form select:focus,
    .registration-form textarea:focus {
      border-color: #007BFF;
      box-shadow: 0 0 6px rgba(0,123,255,0.3);
    }

    .registration-form button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(90deg, #007BFF, #00C6FF);
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 17px;
      font-weight: bold;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .registration-form button:hover {
      background: linear-gradient(90deg, #0056b3, #0096c7);
      transform: scale(1.03);
    }

    .back-btn {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      background: linear-gradient(90deg, #6c757d, #495057);
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .back-btn:hover {
      background: linear-gradient(90deg, #495057, #343a40);
      transform: scale(1.03);
    }

    .registration-form textarea {
      resize: none;
      height: 70px;
    }

    @media (max-width: 480px) {
      .registration-form {
        width: 90%;
        padding: 25px;
      }
    }
  </style>
</head>
<body>

  <form class="registration-form" action="" method="POST">
    <h2>Student Registration</h2>

    <label for="fullname">Full Name</label>
    <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" placeholder="example@email.com" required>

    <label for="phone">Phone Number</label>
    <input type="tel" id="phone" name="phone" placeholder="9876543210" required>

    <label for="gender">Gender</label>
    <select id="gender" name="gender" required>
      <option value="" disabled selected>Select</option>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
      <option value="Other">Other</option>
    </select>

    <label for="dob">Date of Birth</label>
    <input type="date" id="dob" name="dob" required>

    <label for="course">Course</label>
    <select id="course" name="course" required>
      <option value="" disabled selected>Select Course</option>
      <option value="1_std">1 Std</option>
      <option value="2_std">2 Std</option>
      <option value="3_std">3 Std</option>
      <option value="4_std">4 Std</option>
      <option value="5_std">5 Std</option>
      <option value="6_std">6 Std</option>
      <option value="7_std">7 Std</option>
      <option value="8_std">8 Std</option>
      <option value="9_std">9 Std</option>
      <option value="10_std">10 Std</option>
      <option value="11_std">11 Std</option>
      <option value="12_std">12 Std</option>
    </select>

    <label for="address">Address</label>
    <textarea id="address" name="address" placeholder="Enter your address" required></textarea>

    <label>Password</label>
    <input type="password" name="password" placeholder="Create a strong password" required>

    <button type="submit" name="submit">Register</button>

    <!-- Back Button -->
    <button type="button" class="back-btn" onclick="window.history.back()">Back</button>
  </form>

</body>
</html>
