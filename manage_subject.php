<?php  
include "database.php";
session_start();

// Handle Insert
if (isset($_POST["submit"])) {
    $sname = $_POST["sname"];

    $sq = "INSERT INTO subject (sname) VALUES ('$sname')";
    if ($db->query($sq)) {
        $successMsg = "Subject Inserted Successfully!";
    } else {
        $errorMsg = "Insert Failed!";
    }
}

// Handle Delete
if (isset($_GET['delete_subject'])) {
    $subject_name = $db->real_escape_string($_GET['delete_subject']);
    $db->query("DELETE FROM subject WHERE sname='$subject_name'");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Subject Management</title>
<style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f4f7;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
    }
    .subject-form, .subject-table {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 12px rgba(0,0,0,0.1);
      margin-bottom: 20px;
      width: 400px;
    }
    .subject-form h2, .subject-table h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    input[type="text"] {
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
      background: #6c757d;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }
    .back-btn:hover {
      background: #5a6268;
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

<form class="subject-form" method="POST">
    <h2>Add Subject</h2>
    <label for="sname">Subject Name</label>
    <input type="text" id="subject_name" name="sname" placeholder="Enter subject" required>
    <button type="submit" name="submit">Add Subject</button>
    <button type="button" class="back-btn" onclick="window.history.back()">Back</button>
</form>

<?php 
// Show success/error messages inside the page
if (!empty($successMsg)) echo "<div class='success'>$successMsg</div>"; 
if (!empty($errorMsg)) echo "<div class='error'>$errorMsg</div>"; 
?>

<div class="subject-table">
    <h2>View Subjects</h2>
    <table>
        <tr>
            <th>Sr. No.</th>
            <th>Subject Name</th>
            <th>Action</th>
        </tr>
        <?php
        $result = $db->query("SELECT * FROM subject ORDER BY sname ASC");
        if ($result->num_rows > 0) {
            $sr = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$sr}</td>
                        <td>{$row['sname']}</td>
                        <td><a class='delete-btn' href='?delete_subject={$row['sname']}'
                        onclick='return confirm(\"Are you sure to delete this subject?\")'>Delete</a></td>
                      </tr>";
                $sr++;
            }
        } else {
            echo "<tr><td colspan='3'>No subjects found</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
