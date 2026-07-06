<?php
session_start();
include 'database.php';  

if (!$db) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Select Attendance</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f9; }
    .container { width: 500px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
    h2 { text-align: center; }
    select, button { width: 100%; padding: 10px; margin: 10px 0; border-radius: 8px; }
    button { background: #4CAF50; color: #fff; border: none; cursor: pointer; }
    button:hover { background: #45a049; }
  </style>
</head>
<body>
<div class="container">
  <h2>Take Attendance</h2>
  <form method="GET" action="mark_attendance.php">

    <label for="standard">Select Class:</label>
    <select name="standard" required>
      <option value="">-- Select Class --</option>
      <?php
        $sqlClass = "SELECT cname FROM class";  
        $resultClass = mysqli_query($db, $sqlClass);

        if ($resultClass && mysqli_num_rows($resultClass) > 0) {
          while ($row = mysqli_fetch_assoc($resultClass)) {
            echo "<option value='".$row['cname']."'>".$row['cname']."</option>";
          }
        } else {
          echo "<option value=''>⚠ No classes found in DB</option>";
        }
      ?>
    </select>

    <label for="subject">Select Subject:</label>
    <select name="subject" required>
      <option value="">-- Select Subject --</option>
      <?php
        $sqlSubject = "SELECT sname FROM subject"; 
        $resultSubject = mysqli_query($db, $sqlSubject);

        if ($resultSubject && mysqli_num_rows($resultSubject) > 0) {
          while ($row = mysqli_fetch_assoc($resultSubject)) {
            echo "<option value='".$row['sname']."'>".$row['sname']."</option>";
          }
        } else {
          echo "<option value=''>⚠ No subjects found in DB</option>";
        }
      ?>
    </select>

    <button type="submit">Proceed</button>
  </form>
</div>
</body>
</html>
