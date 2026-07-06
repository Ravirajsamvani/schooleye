<?php
include "database.php";
$result = mysqli_query($db, "SELECT * FROM student ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
  <title>View Students</title>
  <style>
    body { font-family: Arial; background: #f0f0f0; padding: 20px; }
    table { width: 100%; background: white; border-collapse: collapse; margin: 20px 0; }
    th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background: #007BFF; color: white; }
    tr:hover { background: #f5f5f5; }
    .btn { padding: 10px 20px; background: #007BFF; color: white; text-decoration: none; border-radius: 5px; }
  </style>
</head>
<body>
  <h1>Students List</h1>
  <a onclick="history.back()" class="btn">← Back</a>
  
  <?php if (mysqli_num_rows($result) > 0): ?>
    <table>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Gender</th>
        <th>Course</th>
        <th>Address</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['phone']) ?></td>
          <td><?= $row['gender'] ?></td>
          <td><?= str_replace('_', ' ', ucwords($row['course'])) ?></td>
          <td><?= htmlspecialchars($row['address']) ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>No students found. <a href="student_registration.php">Add student</a></p>
  <?php endif; ?>
</body>
</html>