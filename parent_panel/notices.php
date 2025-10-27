<?php include("../assets/noSessionRedirect.php"); ?>
<?php 
    $schoolId = $_SESSION["school_id"];
    include("./verifyRoleRedirect.php"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notices - Parent Portal</title>
    <link rel="shortcut icon" href="../images/bright-future-logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-user-friends"></i>
                <div>
                    <h2>Parent Portal</h2>
                    <small><?php echo isset($_SESSION["school"]["schoolName"]) ? $_SESSION["school"]["schoolName"] : "Bright Future SMS"; ?></small>
                </div>
            </div>
        </div>
        
        <div class="sidebar-menu">
            <a href="index.php" class="menu-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="children.php" class="menu-item">
                <i class="fas fa-child"></i>
                <span>My Children</span>
            </a>
            <a href="results.php" class="menu-item">
                <i class="fas fa-chart-bar"></i>
                <span>Exam Results</span>
            </a>
            <a href="attendance.php" class="menu-item">
                <i class="fas fa-calendar-check"></i>
                <span>Attendance</span>
            </a>
            <a href="timetable.php" class="menu-item">
                <i class="fas fa-clock"></i>
                <span>Time Table</span>
            </a>
            <a href="notices.php" class="menu-item active">
                <i class="fas fa-bell"></i>
                <span>Notices</span>
            </a>
            <a href="fees.php" class="menu-item">
                <i class="fas fa-money-bill"></i>
                <span>Fee Status</span>
            </a>
            <a href="password.php" class="menu-item">
                <i class="fas fa-key"></i>
                <span>Change Password</span>
            </a>
            <a href="logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Top Bar -->
        <div class="top-bar">
            <div>
                <h1>
                    <i class="fas fa-bell"></i>
                    School Notices
                </h1>
            </div>
            
            <div class="user-profile-section">
                <?php
                $parent_id = $_SESSION['uid'];
                $query = "SELECT * FROM parents WHERE id='$parent_id'";
                $result = mysqli_query($conn, $query);
                $parent = mysqli_fetch_assoc($result);
                ?>
                <div class="user-profile">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($parent['fname'], 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <h4><?php echo htmlspecialchars($parent['fname'] . ' ' . $parent['lname']); ?></h4>
                        <p>Parent</p>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>

        <!-- Notices -->
        <div class="content-card">
            <div class="card-header">
                <h2>
                    <i class="fas fa-list"></i>
                    All Notices & Announcements
                </h2>
            </div>

            <div class="notices-list">
                <?php
                $notice_query = "SELECT * FROM notice WHERE school_id = '$schoolId' ORDER BY timestamp DESC";
                $notice_result = mysqli_query($conn, $notice_query);
                
                if (mysqli_num_rows($notice_result) > 0):
                    while ($notice = mysqli_fetch_assoc($notice_result)):
                        $importance_class = $notice['importance'] > 3 ? 'high' : ($notice['importance'] > 1 ? 'medium' : 'low');
                ?>
                    <div class="notice-item <?php echo $importance_class; ?>">
                        <div class="notice-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div class="notice-content">
                            <h4><?php echo htmlspecialchars($notice['title']); ?></h4>
                            <p><?php echo htmlspecialchars($notice['body']); ?></p>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 10px;">
                                <small><?php echo date('d M, Y h:i A', strtotime($notice['timestamp'])); ?></small>
                                <?php if ($notice['role']): ?>
                                    <span style="background: rgba(99, 102, 241, 0.1); color: var(--primary); padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                        For: <?php echo ucfirst($notice['role']); ?>
                                        <?php echo $notice['class'] ? ' - ' . $notice['class'] : ''; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if (!empty($notice['file'])): ?>
                            <a href="../noticeUploads/<?php echo $notice['file']; ?>" class="notice-file" target="_blank" title="Download Attachment">
                                <i class="fas fa-file-download"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php 
                    endwhile;
                else: 
                ?>
                    <div class="empty-state">
                        <i class="fas fa-bell-slash"></i>
                        <p>No notices available</p>
                        <small>School notices and announcements will appear here</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <script src="script.js"></script>
</body>
</html>

