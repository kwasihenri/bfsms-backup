<?php include("../assets/noSessionRedirect.php"); ?>
<?php include("./verifyRoleRedirect.php"); ?>
<?php

if (!isset($_SESSION['viewing_school'])) {
    header("Location: index.php");
    exit;
}

$school_id = (int) $_SESSION['viewing_school'];

// Get school info
$school_query = mysqli_query($conn, "SELECT * FROM schools WHERE id = $school_id");
$school = mysqli_fetch_assoc($school_query);

// Get classes with student counts
$query = "SELECT c.*, 
          (SELECT COUNT(*) FROM students WHERE school_id = $school_id AND class = c.class AND section = c.section) as student_count
          FROM classes c 
          WHERE c.school_id = $school_id 
          ORDER BY c.class ASC, c.section ASC";

$result = mysqli_query($conn, $query);
$total_classes = mysqli_num_rows($result);

// Group classes by class number
$classes_grouped = [];
while ($row = mysqli_fetch_assoc($result)) {
    $classes_grouped[$row['class']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Classes - <?= htmlspecialchars($school['name']) ?></title>
  
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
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

    /* Header */
    .page-header {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 25px 30px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      margin-bottom: 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .header-left {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .back-btn {
      width: 45px;
      height: 45px;
      border-radius: 12px;
      background: var(--light);
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      color: var(--dark);
      font-size: 18px;
      transition: all 0.3s ease;
    }

    .back-btn:hover {
      background: var(--primary);
      color: white;
      transform: translateX(-3px);
    }

    .header-title h1 {
      font-size: 28px;
      font-weight: 700;
      color: var(--dark);
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 5px;
    }

    .header-title h1 i {
      color: var(--info);
    }

    .header-title p {
      font-size: 14px;
      color: var(--gray);
    }

    .class-count {
      background: linear-gradient(135deg, var(--info), #2563eb);
      color: white;
      padding: 12px 24px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    /* Class Group Section */
    .class-group {
      margin-bottom: 30px;
    }

    .class-group-header {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 20px 25px;
      border-radius: 16px 16px 0 0;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .class-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--info), #2563eb);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 700;
      font-size: 20px;
      box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .class-group-header h2 {
      font-size: 22px;
      font-weight: 700;
      color: var(--dark);
    }

    .class-group-header .total-students {
      margin-left: auto;
      background: var(--light);
      padding: 8px 16px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      color: var(--gray);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* Sections Grid */
    .sections-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 0;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 0 0 16px 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      overflow: hidden;
    }

    .section-card {
      padding: 25px;
      border-right: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
      transition: all 0.3s ease;
      position: relative;
    }

    .section-card:hover {
      background: rgba(59, 130, 246, 0.05);
      transform: scale(1.02);
      z-index: 1;
    }

    .section-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .section-badge {
      background: linear-gradient(135deg, var(--secondary), #7c3aed);
      color: white;
      padding: 8px 16px;
      border-radius: 10px;
      font-weight: 700;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }

    .section-info {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .info-item {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .info-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
    }

    .info-icon.students {
      background: rgba(16, 185, 129, 0.1);
      color: var(--success);
    }

    .info-icon.fees {
      background: rgba(245, 158, 11, 0.1);
      color: var(--warning);
    }

    .info-content h4 {
      font-size: 12px;
      font-weight: 600;
      color: var(--gray);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 3px;
    }

    .info-content p {
      font-size: 18px;
      font-weight: 700;
      color: var(--dark);
    }

    .empty-state {
      text-align: center;
      padding: 60px 20px;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .empty-state i {
      font-size: 64px;
      color: var(--border);
      margin-bottom: 20px;
    }

    .empty-state h3 {
      font-size: 20px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 10px;
    }

    .empty-state p {
      font-size: 14px;
      color: var(--gray);
    }

    /* Stats Summary */
    .stats-summary {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      margin-bottom: 30px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }

    .stat-item {
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 15px;
      border-radius: 12px;
      background: var(--light);
    }

    .stat-icon-box {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: white;
    }

    .stat-icon-box.total-classes {
      background: linear-gradient(135deg, var(--info), #2563eb);
    }

    .stat-icon-box.total-sections {
      background: linear-gradient(135deg, var(--secondary), #7c3aed);
    }

    .stat-icon-box.total-students {
      background: linear-gradient(135deg, var(--success), #059669);
    }

    .stat-content h4 {
      font-size: 12px;
      font-weight: 600;
      color: var(--gray);
      text-transform: uppercase;
      margin-bottom: 3px;
    }

    .stat-content p {
      font-size: 24px;
      font-weight: 700;
      color: var(--dark);
    }

    /* Responsive */
    @media (max-width: 768px) {
      body {
        padding: 15px;
      }

      .page-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .sections-grid {
        grid-template-columns: 1fr;
      }

      .section-card {
        border-right: none;
      }

      .stats-summary {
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
    
    <!-- Page Header -->
    <div class="page-header">
      <div class="header-left">
        <a href="manage_school.php?id=<?= $school_id ?>" class="back-btn">
          <i class="fas fa-arrow-left"></i>
        </a>
        <div class="header-title">
          <h1>
            <i class="fas fa-door-open"></i>
            Classes & Sections
          </h1>
          <p><?= htmlspecialchars($school['name']) ?> - School ID: <?= $school_id ?></p>
        </div>
      </div>
      <div class="class-count">
        <i class="fas fa-layer-group"></i>
        <?= $total_classes ?> Section<?= $total_classes != 1 ? 's' : '' ?>
      </div>
    </div>

    <?php if ($total_classes > 0): ?>
      <?php
      // Calculate totals
      $total_students_all = 0;
      $total_classes_count = count($classes_grouped);
      mysqli_data_seek($result, 0);
      while ($row = mysqli_fetch_assoc($result)) {
        $total_students_all += $row['student_count'];
      }
      ?>

      <!-- Stats Summary -->
      <div class="stats-summary">
        <div class="stat-item">
          <div class="stat-icon-box total-classes">
            <i class="fas fa-door-open"></i>
          </div>
          <div class="stat-content">
            <h4>Total Classes</h4>
            <p><?= $total_classes_count ?></p>
          </div>
        </div>

        <div class="stat-item">
          <div class="stat-icon-box total-sections">
            <i class="fas fa-layer-group"></i>
          </div>
          <div class="stat-content">
            <h4>Total Sections</h4>
            <p><?= $total_classes ?></p>
          </div>
        </div>

        <div class="stat-item">
          <div class="stat-icon-box total-students">
            <i class="fas fa-user-graduate"></i>
          </div>
          <div class="stat-content">
            <h4>Total Students</h4>
            <p><?= $total_students_all ?></p>
          </div>
        </div>
      </div>

      <!-- Classes Grouped by Class Number -->
      <?php foreach ($classes_grouped as $class_num => $sections): ?>
        <?php
        $class_total_students = array_sum(array_column($sections, 'student_count'));
        ?>
        <div class="class-group">
          <div class="class-group-header">
            <div class="class-icon">
              <i class="fas fa-graduation-cap"></i>
            </div>
            <h2>Class <?= htmlspecialchars($class_num) ?></h2>
            <div class="total-students">
              <i class="fas fa-users"></i>
              <?= $class_total_students ?> Student<?= $class_total_students != 1 ? 's' : '' ?>
            </div>
          </div>

          <div class="sections-grid">
            <?php foreach ($sections as $section): ?>
              <div class="section-card">
                <div class="section-header">
                  <div class="section-badge">
                    <i class="fas fa-layer-group"></i>
                    Section <?= htmlspecialchars($section['section']) ?>
                  </div>
                </div>

                <div class="section-info">
                  <div class="info-item">
                    <div class="info-icon students">
                      <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="info-content">
                      <h4>Students</h4>
                      <p><?= $section['student_count'] ?></p>
                    </div>
                  </div>

                  <div class="info-item">
                    <div class="info-icon fees">
                      <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="info-content">
                      <h4>Fees</h4>
                      <p><?= !empty($section['fees']) ? '$' . number_format($section['fees'], 2) : 'Not set' ?></p>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>

    <?php else: ?>
      <div class="empty-state">
        <i class="fas fa-door-open"></i>
        <h3>No Classes Found</h3>
        <p>There are no classes configured for this school yet.</p>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>
