<?php
include "database.php";
session_start();


if (isset($_POST['submit'])) {
    $id   = $_POST['edit_id'] ?? null;
    $name = $_POST['eventname'];
    $date = $_POST['eventdate'];
    $time = $_POST['eventtime'];
    $loc  = $_POST['eventlocation'];
    $desc = $_POST['eventdescription'];

    if ($id) { // Update event
        $stmt = $db->prepare("UPDATE addevents SET event_name=?, date=?, time=?, location=?, Description=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $date, $time, $loc, $desc, $id);
        $msg = $stmt->execute() ? "Event updated!" : "Update failed!";
    } else { // Insert event
        $stmt = $db->prepare("INSERT INTO addevents (event_name, date, time, location, Description) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $name, $date, $time, $loc, $desc);
        $msg = $stmt->execute() ? "Event added!" : "Insert failed!";
    }
    echo "<script>alert('$msg'); location='add_events.php';</script>";
    exit;
}

// Delete event
if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM addevents WHERE id=?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    echo "<script>alert('Event deleted!'); location='add_events.php';</script>";
    exit;
}

// Edit
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM addevents WHERE id=?");
    $stmt->bind_param("i", $_GET['edit']);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

// Fetch all events
$events = $db->query("SELECT * FROM addevents ORDER BY date DESC, time DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manage Events</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 min-h-screen p-6">

<div class="max-w-6xl mx-auto">
  <div class="bg-white p-6 rounded-2xl shadow-lg mb-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">
      <?= $editData ? "Edit Event" : "Add Event" ?>
    </h1>
    <form method="POST" class="space-y-4">
      <input type="hidden" name="edit_id" value="<?= $editData['id'] ?? '' ?>">

      <div>
        <label class="block text-sm font-medium">Event Name</label>
        <input type="text" name="eventname" value="<?= $editData['event_name'] ?? '' ?>" required
               class="w-full px-3 py-2 border rounded-lg bg-gray-100">
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium">Date</label>
          <input type="date" name="eventdate" value="<?= $editData['date'] ?? '' ?>" required
                 class="w-full px-3 py-2 border rounded-lg bg-gray-100">
        </div>
        <div>
          <label class="block text-sm font-medium">Time</label>
          <input type="time" name="eventtime" value="<?= $editData['time'] ?? '' ?>" required
                 class="w-full px-3 py-2 border rounded-lg bg-gray-100">
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium">Location</label>
        <input type="text" name="eventlocation" value="<?= $editData['location'] ?? '' ?>" required
               class="w-full px-3 py-2 border rounded-lg bg-gray-100">
      </div>

      <div>
        <label class="block text-sm font-medium">Description</label>
        <textarea name="eventdescription" rows="3" class="w-full px-3 py-2 border rounded-lg bg-gray-100"><?= $editData['Description'] ?? '' ?></textarea>
      </div>

      <button type="submit" name="submit"
              class="w-full py-2 px-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
        <?= $editData ? "Update Event" : "Save Event" ?>
      </button>


      <a href="admin_home.php"
         class="block w-full text-center py-2 px-4 mt-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
        Go Back
      </a>
    </form>
  </div>

  <div class="bg-white p-6 rounded-2xl shadow-lg">
    <h2 class="text-xl font-bold mb-4">All Events</h2>
    <div class="overflow-x-auto">
      <table class="w-full table-auto border-collapse">
        <thead>
          <tr class="bg-gray-100 text-left">
            <th class="p-2 border">Name</th>
            <th class="p-2 border">Date</th>
            <th class="p-2 border">Time</th>
            <th class="p-2 border">Location</th>
            <th class="p-2 border">Description</th>
            <th class="p-2 border w-40 text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($events->num_rows): ?>
            <?php while ($row = $events->fetch_assoc()): ?>
              <tr class="hover:bg-gray-50 align-top">
                <td class="p-2 border"><?= htmlspecialchars($row['event_name']) ?></td>
                <td class="p-2 border"><?= htmlspecialchars($row['date']) ?></td>
                <td class="p-2 border"><?= htmlspecialchars($row['time']) ?></td>
                <td class="p-2 border"><?= htmlspecialchars($row['location']) ?></td>
                <td class="p-2 border"><?= htmlspecialchars($row['Description']) ?></td>
                <td class="p-2 border text-center">
                  <div class="flex flex-col sm:flex-row items-center justify-center gap-2">
                    <a href="?edit=<?= $row['id'] ?>"
                       class="inline-flex items-center px-3 py-1 text-sm font-medium bg-blue-500 hover:bg-blue-600 text-white rounded-lg">
                      Edit
                    </a>
                    <a href="?delete=<?= $row['id'] ?>"
                       onclick="return confirm('Delete this event?')"
                       class="inline-flex items-center px-3 py-1 text-sm font-medium bg-red-500 hover:bg-red-600 text-white rounded-lg">
                      Delete
                    </a>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="p-4 text-center text-gray-600">No events found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
            