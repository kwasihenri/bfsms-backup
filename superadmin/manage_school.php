<?php include("../assets/noSessionRedirect.php"); ?>
<?php include("./verifyRoleRedirect.php"); ?>
<?php

$school_id = (int) $_GET['id'];

// Fetch school info
$result = mysqli_query($conn, "SELECT * FROM schools WHERE id = $school_id");
$school = mysqli_fetch_assoc($result);

if (!$school) {
    echo "School not found!";
    exit;
}

// Optional: set a session "viewing_school"
$_SESSION['viewing_school'] = $school_id;

// Get statistics for this school
$students_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM students WHERE school_id = $school_id");
$total_students = mysqli_fetch_assoc($students_query)['count'];

$teachers_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM teachers WHERE school_id = $school_id");
$total_teachers = mysqli_fetch_assoc($teachers_query)['count'];

$classes_query = mysqli_query($conn, "SELECT COUNT(DISTINCT class) as count FROM students WHERE school_id = $school_id");
$total_classes = mysqli_fetch_assoc($classes_query)['count'];

$notices_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM notice WHERE school_id = $school_id");
$total_notices = mysqli_fetch_assoc($notices_query)['count'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage <?php echo htmlspecialchars($school['name']); ?> - Super Admin</title>
  
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="../images/bright-future-logo.png">
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary: #6366f1;
      --primary-dark: #4f46e5;
      --secondary: #8b5cf6;
      --success: #10b981;
      --danger: #ef4444;
      --warning: #f59e0b;
      --info: #3b82f6;
      --dark: #1e293b;
      --light: #f8fafc;
      --gray: #64748b;
      --border: #e2e8f0;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      color: var(--dark);
      padding: 30px;
    }

    .container {
      max-width: 1400px;
      margin: 0 auto;
    }

    /* Header Card */
    .header-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
    }

    .header-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .school-info {
      flex: 1;
    }

    .back-btn {
      background: var(--gray);
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 15px;
      transition: all 0.3s ease;
    }

    .back-btn:hover {
      background: var(--dark);
      transform: translateX(-3px);
    }

    .school-title {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 20px;
    }

    .school-logo-large {
      width: 80px;
      height: 80px;
      border-radius: 16px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 700;
      font-size: 32px;
      box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
    }

    .school-title h1 {
      font-size: 32px;
      font-weight: 800;
      color: var(--dark);
      margin-bottom: 5px;
    }

    .school-id-badge {
      display: inline-block; 
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .school-details {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 2px solid var(--border);
    }

    .detail-item {
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--gray);
      font-size: 14px;
    }

    .detail-item i {
      color: var(--primary);
      width: 20px;
      font-size: 16px;
    }

    .detail-item strong {
      color: var(--dark);
      font-weight: 600;
    }

    .exit-btn {
      background: linear-gradient(135deg, var(--danger), #dc2626);
      color: white;
      padding: 12px 24px;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
    }

    .exit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
    }

    /* Statistics Grid */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      display: flex;
      align-items: center;
      gap: 20px;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
      width: 60px;
      height: 60px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: white;
    }

    .stat-icon.students {
      background: linear-gradient(135deg, #10b981, #059669);
    }

    .stat-icon.teachers {
      background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .stat-icon.classes {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    .stat-icon.notices {
      background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    }

    .stat-info h3 {
      font-size: 32px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 5px;
    }

    .stat-info p {
      font-size: 14px;
      color: var(--gray);
      font-weight: 500;
    }

    /* Management Grid */
    .management-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .management-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      text-decoration: none;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 15px;
      border: 2px solid transparent;
    }

    .management-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
      border-color: var(--primary);
    }

    .management-icon {
      width: 80px;
      height: 80px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      color: white;
      margin-bottom: 10px;
    }

    .management-card:nth-child(1) .management-icon {
      background: linear-gradient(135deg, #10b981, #059669);
      box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }

    .management-card:nth-child(2) .management-icon {
      background: linear-gradient(135deg, #f59e0b, #d97706);
      box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
    }

    .management-card:nth-child(3) .management-icon {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
      box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    }

    .management-card:nth-child(4) .management-icon {
      background: linear-gradient(135deg, #ec4899, #db2777);
      box-shadow: 0 8px 20px rgba(236, 72, 153, 0.3);
    }

    .management-card:nth-child(5) .management-icon {
      background: linear-gradient(135deg, #8b5cf6, #7c3aed);
      box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
    }

    .management-card:nth-child(6) .management-icon {
      background: linear-gradient(135deg, #06b6d4, #0891b2);
      box-shadow: 0 8px 20px rgba(6, 182, 212, 0.3);
    }

    .management-card h3 {
      font-size: 20px;
      font-weight: 700;
      color: var(--dark);
      margin: 0;
    }

    .management-card p {
      font-size: 14px;
      color: var(--gray);
      margin: 0;
      line-height: 1.5;
    }

    .management-card .arrow {
      margin-top: auto;
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: var(--light);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary);
      font-size: 18px;
      transition: all 0.3s ease;
    }

    .management-card:hover .arrow {
      background: var(--primary);
      color: white;
      transform: translateX(5px);
    }

    /* Info Box */
    .info-box {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 20px 25px;
      border-radius: 14px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      display: flex;
      align-items: center;
      gap: 15px;
      border-left: 4px solid var(--info);
    }

    .info-box i {
      font-size: 24px;
      color: var(--info);
    }

    .info-box p {
      margin: 0;
      color: var(--gray);
      font-size: 14px;
      line-height: 1.6;
    }

    .info-box code {
      background: var(--light);
      padding: 2px 8px;
      border-radius: 4px;
      font-weight: 600;
      color: var(--primary);
      font-family: 'Courier New', monospace;
    }

    /* Responsive */
    @media (max-width: 768px) {
      body {
        padding: 15px;
      }

      .header-content {
        flex-direction: column;
        align-items: flex-start;
      }

      .school-title {
        flex-direction: column;
        align-items: flex-start;
      }

      .school-logo-large {
        width: 60px;
        height: 60px;
        font-size: 24px;
      }

      .school-title h1 {
        font-size: 24px;
      }

      .stats-grid {
        grid-template-columns: 1fr;
      }

      .management-grid {
        grid-template-columns: 1fr;
      }
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: rgba(255, 255, 255, 0.1);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--primary);
      border-radius: 5px; 
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--primary-dark);
    }
  </style>
</head>
<body>
  <div class="container">
    
    <!-- Header Card -->
    <div class="header-card">
      <div class="header-content">
        <div class="school-info">
          <a href="index.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Dashboard
          </a>
          
          <div class="school-title">
            <div class="school-logo-large">
              <?= strtoupper(substr($school['name'], 0, 1)) ?>
            </div>
            <div>
              <h1><?= htmlspecialchars($school['name']) ?></h1>
              <span class="school-id-badge">
                <i class="fas fa-id-badge"></i> 
                School ID: <?= $school_id ?>
              </span>
            </div>
          </div>

          <div class="school-details">
            <div class="detail-item">
              <i class="fas fa-map-marker-alt"></i>
              <span><strong>Address:</strong> <?= htmlspecialchars($school['address']) ?: 'Not set' ?></span>
            </div>
            <div class="detail-item">
              <i class="fas fa-phone"></i>
              <span><strong>Phone:</strong> <?= htmlspecialchars($school['phone']) ?: 'Not set' ?></span>
            </div>
            <div class="detail-item">
              <i class="fas fa-envelope"></i>
              <span><strong>Email:</strong> <?= htmlspecialchars($school['email']) ?: 'Not set' ?></span>
            </div>
          </div>
        </div>

        <a href="exit_school.php" class="exit-btn">
          <i class="fas fa-sign-out-alt"></i>
          Exit School View
        </a>
      </div>
    </div>

    <!-- Statistics Grid -->
    <div class="stats-grid">
      <div class="stat-card" onclick="location.href='school_students.php'">
        <div class="stat-icon students">
          <i class="fas fa-user-graduate"></i>
        </div>
        <div class="stat-info">
          <h3><?= $total_students ?></h3>
          <p>Total Students</p>
        </div>
      </div>

      <div class="stat-card" onclick="location.href='school_teachers.php'">
        <div class="stat-icon teachers">
          <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="stat-info">
          <h3><?= $total_teachers ?></h3>
          <p>Total Teachers</p>
        </div>
      </div>

      <div class="stat-card" onclick="location.href='school_classes.php'">
        <div class="stat-icon classes">
          <i class="fas fa-door-open"></i>
        </div>
        <div class="stat-info">
          <h3><?= $total_classes ?></h3>
          <p>Total Classes</p>
        </div>
      </div>

      <div class="stat-card" onclick="location.href='school_notices.php'">
        <div class="stat-icon notices">
          <i class="fas fa-bullhorn"></i>
        </div>
        <div class="stat-info">
          <h3><?= $total_notices ?></h3>
          <p>Total Notices</p>
        </div>
      </div>
    </div>

    <!-- Management Grid -->
    <div class="management-grid">
      <a href="school_students.php" class="management-card">
        <div class="management-icon">
          <i class="fas fa-user-graduate"></i>
        </div>
        <h3>Students</h3>
        <p>View and manage all students enrolled in this school</p>
        <div class="arrow">
          <i class="fas fa-arrow-right"></i>
        </div>
      </a>

      <a href="school_teachers.php" class="management-card">
        <div class="management-icon">
          <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <h3>Teachers</h3>
        <p>Manage teaching staff and their assignments</p>
        <div class="arrow">
          <i class="fas fa-arrow-right"></i>
        </div>
      </a>

      <a href="school_classes.php" class="management-card">
        <div class="management-icon">
          <i class="fas fa-door-open"></i>
        </div>
        <h3>Classes</h3>
        <p>Organize and manage class schedules and sections</p>
        <div class="arrow">
          <i class="fas fa-arrow-right"></i>
        </div>
      </a>

      <a href="school_buses.php" class="management-card">
        <div class="management-icon">
          <i class="fas fa-bus"></i>
        </div>
        <h3>Buses</h3>
        <p>Manage school transportation and bus routes</p>
        <div class="arrow">
          <i class="fas fa-arrow-right"></i>
        </div>
      </a>

      <a href="school_exams.php" class="management-card">
        <div class="management-icon">
          <i class="fas fa-file-alt"></i>
        </div>
        <h3>Exams</h3>
        <p>View exam schedules, results, and reports</p>
        <div class="arrow">
          <i class="fas fa-arrow-right"></i>
        </div>
      </a>

      <a href="school_notices.php" class="management-card">
        <div class="management-icon">
          <i class="fas fa-bullhorn"></i>
        </div>
        <h3>Notices</h3>
        <p>Manage school announcements and notices</p>
        <div class="arrow">
          <i class="fas fa-arrow-right"></i>
        </div>
      </a>
    </div>

    <!-- Info Box -->
    <div class="info-box">
      <i class="fas fa-info-circle"></i>
      <p>
        You are viewing this school as <strong>Super Administrator</strong>. 
        All data shown is filtered by <code>school_id = <?= $school_id ?></code>. 
        Changes made here will only affect this specific school.
      </p>
  </div>

  </div>
</body>
</html>
