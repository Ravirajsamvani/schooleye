
<?php
include "database.php";

// Fetch recent events
$eventsQuery = "
  SELECT event_name AS title, date AS date, description AS details, 'event' AS type 
  FROM addevents 
  ORDER BY date DESC LIMIT 3";

// Fetch recent exams
$examQuery = "
  SELECT exam_name AS title, date AS date, term AS details, 'exam' AS type 
  FROM addexams 
  ORDER BY date DESC LIMIT 3";

$eventsResult = $db->query($eventsQuery);
$examResult   = $db->query($examQuery);

// Combine both results
$notifications = [];
foreach ([$eventsResult, $examResult] as $result) {
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $notifications[] = $row;
        }
    }
}

// Sort all notifications by date (latest first)
usort($notifications, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));

// Count total notifications
$count = count($notifications);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Monitoring System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2c3e50',
                        secondary: '#f39c12',
                        accent: '#3498db',
                        success: '#27ae60',
                        danger: '#e74c3c'
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'bounce-in': 'bounceIn 0.8s ease-out',
                        'float': 'float 6s ease-in-out infinite'
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' }
                        },
                        bounceIn: {
                            '0%': { transform: 'scale(0.8)', opacity: '0' },
                            '50%': { transform: 'scale(1.05)', opacity: '0.8' },
                            '100%': { transform: 'scale(1)', opacity: '1' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .progress-ring {
            transform: rotate(-90deg);
        }
        
        .progress-ring-circle {
            stroke-dasharray: 251.2;
            stroke-dashoffset: 251.2;
            transition: stroke-dashoffset 0.35s;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Header -->
    <header class="bg-primary text-white fixed w-full top-0 z-50 shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 bg-white rounded-full flex items-center justify-center animate-float">
                        <img src="./IMAGES/schleyepng.png " alt="" srcset="">

                    </div>
                    <span class="text-xl font-bold">SCHOOLEYE</span>
                </div>

                <!-- Search Bar (Desktop) -->
                <div class="hidden md:flex items-center bg-white rounded-lg overflow-hidden shadow-md">
                    <input type="text" id="search-input-desktop" placeholder="Search pages (home, gallery, analytics, reports, contact...)" class="px-4 py-2 w-96 text-gray-800 focus:outline-none">
                    <button id="search-btn-desktop" class="bg-secondary text-white px-4 py-2 hover:bg-orange-600 transition-colors">
                      <i class="fas fa-search"></i>
                    </button>
                  </div>
                  

                <!-- Desktop Navigation -->
                <nav class="hidden lg:block">
                    <ul class="flex items-center space-x-6">
                        <li><a href="#home" class="nav-link hover:text-secondary transition-colors duration-300">Home</a></li>
                        <li><a href="#gallery" class="nav-link hover:text-secondary transition-colors duration-300">Gallery</a></li>
                        <li><a href="#analytics" class="nav-link hover:text-secondary transition-colors duration-300">Analytics</a></li>
                        <li><a href="#reports" class="nav-link hover:text-secondary transition-colors duration-300">Reports</a></li>
                        <li><a href="#contact" class="nav-link hover:text-secondary transition-colors duration-300">Contact</a></li>
                        
                        <!-- Notification Bell -->
                        <li class="relative">
  <!-- Bell Icon -->
  <button id="notif-btn" class="text-xl hover:text-secondary transition-colors duration-300 relative focus:outline-none">
    <i class="fas fa-bell"></i>
    <?php if ($count > 0): ?>
      <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
        <?php echo $count; ?>
      </span>
    <?php endif; ?>
  </button>

  <!-- Dropdown -->
  <div id="notif-dropdown" class="absolute right-0 mt-2 w-80 bg-white text-gray-800 rounded-lg shadow-xl py-2 hidden z-50">
    <div class="px-4 py-2 border-b border-gray-200">
      <h3 class="font-semibold">Notifications</h3>
    </div>

    <?php if ($count == 0): ?>
      <p class="text-center text-sm text-gray-500 py-3">No notifications</p>
    <?php else: ?>
      <?php foreach ($notifications as $notif): ?>
        <div class="px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
          <div class="flex items-start space-x-3">
            <div class="<?php echo $notif['type'] == 'event' ? 'bg-blue-500' : 'bg-green-500'; ?> rounded-full p-2">
              <i class="<?php echo $notif['type'] == 'event' ? 'fas fa-calendar-alt' : 'fas fa-file-alt'; ?> text-white text-xs"></i>
            </div>
            <div>
              <p class="text-sm font-medium">
                <?php echo $notif['type'] == 'event' ? 'New Event: ' : 'New Exam: '; ?>
                <?php echo htmlspecialchars($notif['title']); ?>
              </p>
              <p class="text-xs text-gray-600">
                Date: <?php echo date('d M Y', strtotime($notif['date'])); ?>
              </p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</li>

                        <!-- Profile Dropdown -->
                        <li class="relative group">
                            <button class="flex items-center space-x-2 bg-secondary px-4 py-2 rounded-lg hover:bg-orange-600 transition-colors duration-300">
                                <div class="w-6 h-6 bg-white rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-secondary text-xs"></i>
                                </div>
                                <span>Login</span>
                                <i class="fas fa-chevron-down text-sm"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-lg shadow-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            
                                <a href="staff_login.php" class="flex items-center px-4 py-2 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-chalkboard-teacher mr-3 text-secondary"></i>
                                    Staff Portal
                                </a>
                                <a href="student.php" class="flex items-center px-4 py-2 hover:bg-gray-100 transition-colors">
                                    <i class="fas fa-user-graduate mr-3 text-primary"></i>
                                    Student Portal
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>

                <!-- Mobile Menu Toggle -->
                <button id="menu-toggle" class="lg:hidden text-2xl hover:text-secondary transition-colors">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <!-- Mobile Navigation -->
            <nav id="mobile-nav" class="lg:hidden hidden mt-4 pb-4 border-t border-gray-600">
                <div class="flex flex-col space-y-3 mt-4">
                    <!-- Mobile Search -->
                    <div class="flex md:hidden items-center bg-white rounded-lg overflow-hidden w-full shadow-md p-2">
                        <input type="text" id="search-input-mobile" placeholder="Search (home, gallery, analytics...)" class="px-4 py-2 flex-1 text-gray-800 focus:outline-none text-sm">
                        <button id="search-btn-mobile" class="bg-secondary text-white px-4 py-2 hover:bg-orange-600 transition-colors">
                          <i class="fas fa-search"></i>
                        </button>
                      </div>
                      
                    
                    <a href="#home" class="block py-2 hover:text-secondary transition-colors">Home</a>
                    <a href="#gallery" class="block py-2 hover:text-secondary transition-colors">Gallery</a>
                    <a href="#analytics" class="block py-2 hover:text-secondary transition-colors">Analytics</a>
                    <a href="#reports" class="block py-2 hover:text-secondary transition-colors">Reports</a>
                    <a href="#contact" class="block py-2 hover:text-secondary transition-colors">Contact</a>
                    
                    <div class="border-t border-gray-600 pt-3">
                        <p class="text-sm text-gray-300 mb-2">Login as:</p>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="principal.php" class="bg-secondary text-center py-2 rounded hover:bg-orange-600 transition-colors">Principal</a>
                            <a href="admin.php" class="bg-secondary text-center py-2 rounded hover:bg-orange-600 transition-colors">Admin</a> 
                            <a href="staff_login.php" class="bg-secondary text-center py-2 rounded hover:bg-orange-600 transition-colors">Staff</a>
                            <a href="student.php" class="bg-secondary text-center py-2 rounded hover:bg-orange-600 transition-colors">Student</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="pt-20 min-h-screen gradient-bg flex items-center">
        <div class="container mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-white animate-slide-up">
                    <h1 class="text-5xl lg:text-6xl font-bold leading-tight mb-6">
                        School
                        <span class="text-secondary">Monitoring</span>
                        System
                    </h1>
                    <p class="text-xl text-gray-200 mb-8 leading-relaxed">
                        Revolutionizing education management with cutting-edge technology. Track attendance, monitor performance, and enhance learning outcomes seamlessly.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#contact" ><button class="bg-secondary text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-orange-600 transition-all duration-300 transform hover:scale-105">
                            Get Started
                        </button></a>
                        <a href="https://youtu.be/fUh3g4ZfMOw?si=sGTOC-nfl3knWnEj" ><button class="glass-effect text-white px-8 py-4 rounded-lg text-lg font-semibold hover:bg-white hover:bg-opacity-20 transition-all duration-300">
                            Watch Institute
                        </button></a>
                    </div>
                </div>
                <div class="animate-bounce-in">
                    <div class="relative">
                        <div class="bg-white bg-opacity-6 backdrop-filter backdrop-blur-lg rounded-3xl p-8 shadow-2xl">
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="bg-success p-4 rounded-xl text-center">
                                    <i class="fas fa-users text-white text-3xl mb-2"></i>
                                    <p class="text-white text-sm">1,250+ Students</p>
                                </div>
                                <div class="bg-accent p-4 rounded-xl text-center">
                                    <i class="fas fa-chalkboard-teacher text-white text-3xl mb-2"></i>
                                    <p class="text-white text-sm">40+ Teachers</p>
                                </div>
                                <div class="bg-secondary p-4 rounded-xl text-center">
                                    <i class="fas fa-book text-white text-3xl mb-2"></i>
                                    <p class="text-white text-sm">20+ Subjects</p>
                                </div>
                                <div class="bg-danger p-4 rounded-xl text-center">
                                    <i class="fas fa-chart-line text-white text-3xl mb-2"></i>
                                    <p class="text-white text-sm">98% Accuracy</p>
                                </div>
                            </div>
                            <div class="text-center">
                                <h3 class="text-black text-xl font-semibold mb-2">Real-time Analytics</h3>
                                <p class="text-black-300 text-sm">Monitor your school's performance with live data</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
<!-- Gallery Section -->
<section id="gallery" class="py-20 bg-white">
  <div class="container mx-auto px-4">
    <div class="text-center mb-16 animate-fade-in">
      <h2 class="text-4xl font-bold text-primary mb-4">SCHOOL GALLERY</h2>
      <p class="text-gray-600 text-lg max-w-3xl mx-auto">
        Explore moments captured from our classrooms, events, and student activities.
      </p>
    </div>

    <!-- Image Grid -->
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="card-hover overflow-hidden rounded-xl shadow-lg">
        <img src="./IMAGES/ANNUAL DAY.jpg" alt="Gallery Image" class="w-full h-64 object-cover hover:scale-105 transition-transform duration-500">
      </div>
      <div class="card-hover overflow-hidden rounded-xl shadow-lg">
        <img src="./IMAGES/art_exhibition.png" alt="Gallery Image" class="w-full h-64 object-cover hover:scale-105 transition-transform duration-500">
      </div>
      <div class="card-hover overflow-hidden rounded-xl shadow-lg">
        <img src="./IMAGES/Science Laboratory.png" alt="Gallery Image" class="w-full h-64 object-cover hover:scale-105 transition-transform duration-500">
      </div>
      <div class="card-hover overflow-hidden rounded-xl shadow-lg">
        <img src="./IMAGES/sports.png" alt="Gallery Image" class="w-full h-64 object-cover hover:scale-105 transition-transform duration-500">
      </div>
      <div class="card-hover overflow-hidden rounded-xl shadow-lg">
        <img src="./IMAGES/smtclass.png" alt="Gallery Image" class="w-full h-64 object-cover hover:scale-105 transition-transform duration-500">
      </div>
      <div class="card-hover overflow-hidden rounded-xl shadow-lg">
        <img src="./IMAGES/schllib.png" alt="Gallery Image" class="w-full h-64 object-cover hover:scale-105 transition-transform duration-500">
      </div>
    </div>
  </div>
</section>


    <!-- Features Section -->
    <section id="analytics" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-primary mb-4">Advanced Features</h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Empower learning with smarter management tools.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-lg card-hover border">
                    <div class="bg-success bg-opacity-10 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-clock text-success text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-4">Real-time Attendance</h3>
                    <p class="text-gray-600 mb-4">Track student and teacher attendance in real-time with automated notifications and detailed reports.</p>
                    <a href="#" class="text-success font-medium hover:underline">Learn more →</a>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg card-hover border">
                    <div class="bg-accent bg-opacity-10 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-chart-bar text-accent text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-4">Performance Analytics</h3>
                    <p class="text-gray-600 mb-4">Generate comprehensive performance reports and identify areas for improvement with AI-powered insights.</p>
                    <a href="#" class="text-accent font-medium hover:underline">Learn more →</a>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg card-hover border">
                    <div class="bg-secondary bg-opacity-10 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-bell text-secondary text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-4">Smart Notifications</h3>
                    <p class="text-gray-600 mb-4">Stay updated with intelligent alerts for important events, deadlines, and academic milestones.</p>
                    <a href="#" class="text-secondary font-medium hover:underline">Learn more →</a>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg card-hover border">
                    <div class="bg-danger bg-opacity-10 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-shield-alt text-danger text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-4">Secure Data Management</h3>
                    <p class="text-gray-600 mb-4">Protect sensitive information with enterprise-grade security and compliance with educational data standards.</p>
                    <a href="#" class="text-danger font-medium hover:underline">Learn more →</a>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg card-hover border">
                    <div class="bg-purple-500 bg-opacity-10 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-purple-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-4">Mobile Accessibility</h3>
                    <p class="text-gray-600 mb-4">Access all features on-the-go with our responsive mobile interface and dedicated mobile apps.</p>
                    <a href="#" class="text-purple-500 font-medium hover:underline">Learn more →</a>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg card-hover border">
                    <div class="bg-indigo-500 bg-opacity-10 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-users text-indigo-500 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-primary mb-4">Parent Portal</h3>
                    <p class="text-gray-600 mb-4">Enable seamless communication between parents, teachers, and administrators through dedicated portals.</p>
                    <a href="#" class="text-indigo-500 font-medium hover:underline">Learn more →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Access Section -->
    <section id="reports" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-primary mb-4">Quick Access Portals</h2>
                <p class="text-gray-600 text-lg">Choose your role to access the appropriate dashboard and tools</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="group cursor-pointer">
                    <div class="bg-gradient-to-br from-green-400 to-green-600 p-8 rounded-xl text-white text-center card-hover shadow-lg">
                        <div class="bg-white bg-opacity-20 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                            <i class="fas fa-user-graduate text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-3">Student Portal</h3>
                        <p class="text-green-100 mb-4">View grades, attendance, assignments and communicate with teachers</p>
                        <a href="student.php">
                        <button class=" bg-white text-green-600 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                            Access Portal
                        </button></a>
                    </div>
                </div>

                <div class="group cursor-pointer">
                    <div class="bg-gradient-to-br from-blue-400 to-blue-600 p-8 rounded-xl text-white text-center card-hover shadow-lg">
                        <div class="bg-white bg-opacity-20 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                            <i class="fas fa-chalkboard-teacher text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-3">Teacher Dashboard</h3>
                        <p class="text-blue-100 mb-4">Manage classes, track attendance, grade assignments and create reports</p>
                        <a href="staff_login.php"><button class="bg-white text-blue-600 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                            Access Dashboard
                        </button></a>
                    </div>
                </div>

                <div class="group cursor-pointer">
                    <div class="bg-gradient-to-br from-orange-400 to-orange-600 p-8 rounded-xl text-white text-center card-hover shadow-lg">
                        <div class="bg-white bg-opacity-20 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                            <i class="fas fa-users text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-3">Principal Portal</h3>
                        <p class="text-orange-100 mb-4">Complete system administration, track attendance, View grades and analytics</p>
                        <a href="staff_login.php"><button class="bg-white text-orange-600 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                            Access Hub
                        </button></a>
                    </div>
                </div>

                <div class="group cursor-pointer">
                    <div class="bg-gradient-to-br from-purple-400 to-purple-600 p-8 rounded-xl text-white text-center card-hover shadow-lg">
                        <div class="bg-white bg-opacity-20 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                            <i class="fas fa-cog text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-3">Admin Panel</h3>
                        <p class="text-purple-100 mb-4">Complete system administration, user management and analytics</p>
                        <a href="staff_login.php"><button class="bg-white text-purple-600 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                            Admin Access
                        </button></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 gradient-bg">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Trusted by Educational Institutions</h2>
                <p class="text-gray-200 text-lg">Join thousands of schools already transforming education with our platform</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center text-white">
                    <div class="relative w-32 h-32 mx-auto mb-6">
                        <svg class="progress-ring w-32 h-32">
                            <circle class="progress-ring-circle stroke-white opacity-20" stroke-width="4" fill="transparent" r="60" cx="64" cy="64"/>
                            <circle class="progress-ring-circle stroke-secondary" stroke-width="4" fill="transparent" r="60" cx="64" cy="64" style="stroke-dashoffset: 62.8"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-3xl font-bold">500+</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Schools Connected</h3>
                    <p class="text-gray-300">Active institutions using our platform</p>
                </div>

                <div class="text-center text-white">
                    <div class="relative w-32 h-32 mx-auto mb-6">
                        <svg class="progress-ring w-32 h-32">
                            <circle class="progress-ring-circle stroke-white opacity-20" stroke-width="4" fill="transparent" r="60" cx="64" cy="64"/>
                            <circle class="progress-ring-circle stroke-success" stroke-width="4" fill="transparent" r="60" cx="64" cy="64" style="stroke-dashoffset: 37.7"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-3xl font-bold">50K+</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Active Students</h3>
                    <p class="text-gray-300">Students benefiting from our system</p>
                </div>

                <div class="text-center text-white">
                    <div class="relative w-32 h-32 mx-auto mb-6">
                        <svg class="progress-ring w-32 h-32">
                            <circle class="progress-ring-circle stroke-white opacity-20" stroke-width="4" fill="transparent" r="60" cx="64" cy="64"/>
                            <circle class="progress-ring-circle stroke-accent" stroke-width="4" fill="transparent" r="60" cx="64" cy="64" style="stroke-dashoffset: 50.2"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-3xl font-bold">98%</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Satisfaction Rate</h3>
                    <p class="text-gray-300">User satisfaction with our platform</p>
                </div>

                <div class="text-center text-white">
                    <div class="relative w-32 h-32 mx-auto mb-6">
                        <svg class="progress-ring w-32 h-32">
                            <circle class="progress-ring-circle stroke-white opacity-20" stroke-width="4" fill="transparent" r="60" cx="64" cy="64"/>
                            <circle class="progress-ring-circle stroke-danger" stroke-width="4" fill="transparent" r="60" cx="64" cy="64" style="stroke-dashoffset: 75.4"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-3xl font-bold">24/7</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Support Available</h3>
                    <p class="text-gray-300">Round-the-clock technical support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-primary mb-4">Get in Touch</h2>
                    <p class="text-gray-600 text-lg">Ready to transform your school management? Contact us today for a personalized demo.</p>
                </div>

                <div class="grid lg:grid-cols-2 gap-12">
                    <div>
                        <div class="bg-white p-8 rounded-xl shadow-lg">
                            <h3 class="text-2xl font-semibold text-primary mb-6">Send us a Message</h3>
                            <form class="space-y-6" method="post" name="School Contact queries">
                                <div class="grid md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                        <input type="text" name="First_Name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent transition-colors">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                        <input type="text" name="Last_Name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent transition-colors">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <input type="email" name="Email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Contact Role</label>
                                    <input type="text" name="Institution_Name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                    <textarea rows="4" name="Message" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-secondary focus:border-transparent transition-colors"></textarea>
                                </div>
                                <button type="submit" name="submit" class="w-full bg-secondary text-white py-3 rounded-lg font-semibold hover:bg-orange-600 transition-colors">
                                    Send Message
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <div class="bg-white p-6 rounded-xl shadow-lg">
                            <div class="flex items-center space-x-4">
                                <div class="bg-success bg-opacity-10 p-3 rounded-full">
                                    <i class="fas fa-phone text-success text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-semibold text-primary">Phone Support</h4>
                                    <p class="text-gray-600">+91 8200037753</p>
                                    <p class="text-gray-500 text-sm">Available 24/7</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-lg">
                            <div class="flex items-center space-x-4">
                                <div class="bg-accent bg-opacity-10 p-3 rounded-full">
                                    <i class="fas fa-envelope text-accent text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-semibold text-primary">Email Support</h4>
                                    <p class="text-gray-600">schooleyee@gmail.com</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-lg">
                            <div class="flex items-center space-x-4">
                                <div class="bg-secondary bg-opacity-10 p-3 rounded-full">
                                    <i class="fas fa-map-marker-alt text-secondary text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-semibold text-primary">Office Location</h4>
                                    <p class="text-gray-600">123 Education Street</p>
                                    <p class="text-gray-600">Learning City, LC 12345</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-r from-primary to-accent p-6 rounded-xl text-white">
                            <h4 class="text-xl font-semibold mb-3">Institution's Overview</h4>
                            <p class="text-blue-100 mb-4">See our platform in action with a personalized demonstration tailored to your institution's needs.</p>
                          <a href="https://youtu.be/fUh3g4ZfMOw?si=sGTOC-nfl3knWnEj">  <button class="bg-white text-primary px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                                Click Here
                            </button></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            //AKfycbzsLFug_91-rO0_n_Kdarb3UnAoo73Ku0jjghs5fLos-b7XUfeywD1O-rUK9HbSq6wW6A //Deployment ID 
            const scriptURL = 'https://script.google.com/macros/s/AKfycbzsLFug_91-rO0_n_Kdarb3UnAoo73Ku0jjghs5fLos-b7XUfeywD1O-rUK9HbSq6wW6A/exec';
            const form = document.forms['School Contact queries'];
            
            form.addEventListener('submit', e => {
              e.preventDefault();
            
              fetch(scriptURL, { method: 'POST', body: new FormData(form) })
                .then(response => alert("Thanks for Contacting us..! We will contact you soon..."))
                .catch(error => console.error('Error!', error.message));
            });
            </script>
            

    </section>

     <!-- Footer -->
     <footer class="bg-gray-900 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
                <!-- Company Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="h-12 w-12 bg-white from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                            <img src="./IMAGES/schleyepng.png" alt="">
                        </div>
                        <div>
                            <span class="text-xl font-bold">SCHOOLEYE</span>
                            <p class="text-xs text-gray-400">School Management System</p>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">Empowering education through innovative technology solutions that connect students, teachers, parents, and administrators.</p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-6">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition-colors text-sm">Home</a></li>
                        <li><a href="#gallery" class="text-gray-400 hover:text-white transition-colors text-sm">Gallery</a></li>
                        <li><a href="#features" class="text-gray-400 hover:text-white transition-colors text-sm">Features</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-white transition-colors text-sm">Contact</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div>
                    <h4 class="text-lg font-semibold mb-6">Services</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Student Management</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Teacher Portal</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Analytics & Reports</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Technical Support</a></li>
                    </ul>
                </div>

                <!-- Newsletter & Social -->
                <div>
                    <h4 class="text-lg font-semibold mb-6">Stay Connected</h4>
                    <div class="mb-6">
                        <div class="flex">
                            <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 bg-gray-800 text-white rounded-l-xl focus:outline-none focus:ring-2 focus:ring-blue-500 border-r-0">
                            <button class="bg-gradient-to-r from-blue-500 to-purple-600 px-6 py-3 rounded-r-xl hover:from-blue-600 hover:to-purple-700 transition-all">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-blue-500 transition-all">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-blue-400 transition-all">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-pink-500 transition-all">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 hover:text-white hover:bg-red-500 transition-all">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-center items-center">
                <p class="text-gray-400 text-sm mb-4 md:mb-0">&copy; 2025 SCHOOLEYE. All rights reserved| Terms of Service Privacy Policy Cookie Policy</p>
            </div>
        </div>
    </footer>

    <script>


// Page Section Mapping
const sections = {
  "home": "#home",
  "gallery": "#gallery",
  "analytics": "#analytics",
  "reports": "#reports",
  "contact": "#contact",
  "about": "#about"
};

// Common search function
function handleSearch(inputId) {
  const input = document.getElementById(inputId);
  const searchText = input.value.trim().toLowerCase();

  if (sections[searchText]) {
    document.querySelector(sections[searchText]).scrollIntoView({ behavior: "smooth" });
  } else {
    alert("Section not found! Try searching: home, gallery, analytics, reports, or contact.");
  }
}

// Assign event listeners to both Desktop + Mobile
document.getElementById('search-btn-desktop').addEventListener('click', () => handleSearch('search-input-desktop'));
document.getElementById('search-btn-mobile').addEventListener('click', () => handleSearch('search-input-mobile'));

// Allow pressing Enter on both search bars
['search-input-desktop', 'search-input-mobile'].forEach(id => {
  const input = document.getElementById(id);
  input.addEventListener('keypress', e => {
    if (e.key === 'Enter') handleSearch(id);
  });
});



        // Mobile menu toggle
        const menuToggle = document.getElementById('menu-toggle');
        const mobileNav = document.getElementById('mobile-nav');
        
        menuToggle.addEventListener('click', () => {
            mobileNav.classList.toggle('hidden');
        });

          // Simple dropdown toggle
  const notifBtn = document.getElementById("notif-btn");
  const notifDropdown = document.getElementById("notif-dropdown");

  notifBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    notifDropdown.classList.toggle("hidden");
  });

  document.addEventListener("click", (e) => {
    if (!notifDropdown.contains(e.target) && !notifBtn.contains(e.target)) {
      notifDropdown.classList.add("hidden");
    }
  });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu after navigation
                    mobileNav.classList.add('hidden');
                }
            });
        });

        // Search functionality
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    // Implement search functionality here
                    console.log('Searching for:', this.value);
                }
            });
        }

        // Animate progress rings on scroll
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const progressRings = entry.target.querySelectorAll('.progress-ring-circle');
                    progressRings.forEach((ring, index) => {
                        const strokeDasharray = ring.style.strokeDasharray || ring.getAttribute('stroke-dasharray');
                        const strokeDashoffset = ring.style.strokeDashoffset || ring.getAttribute('stroke-dashoffset');
                        
                        // Reset animation
                        ring.style.strokeDashoffset = strokeDasharray;
                        
                        // Trigger animation
                        setTimeout(() => {
                            ring.style.strokeDashoffset = strokeDashoffset;
                        }, index * 200);
                    });
                }
            });
        }, observerOptions);

        // Observe statistics section
        const statsSection = document.querySelector('.gradient-bg');
        if (statsSection) {
            observer.observe(statsSection);
        }

        // Add scroll effect to navigation
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.classList.add('bg-opacity-95', 'backdrop-blur-md');
            } else {
                header.classList.remove('bg-opacity-95', 'backdrop-blur-md');
            }
        });

        // Card click handlers for portal access
        document.querySelectorAll('.group.cursor-pointer').forEach(card => {
            card.addEventListener('click', function() {
                const portalType = this.querySelector('h3').textContent;
                console.log(`Accessing ${portalType}...`);
                // Add navigation logic here
            });
        });

        // Form submission handler
        const contactForm = document.querySelector('form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                // Add form submission logic here
                alert('Thank you for your message! We will get back to you soon.');
            });
        }

        // Newsletter subscription
        const newsletterForm = document.querySelector('footer .flex:last-child');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = this.querySelector('input[type="email"]').value;
                if (email) {
                    alert('Thank you for subscribing!');
                    this.querySelector('input[type="email"]').value = '';
                }
            });
        }
    </script>
</body>
</html>