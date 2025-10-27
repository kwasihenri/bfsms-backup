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

// Get students with search and filter
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$class_filter = isset($_GET['class']) ? mysqli_real_escape_string($conn, $_GET['class']) : '';
$section_filter = isset($_GET['section']) ? mysqli_real_escape_string($conn, $_GET['section']) : '';

$query = "SELECT * FROM students WHERE school_id = $school_id";

if ($search) {
    $query .= " AND (fname LIKE '%$search%' OR lname LIKE '%$search%' OR id LIKE '%$search%')";
}

if ($class_filter) {
    $query .= " AND class = '$class_filter'";
}

if ($section_filter) {
    $query .= " AND section = '$section_filter'";
}

$query .= " ORDER BY class ASC, section ASC, fname ASC";

$result = mysqli_query($conn, $query);

// Get unique classes and sections for filters
$classes_query = mysqli_query($conn, "SELECT DISTINCT class FROM students WHERE school_id = $school_id ORDER BY class");
$sections_query = mysqli_query($conn, "SELECT DISTINCT section FROM students WHERE school_id = $school_id ORDER BY section");

$total_students = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students - <?= htmlspecialchars($school['name']) ?></title>
  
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
      color: var(--success);
    }

    .header-title p {
      font-size: 14px;
      color: var(--gray);
    }

    .student-count {
      background: linear-gradient(135deg, var(--success), #059669);
      color: white;
      padding: 12px 24px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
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

    /* Students Grid */
    .students-container {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      overflow: hidden;
    }

    .students-header {
      padding: 25px 30px;
      border-bottom: 2px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .students-header h2 {
      font-size: 20px;
      font-weight: 700;
      color: var(--dark);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .students-table {
      width: 100%;
      border-collapse: collapse;
    }

    .students-table thead {
      background: var(--light);
    }

    .students-table th {
      padding: 16px 20px;
      text-align: left;
      font-size: 13px;
      font-weight: 700;
      color: var(--dark);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-bottom: 2px solid var(--border);
    }

    .students-table tbody tr {
      transition: all 0.2s ease;
      border-bottom: 1px solid var(--border);
    }

    .students-table tbody tr:hover {
      background: rgba(99, 102, 241, 0.05);
    }

    .students-table td {
      padding: 18px 20px;
      font-size: 14px;
      color: var(--dark);
    }

    .student-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .student-avatar {
      width: 45px;
      height: 45px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--success), #059669);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 700;
      font-size: 16px;
    }

    .student-details h4 {
      font-size: 15px;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 3px;
    }

    .student-details p {
      font-size: 12px;
      color: var(--gray);
    }

    .badge {
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .badge.class {
      background: rgba(59, 130, 246, 0.1);
      color: var(--info);
    }

    .badge.section {
      background: rgba(139, 92, 246, 0.1);
      color: var(--secondary);
    }

    .empty-state {
      text-align: center;
      padding: 60px 20px;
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

      .students-table {
        display: block;
        overflow-x: auto;
      }

      .students-table thead {
        display: none;
      }

      .students-table tbody,
      .students-table tr,
      .students-table td {
        display: block;
        width: 100%;
      }

      .students-table tr {
        margin-bottom: 20px;
        border: 2px solid var(--border);
        border-radius: 12px;
        padding: 15px;
      }

      .students-table td {
        padding: 10px 0;
        border: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      .students-table td:before {
        content: attr(data-label);
        font-weight: 700;
        color: var(--gray);
        font-size: 12px;
        text-transform: uppercase;
      }
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
      height: 10px;
    }

    ::-webkit-scrollbar-track {
      background: var(--light);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--gray);
      border-radius: 5px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--dark);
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
            <i class="fas fa-user-graduate"></i>
            Students
          </h1>
          <p><?= htmlspecialchars($school['name']) ?> - School ID: <?= $school_id ?></p>
        </div>
      </div>
      <div class="student-count">
        <i class="fas fa-users"></i>
        <?= $total_students ?> Student<?= $total_students != 1 ? 's' : '' ?>
      </div>
    </div>

    <!-- Filters -->
    <div class="filters-card">
      <div class="filters-title">
        <i class="fas fa-filter"></i>
        Filter Students
      </div>
      <form method="GET" action="">
        <div class="filters-grid">
          <div class="filter-group">
            <label>
              <i class="fas fa-search"></i>
              Search
            </label>
            <input type="text" name="search" placeholder="Search by name or ID..." value="<?= htmlspecialchars($search) ?>">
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
              <i class="fas fa-layer-group"></i>
              Section
            </label>
            <select name="section">
              <option value="">All Sections</option>
              <?php while ($section_row = mysqli_fetch_assoc($sections_query)): ?>
                <option value="<?= $section_row['section'] ?>" <?= $section_filter == $section_row['section'] ? 'selected' : '' ?>>
                  Section <?= $section_row['section'] ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div style="display: flex; gap: 10px;">
            <button type="submit" class="filter-btn primary">
              <i class="fas fa-search"></i>
              Search
            </button>
            <a href="school_students.php" class="filter-btn secondary">
              <i class="fas fa-redo"></i>
            </a>
          </div>
        </div>
      </form>
    </div>

    <!-- Students Table -->
    <div class="students-container">
      <div class="students-header">
        <h2>
          <i class="fas fa-list"></i>
          Student List
        </h2>
      </div>

      <?php if ($total_students > 0): ?>
        <table class="students-table">
          <thead>
            <tr>
              <th>Student</th>
              <th>Student ID</th>
              <th>Class</th>
              <th>Section</th>
              <th>Gender</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            mysqli_data_seek($result, 0); // Reset result pointer
            while ($row = mysqli_fetch_assoc($result)): 
              $initials = strtoupper(substr($row['fname'], 0, 1) . substr($row['lname'], 0, 1));
            ?>
              <tr>
                <td data-label="Student">
                  <div class="student-info">
                    <div class="student-avatar"><?= $initials ?></div>
                    <div class="student-details">
                      <h4><?= htmlspecialchars($row['fname'] . ' ' . $row['lname']) ?></h4>
                      <p><?= htmlspecialchars($row['email'] ?? 'No email') ?></p>
                    </div>
                  </div>
                </td>
                <td data-label="ID">
                  <code style="background: var(--light); padding: 4px 8px; border-radius: 6px; font-size: 12px;">
                    <?= htmlspecialchars($row['id']) ?>
                  </code>
                </td>
                <td data-label="Class">
                  <span class="badge class">
                    <i class="fas fa-door-open"></i>
                    Class <?= htmlspecialchars($row['class']) ?>
                  </span>
                </td>
                <td data-label="Section">
                  <span class="badge section">
                    <i class="fas fa-layer-group"></i>
                    Section <?= htmlspecialchars($row['section']) ?>
                  </span>
                </td>
                <td data-label="Gender">
                  <span style="display: flex; align-items: center; gap: 6px; color: var(--gray);">
                    <i class="fas fa-<?= $row['gender'] == 'Male' ? 'mars' : 'venus' ?>"></i>
                    <?= htmlspecialchars($row['gender']) ?>
                  </span>
                </td>
</tr>
<?php endwhile; ?>
          </tbody>
</table>
      <?php else: ?>
        <div class="empty-state">
          <i class="fas fa-user-graduate"></i>
          <h3>No Students Found</h3>
          <p>There are no students matching your criteria. Try adjusting your filters.</p>
        </div>
      <?php endif; ?>
    </div>

  </div>
</body>
</html>
