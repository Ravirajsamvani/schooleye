<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Principal Home Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <!-- Navbar -->
  <nav class="bg-green-700 text-white px-6 py-4 flex justify-between items-center shadow-md relative">
    <!-- Logo / Title -->
    <h1 class="flex items-center text-xl md:text-2xl font-bold"> <img src="./IMAGES/schleyelogo.png" alt="Logo" 
       class="h-8 w-auto mr-2"> Schooleye - Principal </h1>
    <!-- Hamburger Button (only on mobile) -->
    <button onclick="toggleMenu()" class="md:hidden text-2xl focus:outline-none">
      ☰
    </button>

    <!-- Nav Links -->
    <ul id="navLinks" class="hidden md:flex md:space-x-6 absolute md:static top-full left-0 w-full md:w-auto bg-green-700 md:bg-transparent flex-col md:flex-row items-start md:items-center px-6 md:px-0 py-4 md:py-0 space-y-3 md:space-y-0 shadow-md md:shadow-none">
      <li><a href="#" class="hover:text-gray-200 block">Dashboard</a></li>
      <li><a href="view_staff.php" class="hover:text-gray-200 block">Teachers</a></li>
      <li><a href="view_students.php" class="hover:text-gray-200 block">Students</a></li>
      <li><a href="#" class="hover:text-gray-200 block">Reports</a></li>
      <li><a href="logout.php" class="hover:text-gray-200 block">Logout</a></li>
    </ul>
  </nav>

  <!-- Hero Section -->
  <section class="text-center py-16 bg-white shadow">
    <h2 class="text-4xl font-bold text-green-700">Welcome, <?php echo $_SESSION["name"]; ?>!</h2>
    <p class="mt-4 text-gray-600">Manage school activities, teachers, and students efficiently from your dashboard.</p>
  </section>

  <!-- Quick Actions -->
  <section class="p-10 grid grid-cols-1 md:grid-cols-3 gap-8">
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="text-xl font-semibold text-green-700">👩‍🏫 Manage Teachers</h3>
      <p class="text-gray-600 mt-2">Add, update or view teacher details.</p>
      <a href="view_staff.php" class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">View</a>
    </div>

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="text-xl font-semibold text-green-700">👨‍🎓 Manage Students</h3>
      <p class="text-gray-600 mt-2">Add, update or view student details.</p>
      <a href="view_students.php" class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">View</a>
    </div>

    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
      <h3 class="text-xl font-semibold text-green-700">📊 Reports</h3>
      <p class="text-gray-600 mt-2">View attendance, results, and activity reports.</p>
      <a href="view_attendance.php" class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">View</a>
    </div>
  </section>

  <!-- Dashboard Section -->
  <section class="p-10">
    <h2 class="text-3xl font-bold text-green-700 mb-6">📌 Dashboard Overview</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

      <!-- Attendance -->
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="text-xl font-semibold text-green-700">Upcoming Exams</h3>
        <ul class="mt-4 text-gray-600 space-y-2">
          <li>✔ 95% Overall</li>
          <li>✔ Exam Schedule</li>
          <li>✔ Important Dates</li>
        </ul>
        <a href="exams_view.php" class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">View Details</a>
      </div>

      <!-- Upcoming Events -->
      <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
        <h3 class="text-xl font-semibold text-green-700">Upcoming Events</h3>
        <ul class="mt-4 text-gray-600 space-y-2">
          <li>📌 Sports Day</li>
          <li>📌 Parent-Teacher Meeting</li>
          <li>📌 Staff Training Workshop</li>
        </ul>
        <a href="events_view.php" class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">View Events</a>
      </div>

    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-green-700 text-white text-center py-4 mt-10">
    <p>&copy; 2025 Schooleye | All Rights Reserved</p>
  </footer>

  <!-- Script for menu toggle -->
  <script>
    function toggleMenu() {
      document.getElementById("navLinks").classList.toggle("hidden");
    }
  </script>

</body>
</html>
