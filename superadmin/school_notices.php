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

// Get notices with filters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$importance_filter = isset($_GET['importance']) ? mysqli_real_escape_string($conn, $_GET['importance']) : '';

$query = "SELECT * FROM notice WHERE school_id = $school_id";

if ($search) {
    $query .= " AND (title LIKE '%$search%' OR body LIKE '%$search%')";
}

if ($importance_filter) {
    $query .= " AND importance = '$importance_filter'";
}

$query .= " ORDER BY timestamp DESC";

$result = mysqli_query($conn, $query);
$total_notices = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notices - <?= htmlspecialchars($school['name']) ?></title>
  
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
      --cyan: #06b6d4;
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
      color: var(--cyan);
    }

    .header-title p {
      font-size: 14px;
      color: var(--gray);
    }

    .notice-count {
      background: linear-gradient(135deg, var(--cyan), #0891b2);
      color: white;
      padding: 12px 24px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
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
      grid-template-columns: 2fr 1fr auto;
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

    /* Notices Timeline */
    .notices-timeline {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .notice-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      padding: 0;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      border-left: 5px solid var(--border);
      overflow: hidden;
    }

    .notice-card.high {
      border-left-color: var(--danger);
    }

    .notice-card.medium {
      border-left-color: var(--warning);
    }

    .notice-card.low {
      border-left-color: var(--success);
    }

    .notice-card:hover {
      transform: translateX(5px);
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .notice-header {
      padding: 25px;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 20px;
      border-bottom: 2px solid var(--border);
    }

    .notice-title-section {
      flex: 1;
    }

    .notice-title {
      font-size: 22px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .notice-title i {
      color: var(--cyan);
    }

    .notice-date {
      font-size: 13px;
      color: var(--gray);
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .notice-date i {
      color: var(--info);
    }

    .importance-badge {
      padding: 8px 16px;
      border-radius: 10px;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      display: flex;
      align-items: center;
      gap: 8px;
      white-space: nowrap;
    }

    .importance-badge.high {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
      box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.2);
    }

    .importance-badge.medium {
      background: rgba(245, 158, 11, 0.1);
      color: var(--warning);
      box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.2);
    }

    .importance-badge.low {
      background: rgba(16, 185, 129, 0.1);
      color: var(--success);
      box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
    }

    .notice-body {
      padding: 25px;
    }

    .notice-content {
      font-size: 15px;
      line-height: 1.7;
      color: var(--dark);
      word-wrap: break-word;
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

      .notice-header {
        flex-direction: column;
        gap: 15px;
      }

      .notice-title {
        font-size: 18px;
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

    /* Animation */
    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .notice-card {
      animation: slideInLeft 0.4s ease forwards;
    }

    .notice-card:nth-child(1) { animation-delay: 0.1s; }
    .notice-card:nth-child(2) { animation-delay: 0.2s; }
    .notice-card:nth-child(3) { animation-delay: 0.3s; }
    .notice-card:nth-child(4) { animation-delay: 0.4s; }
    .notice-card:nth-child(5) { animation-delay: 0.5s; }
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
            <i class="fas fa-bullhorn"></i>
            Notices & Announcements
          </h1>
          <p><?= htmlspecialchars($school['name']) ?> - School ID: <?= $school_id ?></p>
        </div>
      </div>
      <div class="notice-count">
        <i class="fas fa-bell"></i>
        <?= $total_notices ?> Notice<?= $total_notices != 1 ? 's' : '' ?>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters-card">
      <div class="filters-title">
        <i class="fas fa-filter"></i>
        Filter Notices
      </div>
      <form method="GET" action="">
        <div class="filters-grid">
          <div class="filter-group">
            <label>
              <i class="fas fa-search"></i>
              Search
            </label>
            <input type="text" name="search" placeholder="Search by title or content..." value="<?= htmlspecialchars($search) ?>">
          </div>

          <div class="filter-group">
            <label>
              <i class="fas fa-exclamation-circle"></i>
              Importance
            </label>
            <select name="importance">
              <option value="">All Importance</option>
              <option value="1" <?= $importance_filter == '1' ? 'selected' : '' ?>>Low</option>
              <option value="2" <?= $importance_filter == '2' ? 'selected' : '' ?>>Medium</option>
              <option value="3" <?= $importance_filter == '3' ? 'selected' : '' ?>>High</option>
            </select>
          </div>

          <div style="display: flex; gap: 10px;">
            <button type="submit" class="filter-btn primary">
              <i class="fas fa-search"></i>
              Search
            </button>
            <a href="school_notices.php" class="filter-btn secondary">
              <i class="fas fa-redo"></i>
            </a>
          </div>
        </div>
      </form>
    </div>

    <!-- Notices Timeline -->
    <?php if ($total_notices > 0): ?>
      <div class="notices-timeline">
        <?php 
        mysqli_data_seek($result, 0);
        while ($row = mysqli_fetch_assoc($result)): 
          $importance_level = $row['importance'] == 3 ? 'high' : ($row['importance'] == 2 ? 'medium' : 'low');
          $importance_text = $row['importance'] == 3 ? 'High Priority' : ($row['importance'] == 2 ? 'Medium Priority' : 'Low Priority');
          $importance_icon = $row['importance'] == 3 ? 'fa-exclamation-triangle' : ($row['importance'] == 2 ? 'fa-exclamation-circle' : 'fa-info-circle');
          $notice_date = date('M d, Y - g:i A', strtotime($row['timestamp']));
        ?>
          <div class="notice-card <?= $importance_level ?>">
            <div class="notice-header">
              <div class="notice-title-section">
                <div class="notice-title">
                  <i class="fas fa-bell"></i>
                  <?= htmlspecialchars($row['title']) ?>
                </div>
                <div class="notice-date">
                  <i class="fas fa-calendar-alt"></i>
                  <?= $notice_date ?>
                </div>
              </div>
              <div class="importance-badge <?= $importance_level ?>">
                <i class="fas <?= $importance_icon ?>"></i>
                <?= $importance_text ?>
              </div>
            </div>

            <div class="notice-body">
              <div class="notice-content">
                <?= nl2br(htmlspecialchars($row['body'])) ?>
              </div>
            </div>
          </div>
<?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <i class="fas fa-bullhorn"></i>
        <h3>No Notices Found</h3>
        <p><?= $search || $importance_filter ? 'No notices match your criteria. Try adjusting your filters.' : 'There are no notices posted for this school yet.' ?></p>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>
