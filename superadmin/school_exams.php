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

// Get exams with filters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$class_filter = isset($_GET['class']) ? mysqli_real_escape_string($conn, $_GET['class']) : '';
$subject_filter = isset($_GET['subject']) ? mysqli_real_escape_string($conn, $_GET['subject']) : '';

$query = "SELECT * FROM exams WHERE school_id = $school_id";

if ($search) {
    $query .= " AND (exam_title LIKE '%$search%' OR exam_id LIKE '%$search%')";
}

if ($class_filter) {
    $query .= " AND class = '$class_filter'";
}

if ($subject_filter) {
    $query .= " AND subject = '$subject_filter'";
}

$query .= " ORDER BY timestamp DESC";

$result = mysqli_query($conn, $query);

// Get unique classes and subjects for filters
$classes_query = mysqli_query($conn, "SELECT DISTINCT class FROM exams WHERE school_id = $school_id ORDER BY class");
$subjects_query = mysqli_query($conn, "SELECT DISTINCT subject FROM exams WHERE school_id = $school_id AND subject IS NOT NULL AND subject != '' ORDER BY subject");

$total_exams = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exams - <?= htmlspecialchars($school['name']) ?></title>
  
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
      color: var(--secondary);
    }

    .header-title p {
      font-size: 14px;
      color: var(--gray);
    }

    .exam-count {
      background: linear-gradient(135deg, var(--secondary), #7c3aed);
      color: white;
      padding: 12px 24px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }

    /* Filters */
    .filters-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      margin-bottom: 30px;
    }

    .filters-title {
      font-size: 18px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .filters-title i {
      color: var(--primary);
    }

    .filters-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr auto;
      gap: 15px;
      align-items: end;
    }

    .filter-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .filter-group label {
      font-size: 13px;
      font-weight: 600;
      color: var(--dark);
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .filter-group label i {
      color: var(--primary);
      font-size: 12px;
    }

    .filter-group input,
    .filter-group select {
      padding: 12px 16px;
      border: 2px solid var(--border);
      border-radius: 10px;
      font-size: 14px;
      font-family: 'Inter', sans-serif;
      transition: all 0.3s ease;
      background: white;
    }

    .filter-group input:focus,
    .filter-group select:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .filter-btn {
      padding: 12px 24px;
      border-radius: 10px;
      border: none;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
    }

    .filter-btn.primary {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .filter-btn.primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }

    .filter-btn.secondary {
      background: var(--light);
      color: var(--gray);
    }

    .filter-btn.secondary:hover {
      background: var(--border);
    }

    /* Exams Grid */
    .exams-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
      gap: 20px;
    }

    .exam-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      padding: 0;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      border: 2px solid transparent;
      overflow: hidden;
    }

    .exam-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
      border-color: var(--secondary);
    }

    .exam-header {
      background: linear-gradient(135deg, var(--secondary), #7c3aed);
      padding: 25px;
      position: relative;
      overflow: hidden;
    }

    .exam-header::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -30%;
      width: 250px;
      height: 250px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }

    .exam-header-content {
      position: relative;
      z-index: 1;
    }

    .exam-title {
      font-size: 20px;
      font-weight: 700;
      color: white;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .exam-id {
      display: inline-block;
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      color: white;
      padding: 5px 12px;
      border-radius: 8px;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .exam-meta {
      display: flex;
      gap: 15px;
      margin-top: 15px;
    }

    .meta-badge {
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      color: white;
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .exam-body {
      padding: 25px;
    }

    .exam-details {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .detail-row {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px;
      background: var(--light);
      border-radius: 10px;
    }

    .detail-icon {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      color: white;
    }

    .detail-icon.subject {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
    }

    .detail-icon.marks {
      background: linear-gradient(135deg, #10b981, #059669);
    }

    .detail-icon.passing {
      background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .detail-icon.date {
      background: linear-gradient(135deg, #ec4899, #db2777);
    }

    .detail-content {
      flex: 1;
    }

    .detail-content h4 {
      font-size: 11px;
      font-weight: 600;
      color: var(--gray);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 3px;
    }

    .detail-content p {
      font-size: 15px;
      font-weight: 700;
      color: var(--dark);
    }

    .marks-info {
      display: flex;
      gap: 10px;
      margin-top: 15px;
      padding-top: 15px;
      border-top: 2px solid var(--border);
    }

    .mark-box {
      flex: 1;
      text-align: center;
      padding: 12px;
      border-radius: 10px;
      background: var(--light);
    }

    .mark-box.total {
      background: rgba(16, 185, 129, 0.1);
    }

    .mark-box.passing {
      background: rgba(245, 158, 11, 0.1);
    }

    .mark-box h5 {
      font-size: 11px;
      font-weight: 600;
      color: var(--gray);
      text-transform: uppercase;
      margin-bottom: 5px;
    }

    .mark-box p {
      font-size: 24px;
      font-weight: 700;
    }

    .mark-box.total p {
      color: var(--success);
    }

    .mark-box.passing p {
      color: var(--warning);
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

    /* Responsive */
    @media (max-width: 1024px) {
      .filters-grid {
        grid-template-columns: 1fr 1fr;
      }

      .filter-btn {
        grid-column: span 2;
      }

      .exams-grid {
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      }
    }

    @media (max-width: 768px) {
      body {
        padding: 15px;
      }

      .page-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .filters-grid {
        grid-template-columns: 1fr;
      }

      .filter-btn {
        grid-column: 1;
      }

      .exams-grid {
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
            <i class="fas fa-file-alt"></i>
            Examinations
          </h1>
          <p><?= htmlspecialchars($school['name']) ?> - School ID: <?= $school_id ?></p>
        </div>
      </div>
      <div class="exam-count">
        <i class="fas fa-clipboard-list"></i>
        <?= $total_exams ?> Exam<?= $total_exams != 1 ? 's' : '' ?>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters-card">
      <div class="filters-title">
        <i class="fas fa-filter"></i>
        Filter Exams
      </div>
      <form method="GET" action="">
        <div class="filters-grid">
          <div class="filter-group">
            <label>
              <i class="fas fa-search"></i>
              Search
            </label>
            <input type="text" name="search" placeholder="Search by title or ID..." value="<?= htmlspecialchars($search) ?>">
          </div>

          <div class="filter-group">
            <label>
              <i class="fas fa-door-open"></i>
              Class
            </label>
            <select name="class">
              <option value="">All Classes</option>
              <?php while ($class_row = mysqli_fetch_assoc($classes_query)): ?>
                <option value="<?= $class_row['class'] ?>" <?= $class_filter == $class_row['class'] ? 'selected' : '' ?>>
                  Class <?= $class_row['class'] ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="filter-group">
            <label>
              <i class="fas fa-book"></i>
              Subject
            </label>
            <select name="subject">
              <option value="">All Subjects</option>
              <?php while ($subject_row = mysqli_fetch_assoc($subjects_query)): ?>
                <option value="<?= $subject_row['subject'] ?>" <?= $subject_filter == $subject_row['subject'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($subject_row['subject']) ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div style="display: flex; gap: 10px;">
            <button type="submit" class="filter-btn primary">
              <i class="fas fa-search"></i>
              Search
            </button>
            <a href="school_exams.php" class="filter-btn secondary">
              <i class="fas fa-redo"></i>
            </a>
          </div>
        </div>
      </form>
    </div>

    <!-- Exams Grid -->
    <?php if ($total_exams > 0): ?>
      <div class="exams-grid">
        <?php 
        mysqli_data_seek($result, 0);
        while ($row = mysqli_fetch_assoc($result)): 
          $exam_date = date('M d, Y', strtotime($row['timestamp']));
        ?>
          <div class="exam-card">
            <div class="exam-header">
              <div class="exam-header-content">
                <div class="exam-title">
                  <i class="fas fa-clipboard-check"></i>
                  <?= htmlspecialchars($row['exam_title']) ?>
                </div>
                <span class="exam-id">
                  <i class="fas fa-hashtag"></i>
                  <?= htmlspecialchars($row['exam_id']) ?>
                </span>
                <div class="exam-meta">
                  <span class="meta-badge">
                    <i class="fas fa-door-open"></i>
                    Class <?= htmlspecialchars($row['class']) ?>
                  </span>
                  <span class="meta-badge">
                    <i class="fas fa-layer-group"></i>
                    Section <?= htmlspecialchars($row['section']) ?>
                  </span>
                </div>
              </div>
            </div>

            <div class="exam-body">
              <div class="exam-details">
                <div class="detail-row">
                  <div class="detail-icon subject">
                    <i class="fas fa-book"></i>
                  </div>
                  <div class="detail-content">
                    <h4>Subject</h4>
                    <p><?= htmlspecialchars($row['subject']) ?></p>
                  </div>
                </div>

                <div class="detail-row">
                  <div class="detail-icon date">
                    <i class="fas fa-calendar-alt"></i>
                  </div>
                  <div class="detail-content">
                    <h4>Exam Date</h4>
                    <p><?= $exam_date ?></p>
                  </div>
                </div>
              </div>

              <div class="marks-info">
                <div class="mark-box total">
                  <h5>Total Marks</h5>
                  <p><?= htmlspecialchars($row['total_marks']) ?></p>
                </div>
                <div class="mark-box passing">
                  <h5>Passing Marks</h5>
                  <p><?= htmlspecialchars($row['passing_marks']) ?></p>
                </div>
              </div>
            </div>
          </div>
<?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <i class="fas fa-file-alt"></i>
        <h3>No Exams Found</h3>
        <p>There are no exams matching your criteria. Try adjusting your filters.</p>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>
