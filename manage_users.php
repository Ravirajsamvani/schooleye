<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      transition: transform 0.3s;
      overflow: hidden;
    }
    .card:hover {
      transform: translateY(-10px);
    }
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
    }
    .staff-card::before {
      background: linear-gradient(90deg, #667eea, #764ba2);
    }
    .student-card::before {
      background: linear-gradient(90deg, #f093fb, #f5576c);
    }
    .icon-box {
      width: 70px;
      height: 70px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 2rem;
      color: white;
    }
    .staff-icon {
      background: linear-gradient(135deg, #667eea, #764ba2);
    }
    .student-icon {
      background: linear-gradient(135deg, #f093fb, #f5576c);
    }
    .btn-gradient-staff {
      background: linear-gradient(135deg, #667eea, #764ba2);
      border: none;
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s;
    }
    .btn-gradient-student {
      background: linear-gradient(135deg, #f093fb, #f5576c);
      border: none;
      color: white;
      padding: 12px 20px;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s;
    }
    .btn-outline-staff {
      border: 2px solid transparent;
      background: linear-gradient(white, white) padding-box,
                  linear-gradient(135deg, #667eea, #764ba2) border-box;
      color: #667eea;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s;
    }
    .btn-outline-student {
      border: 2px solid transparent;
      background: linear-gradient(white, white) padding-box,
                  linear-gradient(135deg, #f093fb, #f5576c) border-box;
      color: #f5576c;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: 600;
      transition: all 0.3s;
    }
    .btn-gradient-staff:hover, .btn-gradient-student:hover {
      transform: scale(1.05);
      color: white;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .btn-outline-staff:hover {
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: white;
      transform: scale(1.05);
    }
    .btn-outline-student:hover {
      background: linear-gradient(135deg, #f093fb, #f5576c);
      color: white;
      transform: scale(1.05);
    }
    /* Back Button Style */
    .back-button {
      position: absolute;
      top: 20px;
      left: 20px;
      background: white;
      color: #333;
      border: none;
      border-radius: 8px;
      padding: 8px 15px;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      transition: all 0.3s;
    }
    .back-button:hover {
      background: #f0f0f0;
      transform: scale(1.05);
    }
  </style>
</head>
<body>
  <button class="back-button" onclick="window.history.back()">
    <i class="bi bi-arrow-left"></i> Back
  </button>

  <div class="container">
    <h1 class="text-white text-center mb-5">USER MANAGEMENT SYSTEM</h1>
    
    <div class="row g-4 justify-content-center">
      <!-- Staff Card -->
      <div class="col-md-5">
        <div class="card staff-card p-4 text-center position-relative">
          <div class="icon-box staff-icon">
            <i class="bi bi-person-badge"></i>
          </div>
          <h3 class="mb-3">Staff Management</h3>
          <p class="text-muted mb-4">Register and manage teachers, administrators, and support staff</p>
          <ul class="list-unstyled text-start mb-4">
            <li><i class="bi bi-check-circle text-primary"></i> Teachers</li>
            <li><i class="bi bi-check-circle text-primary"></i> Administrators</li>
            <li><i class="bi bi-check-circle text-primary"></i> Support Staff</li>
          </ul>
          <div class="d-grid gap-2">
            <a href="staff_registration.php" class="btn btn-gradient-staff">
              <i class="bi bi-plus-circle"></i> Add Staff
            </a>
            <a href="view_staff.php" class="btn btn-outline-staff">
              <i class="bi bi-eye"></i> View Staff
            </a>
          </div>
        </div>
      </div>

      <!-- Student Card -->
      <div class="col-md-5">
        <div class="card student-card p-4 text-center position-relative">
          <div class="icon-box student-icon">
            <i class="bi bi-mortarboard"></i>
          </div>
          <h3 class="mb-3">Student Management</h3>
          <p class="text-muted mb-4">Enroll new students and manage academic profiles</p>
          <ul class="list-unstyled text-start mb-4">
            <li><i class="bi bi-check-circle text-danger"></i> New Enrollment</li>
            <li><i class="bi bi-check-circle text-danger"></i> Class Assignment</li>
            <li><i class="bi bi-check-circle text-danger"></i> Academic Records</li>
          </ul>
          <div class="d-grid gap-2">
            <a href="student_registration.php" class="btn btn-gradient-student">
              <i class="bi bi-plus-circle"></i> Add Student
            </a>
            <a href="view_students.php" class="btn btn-outline-student">
              <i class="bi bi-eye"></i> View Students
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
