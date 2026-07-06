<?php
include 'database.php';

// Fetch distinct standards and subjects
$standards = $db->query("SELECT DISTINCT course FROM student ORDER BY course");
$subjects  = $db->query("SELECT DISTINCT subject FROM attendance ORDER BY subject");

// Handle filter
$standard = isset($_GET['standard']) ? $_GET['standard'] : '';
$subject  = isset($_GET['subject']) ? $_GET['subject'] : '';
$date     = isset($_GET['date']) ? $_GET['date'] : '';

$query = "SELECT a.date, s.id, s.name, a.subject, a.status, s.course 
          FROM attendance a 
          JOIN student s ON a.student_id = s.id 
          WHERE 1=1";

if ($standard != '') {
    $query .= " AND s.course = '$standard'";
}
if ($subject != '') {
    $query .= " AND a.subject = '$subject'";
}
if ($date != '') {
    $query .= " AND a.date = '$date'";
}

$query .= " ORDER BY a.date DESC, s.name ASC";

$result = $db->query($query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Attendance</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f9f9f9; }
    .container { width: 850px; margin: 30px auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
    h2 { text-align: center; margin-bottom: 20px; }
    form { text-align: center; margin-bottom: 20px; }
    select, input[type="date"], button { padding: 8px 12px; margin: 5px; border-radius: 6px; border: 1px solid #ccc; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    th { background: #4CAF50; color: white; }
    tr:nth-child(even) { background: #f2f2f2; }
    .back-btn { display: inline-block; padding: 10px 20px; background: #007BFF; color: white; text-decoration: none; border-radius: 8px; margin-top: 15px; }
    .back-btn:hover { background: #0056b3; }
    .btn-row { text-align: center; margin-top: 20px; }
  </style>
</head>
<body>
<div class="container">
  <h2>View Attendance</h2>

  <form method="GET">
    <label>Standard:</label>
    <select name="standard">
      <option value="">All</option>
      <?php while ($row = $standards->fetch_assoc()) { ?>
        <option value="<?php echo $row['course']; ?>" <?php if($row['course']==$standard) echo "selected"; ?>>
          <?php echo $row['course']; ?>
        </option>
      <?php } ?>
    </select>

    <label>Subject:</label>
    <select name="subject">
      <option value="">All</option>
      <?php while ($row = $subjects->fetch_assoc()) { ?>
        <option value="<?php echo $row['subject']; ?>" <?php if($row['subject']==$subject) echo "selected"; ?>>
          <?php echo $row['subject']; ?>
        </option>
      <?php } ?>
    </select>

    <label>Date:</label>
    <input type="date" name="date" value="<?php echo $date; ?>">

    <button type="submit">Filter</button>
  </form>

  <table>
    <tr>
      <th>Date</th>
      <th>Reg ID</th>
      <th>Name</th>
      <th>Standard</th>
      <th>Subject</th>
      <th>Status</th>
    </tr>
    <?php if ($result->num_rows > 0) { ?>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?php echo $row['date']; ?></td>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['course']; ?></td>
          <td><?php echo $row['subject']; ?></td>
          <td><?php echo $row['status']; ?></td>
        </tr>
      <?php } ?>
    <?php } else { ?>
      <tr><td colspan="6" style="color:red;">No records found</td></tr>
    <?php } ?>
  </table>

  <div class="btn-row">
    <a href="javascript:history.back()" class="back-btn">Back</a>
  </div>
</div>
</body>
</html>
