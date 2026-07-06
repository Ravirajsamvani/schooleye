<?php
include 'database.php';

$standard = $_GET['standard'];
$subject  = $_GET['subject'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = date("Y-m-d");

    if (!empty($_POST['status'])) {
        foreach ($_POST['status'] as $student_id => $status) {
            
            // check if already marked
            $check = $db->query("SELECT * FROM attendance 
                                 WHERE student_id='$student_id' 
                                 AND date='$date' 
                                 AND subject='$subject'");
            
            if ($check->num_rows == 0) {
                $sql = "INSERT INTO attendance (student_id, date, subject, status) 
                        VALUES ('$student_id', '$date', '$subject', '$status')";
                $db->query($sql);
            }
        }
        echo "<p style='color:green; text-align:center;'>Attendance Saved Successfully!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>No attendance data submitted!</p>";
    }
}

$result = $db->query("SELECT * FROM student WHERE course='$standard'");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Mark Attendance</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f9f9f9; }
    .container { width: 700px; margin: 40px auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    th { background: #4CAF50; color: white; }
    button { padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; margin-top: 15px; border-radius: 8px; }
    button:hover { background: #45a049; }
    h2 { text-align: center; }
    .back-btn { display: inline-block; padding: 10px 20px; background: #007BFF; color: white; text-decoration: none; border-radius: 8px; margin-top: 15px; }
    .back-btn:hover { background: #0056b3; }
    .btn-row { text-align: center; margin-top: 20px; }
  </style>
</head>
<body>
<div class="container">
  <h2>Mark Attendance - <?php echo $standard; ?> (<?php echo $subject; ?>)</h2>
  <form method="POST">
    <table>
      <tr>
        <th>REG_ID</th>
        <th>Name</th>
        <th>Status</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['name']; ?></td>
          <td>
            <select name="status[<?php echo $row['id']; ?>]">
              <option value="Present">Present</option>
              <option value="Absent">Absent</option>
            </select>
          </td>
        </tr>
      <?php } ?>
    </table>
    <div class="btn-row">
      <button type="submit">Save Attendance</button>
      <a href="teacher_home.php" class="back-btn">Back</a>
    </div>
  </form>
</div>
</body>
</html>
