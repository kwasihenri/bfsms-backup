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

// Get buses with search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$query = "SELECT * FROM buses WHERE school_id = $school_id";

if ($search) {
    $query .= " AND (bus_title LIKE '%$search%' OR bus_number LIKE '%$search%' OR bus_id LIKE '%$search%')";
}

$query .= " ORDER BY bus_title ASC";

$result = mysqli_query($conn, $query);
$total_buses = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buses - <?= htmlspecialchars($school['name']) ?></title>
  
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
      --pink: #ec4899;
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
      color: var(--pink);
    }

    .header-title p {
      font-size: 14px;
      color: var(--gray);
    }

    .bus-count {
      background: linear-gradient(135deg, var(--pink), #db2777);
      color: white;
      padding: 12px 24px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 4px 15px rgba(236, 72, 153, 0.3);
    }

    /* Search Bar */
    .search-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      margin-bottom: 30px;
    }

    .search-form {
      display: flex;
      gap: 15px;
    }

    .search-input {
      flex: 1;
      padding: 14px 20px;
      border: 2px solid var(--border);
      border-radius: 12px;
      font-size: 15px;
      font-family: 'Inter', sans-serif;
      transition: all 0.3s ease;
    }

    .search-input:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .search-btn {
      padding: 14px 28px;
      border-radius: 12px;
      border: none;
      font-weight: 600;
      font-size: 15px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .search-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }

    .reset-btn {
      padding: 14px 20px;
      border-radius: 12px;
      border: none;
      font-weight: 600;
      cursor: pointer;
      background: var(--light);
      color: var(--gray);
      transition: all 0.3s ease;
    }

    .reset-btn:hover {
      background: var(--border);
    }

    /* Buses Grid */
    .buses-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 20px;
    }

    .bus-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      padding: 0;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
      border: 2px solid transparent;
      overflow: hidden;
    }

    .bus-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
      border-color: var(--pink);
    }

    .bus-header {
      background: linear-gradient(135deg, var(--pink), #db2777);
      padding: 25px;
      display: flex;
      align-items: center;
      gap: 20px;
      position: relative;
      overflow: hidden;
    }

    .bus-header::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -20%;
      width: 200px;
      height: 200px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }

    .bus-icon {
      width: 70px;
      height: 70px;
      border-radius: 14px;
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 32px;
      position: relative;
      z-index: 1;
    }

    .bus-title-section {
      flex: 1;
      position: relative;
      z-index: 1;
    }

    .bus-title-section h3 {
      font-size: 22px;
      font-weight: 700;
      color: white;
      margin-bottom: 5px;
    }

    .bus-id-badge {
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

    .bus-body {
      padding: 25px;
    }

    .bus-info {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .info-row {
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 15px;
      background: var(--light);
      border-radius: 12px;
      transition: all 0.3s ease;
    }

    .info-row:hover {
      background: rgba(236, 72, 153, 0.05);
      transform: translateX(5px);
    }

    .info-icon {
      width: 45px;
      height: 45px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--pink), #db2777);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 18px;
      box-shadow: 0 4px 15px rgba(236, 72, 153, 0.3);
    }

    .info-content {
      flex: 1;
    }

    .info-content h4 {
      font-size: 11px;
      font-weight: 600;
      color: var(--gray);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 5px;
    }

    .info-content p {
      font-size: 16px;
      font-weight: 700;
      color: var(--dark);
      word-break: break-all;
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
    @media (max-width: 768px) {
      body {
        padding: 15px;
      }

      .page-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .search-form {
        flex-direction: column;
      }

      .buses-grid {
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

    /* Animation */
    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .bus-card {
      animation: slideIn 0.4s ease forwards;
    }

    .bus-card:nth-child(1) { animation-delay: 0.1s; }
    .bus-card:nth-child(2) { animation-delay: 0.2s; }
    .bus-card:nth-child(3) { animation-delay: 0.3s; }
    .bus-card:nth-child(4) { animation-delay: 0.4s; }
    .bus-card:nth-child(5) { animation-delay: 0.5s; }
    .bus-card:nth-child(6) { animation-delay: 0.6s; }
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
            <i class="fas fa-bus"></i>
            School Buses
          </h1>
          <p><?= htmlspecialchars($school['name']) ?> - School ID: <?= $school_id ?></p>
        </div>
      </div>
      <div class="bus-count">
        <i class="fas fa-bus-alt"></i>
        <?= $total_buses ?> Bus<?= $total_buses != 1 ? 'es' : '' ?>
      </div>
    </div>

    <!-- Search Bar -->
    <div class="search-card">
      <form method="GET" action="" class="search-form">
        <input 
          type="text" 
          name="search" 
          class="search-input" 
          placeholder="Search by bus title, number or ID..." 
          value="<?= htmlspecialchars($search) ?>"
        >
        <button type="submit" class="search-btn">
          <i class="fas fa-search"></i>
          Search
        </button>
        <?php if ($search): ?>
          <a href="school_buses.php" class="reset-btn">
            <i class="fas fa-redo"></i>
          </a>
        <?php endif; ?>
      </form>
    </div>

    <!-- Buses Grid -->
    <?php if ($total_buses > 0): ?>
      <div class="buses-grid">
        <?php 
        mysqli_data_seek($result, 0);
        while ($row = mysqli_fetch_assoc($result)): 
        ?>
          <div class="bus-card">
            <div class="bus-header">
              <div class="bus-icon">
                <i class="fas fa-bus"></i>
              </div>
              <div class="bus-title-section">
                <h3><?= htmlspecialchars($row['bus_title']) ?></h3>
                <span class="bus-id-badge">
                  <i class="fas fa-id-badge"></i>
                  ID: <?= htmlspecialchars($row['bus_id']) ?>
                </span>
              </div>
            </div>

            <div class="bus-body">
              <div class="bus-info">
                <div class="info-row">
                  <div class="info-icon">
                    <i class="fas fa-hashtag"></i>
                  </div>
                  <div class="info-content">
                    <h4>Bus Number</h4>
                    <p><?= htmlspecialchars($row['bus_number']) ?></p>
                  </div>
                </div>

                <div class="info-row">
                  <div class="info-icon">
                    <i class="fas fa-id-card"></i>
                  </div>
                  <div class="info-content">
                    <h4>Bus ID</h4>
                    <p><?= htmlspecialchars($row['bus_id']) ?></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
<?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <i class="fas fa-bus"></i>
        <h3>No Buses Found</h3>
        <p><?= $search ? 'No buses match your search criteria. Try a different search term.' : 'There are no buses registered for this school yet.' ?></p>
      </div>
    <?php endif; ?>

  </div>
</body>
</html>
