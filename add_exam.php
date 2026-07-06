<?php
include "database.php";
session_start();


if (isset($_POST['submit'])) {
    $id        = $_POST['id'] ?? '';
    $examName  = $_POST['examName'];
    $term      = $_POST['term'];
    $examDate  = $_POST['examDate'];
    $subject   = $_POST['subject'];
    $section   = $_POST['section'];
    $className = $_POST['className'];

    if ($id) {
        // Update
        $sql = "UPDATE addexams 
                SET exam_name='$examName', term='$term', date='$examDate', subject='$subject', 
                    section='$section', class_name='$className' 
                WHERE id=$id";
    } else {
        // Insert
        $sql = "INSERT INTO addexams (exam_name, term, date, subject, section, class_name) 
                VALUES ('$examName','$term','$examDate','$subject','$section','$className')";
    }
    mysqli_query($db, $sql);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($db, "DELETE FROM addexams WHERE id=$id");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Edit - load exam data
$edit = null;
if (isset($_GET['edit'])) {
    $id   = $_GET['edit'];
    $res  = mysqli_query($db, "SELECT * FROM addexams WHERE id=$id");
    $edit = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Manage Exams</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">


<div class="bg-white p-6 rounded shadow max-w-lg mx-auto mb-6">
  <h2 class="text-xl font-bold mb-4"><?= $edit ? "Edit Exam" : "Add Exam" ?></h2>
  <form method="POST" class="space-y-3">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <input type="text" name="examName" placeholder="Exam Name" required
           value="<?= $edit['exam_name'] ?? '' ?>"
           class="w-full p-2 border rounded">

    <select name="term" required class="w-full p-2 border rounded">
      <option value="">Select Term</option>
      <option value="term-1" <?= ($edit['term'] ?? '')=='term-1'?'selected':'' ?>>Term 1</option>
      <option value="term-2" <?= ($edit['term'] ?? '')=='term-2'?'selected':'' ?>>Term 2</option>
      <option value="final"  <?= ($edit['term'] ?? '')=='final'?'selected':'' ?>>Final Exam</option>
    </select>

    <input type="date" name="examDate" required
           value="<?= $edit['date'] ?? '' ?>"
           class="w-full p-2 border rounded">

    <input type="text" name="subject" placeholder="Subject" required
           value="<?= $edit['subject'] ?? '' ?>"
           class="w-full p-2 border rounded">

    <select name="section" required class="w-full p-2 border rounded">
      <option value="">Select Section</option>
      <?php foreach (["A","B","C","D"] as $sec) { ?>
        <option value="<?= $sec ?>" <?= ($edit['section'] ?? '')==$sec?'selected':'' ?>><?= $sec ?></option>
      <?php } ?>
    </select>

    <select name="className" required class="w-full p-2 border rounded">
      <option value="">Select Class</option>
      <?php for ($i=1;$i<=12;$i++) { 
        $class=$i."_std"; ?>
        <option value="<?= $class ?>" <?= ($edit['class_name'] ?? '')==$class?'selected':'' ?>><?= $i ?> Std</option>
      <?php } ?>
    </select>

    <button type="submit" name="submit"
            class="w-full bg-indigo-600 text-white py-2 rounded">
      <?= $edit ? "Update Exam" : "Save Exam" ?>
    </button>
    <a href="teacher_home.php" 
       class="block w-full text-center mt-2 bg-gray-500 text-white py-2 rounded">Go Back</a>
  </form>
</div>

<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
  <h2 class="text-lg font-bold mb-4">All Exams</h2>
  <table class="w-full border">
    <tr class="bg-gray-200">
      <th class="p-2">Exam</th>
      <th class="p-2">Term</th>
      <th class="p-2">Date</th>
      <th class="p-2">Subject</th>
      <th class="p-2">Section</th>
      <th class="p-2">Class</th>
      <th class="p-2">Actions</th>
    </tr>
    <?php
    $res = mysqli_query($db, "SELECT * FROM addexams ORDER BY date DESC");
    while ($row = mysqli_fetch_assoc($res)) {
      echo "<tr class='border-t'>
              <td class='p-2'>{$row['exam_name']}</td>
              <td class='p-2'>{$row['term']}</td>
              <td class='p-2'>{$row['date']}</td>
              <td class='p-2'>{$row['subject']}</td>
              <td class='p-2'>{$row['section']}</td>
              <td class='p-2'>{$row['class_name']}</td>
              <td class='p-2'>
                <a href='?edit={$row['id']}' class='text-blue-600'>Edit</a> | 
                <a href='?delete={$row['id']}' onclick=\"return confirm('Delete this exam?')\" class='text-red-600'>Delete</a>
              </td>
            </tr>";
    }
    ?>
  </table>
</div>

</body>
</html>
