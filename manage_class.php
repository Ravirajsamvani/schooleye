<?php 
include "database.php";
session_start();

// Handle Insert
if (isset($_POST["submit"])) {
    $cname = $_POST["cname"];
    $csection = $_POST["csection"];

    $sq = "INSERT INTO class (cname, csection) VALUES ('$cname', '$csection')";
    if ($db->query($sq)) {
        $successMsg = "Insert Success!";
    } else {
        $errorMsg = "Insert Failed!";
    }
}

// Handle Delete
if (isset($_GET['delete_cname']) && isset($_GET['delete_csection'])) {
  $cname = $db->real_escape_string($_GET['delete_cname']);
  $csection = $db->real_escape_string($_GET['delete_csection']);
  $db->query("DELETE FROM class WHERE cname='$cname' AND csection='$csection'");
  header("Location: " . $_SERVER['PHP_SELF']);
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Class Registration Form</title>
<style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f4f7;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
    }
    .class-form, .class-table {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 12px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      width: 400px;
    }
    .class-form h2, .class-table h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    select {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #007BFF;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background: #0056b3;
    }

    .back-btn {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      background: #6c757d;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }
    .back-btn:hover {
      background: #495057;
    }

    .success, .error {
      text-align: center;
      padding: 10px;
      margin: 10px 0;
      border-radius: 6px;
      font-weight: bold;
    }
    .success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }
    .error {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 8px;
      border: 1px solid #ccc;
      text-align: center;
    }
    th {
      background-color: #007BFF;
      color: white;
    }
    a.delete-btn {
      color: white;
      background-color: red;
      padding: 5px 8px;
      border-radius: 4px;
      text-decoration: none;
    }
    a.delete-btn:hover {
      background-color: darkred;
    }
</style>
</head>
<body>

<form class="class-form" method="POST">
    <h2>Register Class</h2>

    <label for="class_name">Class Name (Std)</label>
    <select id="class_name" name="cname" required>
        <option value="" disabled selected>Select Class</option>
        <?php 
        for ($i = 1; $i <= 12; $i++) {
            echo "<option value='Std $i'>Std $i</option>";
        }
        ?>
    </select>

    <label for="section">Section</label>
    <select id="section" name="csection" required>
        <option value="" disabled selected>Select Section</option>
        <?php
        foreach (['A', 'B', 'C', 'D'] as $sec) {
            echo "<option value='$sec'>$sec</option>";
        }
        ?>
    </select>

    <button type="submit" name="submit">Register</button>
    <button type="button" class="back-btn" onclick="window.history.back()">Back</button>
</form>

<?php 
// Success / Error message display inside body
if (!empty($successMsg)) echo "<div class='success'>$successMsg</div>";
if (!empty($errorMsg)) echo "<div class='error'>$errorMsg</div>";
?>

<div class="class-table">
    <h2>View Classes</h2>
    <table>
        <tr>
            <th>Sr. No.</th>
            <th>Class</th>
            <th>Section</th>
            <th>Action</th>
        </tr>
        <?php 
        $result = $db->query("SELECT * FROM class ORDER BY cname ASC, csection ASC");
        if ($result->num_rows > 0) {
            $sr = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$sr}</td>
                        <td>{$row['cname']}</td>
                        <td>{$row['csection']}</td>
                        <td><a class='delete-btn' href='?delete_cname={$row['cname']}&delete_csection={$row['csection']}' 
                        onclick='return confirm(\"Are you sure to delete?\")'>Delete</a></td>
                      </tr>";
                $sr++;
            }
        } else {
            echo "<tr><td colspan='4'>No classes found</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
