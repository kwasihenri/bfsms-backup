<?php include("../assets/noSessionRedirect.php"); ?>
<?php include("./verifyRoleRedirect.php"); ?>
<?php
$successMsg = "";
$errorMsg = "";

if(isset($_GET["p"])){
  if($_GET["p"]=="logout"){
    session_unset();
    header("Location: ../login.php");
    exit();
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_school'])) {
  $school_name   = mysqli_real_escape_string($conn, $_POST['school_name']);
  $address       = mysqli_real_escape_string($conn, $_POST['address']);
  $phone         = mysqli_real_escape_string($conn, $_POST['phone']);
  $email         = mysqli_real_escape_string($conn, $_POST['email']);

  $admin_fname   = mysqli_real_escape_string($conn, $_POST['admin_fname']);
  $admin_lname   = mysqli_real_escape_string($conn, $_POST['admin_lname']);
  $admin_phone   = mysqli_real_escape_string($conn, $_POST['admin_phone']);
  $admin_dob     = mysqli_real_escape_string($conn, $_POST['admin_dob']);
  $admin_gender  = mysqli_real_escape_string($conn, $_POST['admin_gender']);
  $admin_address = mysqli_real_escape_string($conn, $_POST['admin_address']);

  // Check if email already exists
  $check_email = "SELECT id FROM users WHERE email = '$email'";
  $email_result = mysqli_query($conn, $check_email);
  
  if(mysqli_num_rows($email_result) > 0) {
    $errorMsg = "Email already exists. Please use a different email.";
  } else {
  $sql_school = "INSERT INTO schools (name, address, phone, email) 
                   VALUES ('$school_name', '$address', '$phone', '$email')";
  mysqli_query($conn, $sql_school);
  $school_id = mysqli_insert_id($conn);

  $principal_id = "A" . time();

  $dobObj = DateTime::createFromFormat("Y-m-d", $admin_dob);
  $default_pass_plain = $dobObj ? $dobObj->format("dmY") : "12345678";
  $default_pass_hash = password_hash($default_pass_plain, PASSWORD_BCRYPT);

  $sql_user = "INSERT INTO users (id, email, password_hash, role, school_id) 
                 VALUES ('$principal_id', '$email', '$default_pass_hash', 'admin', $school_id)";
  mysqli_query($conn, $sql_user);

  $sql_admin = "INSERT INTO admins (id, fname, lname, dob, phone, gender, address, school_id) 
                  VALUES ('$principal_id', '$admin_fname', '$admin_lname', '$admin_dob', '$admin_phone', '$admin_gender', '$admin_address', $school_id)";
  mysqli_query($conn, $sql_admin);

    $successMsg = "School <strong>$school_name</strong> created successfully!<br>
                     Admin Email: <strong>$email</strong><br>
                     Password: <strong>$default_pass_plain</strong>";
  }
}

// Get statistics
$total_schools_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM schools");
$total_schools = mysqli_fetch_assoc($total_schools_query)['count'];

$total_students_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM students");
$total_students = mysqli_fetch_assoc($total_students_query)['count'];

$total_teachers_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM teachers");
$total_teachers = mysqli_fetch_assoc($total_teachers_query)['count'];

$total_admins_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='admin'");
$total_admins = mysqli_fetch_assoc($total_admins_query)['count'];

$result = mysqli_query($conn, "SELECT * FROM schools ORDER BY id DESC");
$schools = [];
while ($row = mysqli_fetch_assoc($result)) {
  $schools[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Super Admin Dashboard - Bright Future SMS</title>
  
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

    html {
      scroll-behavior: smooth;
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
      --sidebar-width: 280px;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      color: var(--dark);
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: var(--sidebar-width);
      height: 100vh;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
      z-index: 1000;
      overflow-y: auto;
      transition: all 0.3s ease;
    }

    .sidebar-header {
      padding: 30px 20px;
      border-bottom: 1px solid var(--border);
      background: linear-gradient(135deg, var(--primary), var(--secondary));
    }

    .sidebar-logo {
      display: flex;
      align-items: center;
      gap: 15px;
      color: white;
    }

    .sidebar-logo i {
      font-size: 32px;
    }

    .sidebar-logo h2 {
      font-size: 20px;
      font-weight: 700;
    }

    .sidebar-logo small {
      font-size: 11px;
      opacity: 0.9;
      display: block;
      font-weight: 400;
    }

    .sidebar-menu {
      padding: 20px 0;
    }

    .menu-item {
      padding: 15px 25px;
      display: flex;
      align-items: center;
      gap: 15px;
      color: var(--dark);
      text-decoration: none;
      transition: all 0.3s ease;
      border-left: 3px solid transparent;
    }

    .menu-item:hover, .menu-item.active {
      background: linear-gradient(90deg, rgba(99, 102, 241, 0.1), transparent);
      border-left-color: var(--primary);
      color: var(--primary);
    }

    .menu-item i {
      font-size: 18px;
      width: 24px;
    }

    .menu-item span {
      font-weight: 500;
      font-size: 14px;
    }

    /* Main Content */
    .main-content {
      margin-left: var(--sidebar-width);
      padding: 30px;
      min-height: 100vh;
    }

    .top-bar {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 20px 30px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .top-bar h1 {
      font-size: 28px;
      font-weight: 700;
      color: var(--dark);
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .top-bar h1 i {
      color: var(--primary);
    }

    .user-profile {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .user-avatar {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 700;
      font-size: 18px;
    }

    .user-info h4 {
      font-size: 14px;
      font-weight: 600;
      color: var(--dark);
    }

    .user-info p {
      font-size: 12px;
      color: var(--gray);
    }

    .logout-btn {
      background: linear-gradient(135deg, var(--danger), #dc2626);
      color: white;
      padding: 10px 20px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
    }

    .logout-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
    }

    /* Stats Cards */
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

    .stat-icon.schools {
      background: linear-gradient(135deg, #6366f1, #8b5cf6);
    }

    .stat-icon.students {
      background: linear-gradient(135deg, #10b981, #059669);
    }

    .stat-icon.teachers {
      background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .stat-icon.admins {
      background: linear-gradient(135deg, #3b82f6, #2563eb);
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

    /* Content Card */
    .content-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      margin-bottom: 30px;
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      padding-bottom: 20px;
      border-bottom: 2px solid var(--border);
    }

    .card-header h2 {
      font-size: 22px;
      font-weight: 700;
      color: var(--dark);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .card-header h2 i {
      color: var(--primary);
    }

    .btn {
      padding: 12px 24px;
      border-radius: 10px;
      font-weight: 600;
      font-size: 14px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }

    /* Schools Grid */
    .schools-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 20px;
    }

    .school-card {
      background: white;
      border-radius: 14px;
      padding: 25px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      border: 2px solid var(--border);
    }

    .school-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
      border-color: var(--primary);
    }

    .school-card-header {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 20px;
    }

    .school-logo {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 700;
      font-size: 20px;
    }

    .school-card-header h3 {
      font-size: 18px;
      font-weight: 700;
      color: var(--dark);
      flex: 1;
    }

    .school-id {
      font-size: 11px;
      color: var(--gray);
      background: var(--light);
      padding: 4px 10px;
      border-radius: 6px;
      font-weight: 600;
    }

    .school-info {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-bottom: 20px;
    }

    .info-item {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13px;
      color: var(--gray);
    }

    .info-item i {
      width: 20px;
      color: var(--primary);
    }

    .school-actions {
      display: flex;
      gap: 10px;
      padding-top: 20px;
      border-top: 1px solid var(--border);
    }

    .btn-sm {
      padding: 8px 16px;
      font-size: 13px;
      flex: 1;
      justify-content: center;
    }

    .btn-success {
      background: linear-gradient(135deg, var(--success), #059669);
      color: white;
    }

    .btn-info {
      background: linear-gradient(135deg, var(--info), #2563eb);
      color: white;
    }

    /* Modal */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(5px);
      z-index: 2000;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal.show {
      display: flex;
    }

    .modal-content {
      background: white;
      border-radius: 20px;
      max-width: 800px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      animation: modalSlideIn 0.3s ease;
    }

    @keyframes modalSlideIn {
      from {
        opacity: 0;
        transform: translateY(-50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .modal-header {
      padding: 30px;
      border-bottom: 2px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-header h2 {
      font-size: 24px;
      font-weight: 700;
      color: var(--dark);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .modal-close {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: var(--light);
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: var(--gray);
      transition: all 0.3s ease;
    }

    .modal-close:hover {
      background: var(--danger);
      color: white;
    }

    .modal-body {
      padding: 30px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .form-group.full-width {
      grid-column: 1 / -1;
    }

    .form-group label {
      font-size: 14px;
      font-weight: 600;
      color: var(--dark);
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .form-group label i {
      color: var(--primary);
      font-size: 12px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
      padding: 12px 16px;
      border: 2px solid var(--border);
      border-radius: 10px;
      font-size: 14px;
      font-family: 'Inter', sans-serif;
      transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .form-group textarea {
      resize: vertical;
      min-height: 80px;
    }

    .section-title {
      font-size: 18px;
      font-weight: 700;
      color: var(--dark);
      margin: 25px 0 15px;
      padding-bottom: 10px;
      border-bottom: 2px solid var(--border);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .section-title i {
      color: var(--primary);
    }

    .alert {
      padding: 16px 20px;
      border-radius: 12px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 14px;
      font-weight: 500;
    }

    .alert i {
      font-size: 20px;
    }

    .alert-success {
      background: #d1fae5;
      color: #065f46;
      border: 2px solid #a7f3d0;
    }

    .alert-error {
      background: #fee2e2;
      color: #991b1b;
      border: 2px solid #fecaca;
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.show {
        transform: translateX(0);
      }

      .main-content {
        margin-left: 0;
      }

      .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      }
    }

    @media (max-width: 768px) {
      .schools-grid {
        grid-template-columns: 1fr;
      }

      .top-bar {
        flex-direction: column;
        gap: 20px;
        text-align: center;
      }

      .form-grid {
        grid-template-columns: 1fr;
      }
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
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
  
  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-logo">
        <i class="fas fa-crown"></i>
        <div>
          <h2>Super Admin</h2>
          <small>Bright Future SMS</small>
        </div>
      </div>
    </div>
    
    <div class="sidebar-menu">
      <a href="#top" class="menu-item active" id="dashboardLink">
        <i class="fas fa-chart-line"></i>
        <span>Dashboard</span>
      </a>
      <a href="#schools" class="menu-item" id="schoolsLink">
        <i class="fas fa-school"></i>
        <span>Schools</span>
      </a>
      <a href="#" class="menu-item" onclick="openModal(); return false;">
        <i class="fas fa-plus-circle"></i>
        <span>Add School</span>
      </a>
      <a href="index.php?p=logout" class="menu-item">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </a>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content" id="top">
    
    <!-- Top Bar -->
    <div class="top-bar">
      <div>
        <h1>
          <i class="fas fa-chart-pie"></i>
          Super Admin Dashboard
        </h1>
      </div>
      
      <div style="display: flex; align-items: center; gap: 20px;">
        <div class="user-profile">
          <div class="user-avatar">SA</div>
          <div class="user-info">
            <h4>Super Administrator</h4>
            <p>System Manager</p>
          </div>
        </div>
        <a href="index.php?p=logout" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i>
          Logout
        </a>
      </div>
    </div>

    <!-- Alerts -->
  <?php if ($successMsg): ?>
      <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <div><?= $successMsg ?></div>
      </div>
    <?php endif; ?>

    <?php if ($errorMsg): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <div><?= $errorMsg ?></div>
      </div>
  <?php endif; ?>

    <!-- Statistics -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon schools">
          <i class="fas fa-school"></i>
        </div>
        <div class="stat-info">
          <h3><?= $total_schools ?></h3>
          <p>Total Schools</p>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon students">
          <i class="fas fa-user-graduate"></i>
        </div>
        <div class="stat-info">
          <h3><?= $total_students ?></h3>
          <p>Total Students</p>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon teachers">
          <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="stat-info">
          <h3><?= $total_teachers ?></h3>
          <p>Total Teachers</p>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-icon admins">
          <i class="fas fa-user-shield"></i>
        </div>
        <div class="stat-info">
          <h3><?= $total_admins ?></h3>
          <p>School Admins</p>
        </div>
      </div>
    </div>

    <!-- Schools Section -->
    <div class="content-card" id="schools">
      <div class="card-header">
        <h2>
          <i class="fas fa-school"></i>
          Registered Schools
        </h2>
        <button class="btn btn-primary" onclick="openModal()">
          <i class="fas fa-plus"></i>
          Add New School
        </button>
      </div>

      <div class="schools-grid">
    <?php foreach ($schools as $school): ?>
          <div class="school-card">
            <div class="school-card-header">
              <div class="school-logo">
                <?= strtoupper(substr($school['name'], 0, 1)) ?>
              </div>
              <h3><?= htmlspecialchars($school['name']) ?></h3>
              <span class="school-id">#<?= $school['id'] ?></span>
            </div>

            <div class="school-info">
              <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <span><?= htmlspecialchars($school['address']) ?: 'No address' ?></span>
              </div>
              <div class="info-item">
                <i class="fas fa-phone"></i>
                <span><?= htmlspecialchars($school['phone']) ?: 'No phone' ?></span>
              </div>
              <div class="info-item">
                <i class="fas fa-envelope"></i>
                <span><?= htmlspecialchars($school['email']) ?: 'No email' ?></span>
              </div>
            </div>

        <?php if($_SESSION['uid']=="SA1757076406"){ ?>  
              <div class="school-actions">
                <a href="manage_school.php?id=<?= $school['id'] ?>" class="btn btn-success btn-sm">
                  <i class="fas fa-cog"></i>
                  Manage
                </a>
                <a href="#" class="btn btn-info btn-sm">
                  <i class="fas fa-eye"></i>
                  View
                </a>
              </div>
        <?php } ?>
          </div>
    <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Add School Modal -->
  <div class="modal" id="addSchoolModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>
          <i class="fas fa-plus-circle"></i>
          Add New School
        </h2>
        <button class="modal-close" onclick="closeModal()">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <div class="modal-body">
  <form method="POST">
          <div class="section-title">
            <i class="fas fa-school"></i>
            School Information
          </div>

          <div class="form-grid">
            <div class="form-group full-width">
              <label>
                <i class="fas fa-building"></i>
                School Name *
              </label>
              <input type="text" name="school_name" placeholder="Enter school name" required>
            </div>

            <div class="form-group">
              <label>
                <i class="fas fa-envelope"></i>
                School Email *
              </label>
              <input type="email" name="email" placeholder="school@example.com" required>
            </div>

            <div class="form-group">
              <label>
                <i class="fas fa-phone"></i>
                School Phone
              </label>
              <input type="text" name="phone" placeholder="Enter phone number">
            </div>

            <div class="form-group full-width">
              <label>
                <i class="fas fa-map-marker-alt"></i>
                School Address
              </label>
              <textarea name="address" placeholder="Enter school address"></textarea>
            </div>
          </div>

          <div class="section-title">
            <i class="fas fa-user-shield"></i>
            Principal Information (School Admin)
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label>
                <i class="fas fa-user"></i>
                First Name *
              </label>
              <input type="text" name="admin_fname" placeholder="First name" required>
            </div>

            <div class="form-group">
              <label>
                <i class="fas fa-user"></i>
                Last Name *
              </label>
              <input type="text" name="admin_lname" placeholder="Last name" required>
            </div>

            <div class="form-group">
              <label>
                <i class="fas fa-calendar"></i>
                Date of Birth *
              </label>
    <input type="date" name="admin_dob" required>
            </div>

            <div class="form-group">
              <label>
                <i class="fas fa-venus-mars"></i>
                Gender *
              </label>
    <select name="admin_gender" required>
      <option value="">Select Gender</option>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
    </select>
            </div>

            <div class="form-group">
              <label>
                <i class="fas fa-phone"></i>
                Phone Number *
              </label>
              <input type="text" name="admin_phone" placeholder="Phone number" required>
            </div>

            <div class="form-group full-width">
              <label>
                <i class="fas fa-home"></i>
                Address
              </label>
              <textarea name="admin_address" placeholder="Enter address"></textarea>
            </div>
          </div>

          <div style="margin-top: 30px; display: flex; gap: 15px;">
            <button type="submit" name="add_school" class="btn btn-primary" style="flex: 1;">
              <i class="fas fa-check"></i>
              Create School
            </button>
            <button type="button" class="btn" onclick="closeModal()" style="background: var(--light); color: var(--dark);">
              <i class="fas fa-times"></i>
              Cancel
            </button>
          </div>
  </form>
      </div>
    </div>
  </div>

  <script>
    function openModal() {
      document.getElementById('addSchoolModal').classList.add('show');
    }

    function closeModal() {
      document.getElementById('addSchoolModal').classList.remove('show');
    }

    // Close modal on outside click
    document.getElementById('addSchoolModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeModal();
      }
    });

    // Close alert after 5 seconds
    setTimeout(() => {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.3s ease';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 300);
      });
    }, 5000);

    // Handle menu item clicks for active state
    document.querySelectorAll('.sidebar-menu .menu-item').forEach(item => {
      item.addEventListener('click', function(e) {
        // Only handle navigation links (not logout or modal)
        if (this.getAttribute('href') === '#top' || this.getAttribute('href') === '#schools') {
          // Remove active class from all menu items
          document.querySelectorAll('.sidebar-menu .menu-item').forEach(i => i.classList.remove('active'));
          // Add active class to clicked item
          this.classList.add('active');
        }
      });
    });

    // Update active menu item based on scroll position
    window.addEventListener('scroll', function() {
      const scrollPosition = window.scrollY + 200;
      const schoolsSection = document.getElementById('schools');
      
      if (schoolsSection && scrollPosition >= schoolsSection.offsetTop) {
        document.querySelectorAll('.sidebar-menu .menu-item').forEach(i => i.classList.remove('active'));
        document.getElementById('schoolsLink').classList.add('active');
      } else {
        document.querySelectorAll('.sidebar-menu .menu-item').forEach(i => i.classList.remove('active'));
        document.getElementById('dashboardLink').classList.add('active');
      }
    });
  </script>
</body>
</html>
