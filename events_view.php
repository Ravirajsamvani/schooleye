<?php
include "database.php";
session_start();

// Fetch all events
$sql = "SELECT * FROM addevents ORDER BY date, time";
$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Events</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-gray-50 min-h-screen p-6">

  <div class="max-w-5xl mx-auto bg-white shadow-2xl rounded-2xl p-8">
    <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Event List</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>
      <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
          <thead class="bg-indigo-600 text-white">
            <tr>
              <th class="px-4 py-3 text-left">Event Name</th>
              <th class="px-4 py-3 text-left">Date</th>
              <th class="px-4 py-3 text-left">Time</th>
              <th class="px-4 py-3 text-left">Location</th>
              <th class="px-4 py-3 text-left">Description</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-3"><?= htmlspecialchars($row['event_name']) ?></td>
                <td class="px-4 py-3"><?= htmlspecialchars($row['date']) ?></td>
                <td class="px-4 py-3"><?= htmlspecialchars($row['time']) ?></td>
                <td class="px-4 py-3"><?= htmlspecialchars($row['location']) ?></td>
                <td class="px-4 py-3"><?= htmlspecialchars($row['Description']) ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-center text-gray-600">No events available.</p>
    <?php endif; ?>

    <div class="mt-6 text-center">
      <a onclick="history.back()"
         class="inline-block px-6 py-3 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 transition">
        Go Back
      </a>
    </div>
  </div>

</body>
</html>
