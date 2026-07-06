<?php
include "database.php";
$result = mysqli_query($db, "SELECT * FROM staff ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
  <title>View Staff</title>
  <style>
    body { font-family: Arial; background: #f0f0f0; padding: 20px; color: white; }
    .container { background: white; color: black; padding: 20px; border-radius: 15px; margin: 0 auto; max-width: 1000px; }
    table { width: 100%; border-collapse: collapse; margin: 20px 0; }
    th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    th { background: #0D5EA6; color: white; }
    tr:hover { background: #f5f5f5; }
    .btn { padding: 10px 20px; background: #0D5EA6; color: white; text-decoration: none; border-radius: 5px; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Staff List</h1>
    <a onclick="history.back()" class="btn">← Back</a>
    
    <?php if (mysqli_num_rows($result) > 0): ?>
      <table>
        <tr>
          <th>Name</th>
          <th>Qualification</th>
          <th>Post</th>
          <th>Salary</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['Qualification']) ?></td>
            <td><?= htmlspecialchars($row['post']) ?></td>
            <td>₹<?= number_format($row['salary']) ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p>No staff found. <a href="staff_registration.php">Add staff</a></p>
    <?php endif; ?>
  </div>
</body>
</html>