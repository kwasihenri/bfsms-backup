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
    <title>Parent Portal - Bright Future SMS</title>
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
            <a href="index.php" class="menu-item active">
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
            <a href="notices.php" class="menu-item">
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
                    <i class="fas fa-chart-pie"></i>
                    Parent Dashboard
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

        <!-- Children Overview -->
        <div class="stats-grid">
            <?php
            // Get all children for this parent
            $sql = "SELECT s.*, ps.relation 
                    FROM students s 
                    INNER JOIN parent_student ps ON s.id = ps.student_id 
                    WHERE ps.parent_id = '$parent_id' AND s.school_id = '$schoolId'";
            $children_result = mysqli_query($conn, $sql);
            $total_children = mysqli_num_rows($children_result);
            
            // Count total subjects and exams
            $total_subjects = 0;
            $total_exams = 0;
            
            if ($total_children > 0) {
                mysqli_data_seek($children_result, 0);
                while ($child = mysqli_fetch_assoc($children_result)) {
                    // Count subjects for this child
                    $subject_query = "SELECT COUNT(*) as count FROM subjects WHERE class = '{$child['class']}' AND school_id = '$schoolId'";
                    $subject_result = mysqli_query($conn, $subject_query);
                    $subject_data = mysqli_fetch_assoc($subject_result);
                    $total_subjects += $subject_data['count'];
                    
                    // Count exams for this child
                    $exam_query = "SELECT COUNT(*) as count FROM exams WHERE class = '{$child['class']}' AND section = '{$child['section']}' AND school_id = '$schoolId'";
                    $exam_result = mysqli_query($conn, $exam_query);
                    $exam_data = mysqli_fetch_assoc($exam_result);
                    $total_exams += $exam_data['count'];
                }
            }
            ?>
            
            <div class="stat-card">
                <div class="stat-icon children">
                    <i class="fas fa-child"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $total_children; ?></h3>
                    <p>My Children</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon subjects">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $total_subjects; ?></h3>
                    <p>Total Subjects</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon exams">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo $total_exams; ?></h3>
                    <p>Total Exams</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon notices">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="stat-info">
                    <?php
                    $notice_query = "SELECT COUNT(*) as count FROM notice WHERE school_id = '$schoolId' ORDER BY timestamp DESC LIMIT 10";
                    $notice_result = mysqli_query($conn, $notice_query);
                    $notice_data = mysqli_fetch_assoc($notice_result);
                    ?>
                    <h3><?php echo $notice_data['count']; ?></h3>
                    <p>Recent Notices</p>
                </div>
            </div>
        </div>

        <!-- Children Cards -->
        <div class="content-card">
            <div class="card-header">
                <h2>
                    <i class="fas fa-users"></i>
                    My Children
                </h2>
            </div>

            <div class="children-grid">
                <?php
                mysqli_data_seek($children_result, 0);
                while ($child = mysqli_fetch_assoc($children_result)) {
                    // Get attendance percentage
                    // Attendance is stored as '1' for present, '0' for absent
                    $attendance_query = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN attendence = '1' THEN 1 ELSE 0 END) as present
                        FROM attendence 
                        WHERE student_id = '{$child['id']}' AND school_id = '$schoolId'";
                    $attendance_result = mysqli_query($conn, $attendance_query);
                    $attendance = mysqli_fetch_assoc($attendance_result);
                    $attendance_percentage = $attendance['total'] > 0 ? round(($attendance['present'] / $attendance['total']) * 100, 1) : 0;
                    
                    // Get latest marks
                    $marks_query = "SELECT AVG(CAST(m.marks AS DECIMAL(5,2))) as avg_marks 
                                   FROM marks m 
                                   INNER JOIN exams e ON m.exam_id = e.exam_id 
                                   WHERE m.student_id = '{$child['id']}' AND m.school_id = '$schoolId'";
                    $marks_result = mysqli_query($conn, $marks_query);
                    $marks_data = mysqli_fetch_assoc($marks_result);
                    $avg_marks = $marks_data['avg_marks'] ? round($marks_data['avg_marks'], 1) : 'N/A';
                    ?>
                    
                    <div class="child-card">
                        <div class="child-header">
                            <div class="child-photo">
                                <img src="../studentUploads/<?php echo htmlspecialchars($child['image']); ?>" alt="<?php echo htmlspecialchars($child['fname']); ?>">
                            </div>
                            <div class="child-basic-info">
                                <h3><?php echo htmlspecialchars($child['fname'] . ' ' . $child['lname']); ?></h3>
                                <p class="relation"><?php echo htmlspecialchars($child['relation']); ?></p>
                                <span class="student-id">ID: <?php echo htmlspecialchars($child['id']); ?></span>
                            </div>
                        </div>

                        <div class="child-details">
                            <div class="detail-item">
                                <i class="fas fa-school"></i>
                                <div>
                                    <small>Class</small>
                                    <strong><?php echo htmlspecialchars($child['class'] . ' - ' . $child['section']); ?></strong>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-chart-line"></i>
                                <div>
                                    <small>Attendance</small>
                                    <strong class="<?php echo $attendance_percentage >= 75 ? 'success' : 'warning'; ?>">
                                        <?php echo $attendance_percentage; ?>%
                                    </strong>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-star"></i>
                                <div>
                                    <small>Avg. Marks</small>
                                    <strong><?php echo $avg_marks; ?></strong>
                                </div>
                            </div>
                        </div>

                        <div class="child-actions">
                            <a href="results.php?student_id=<?php echo $child['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-chart-bar"></i>
                                View Results
                            </a>
                            <a href="attendance.php?student_id=<?php echo $child['id']; ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-calendar-check"></i>
                                Attendance
                            </a>
                        </div>
                    </div>
                <?php } ?>
                
                <?php if ($total_children == 0) { ?>
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <p>No children linked to your account yet.</p>
                        <small>Please contact the school administration to link your children.</small>
                    </div>
                <?php } ?>
            </div>
        </div>

        <!-- Recent Notices -->
        <div class="content-card">
            <div class="card-header">
                <h2>
                    <i class="fas fa-bell"></i>
                    Recent Notices
                </h2>
                <a href="notices.php" class="btn btn-sm btn-primary">View All</a>
            </div>

            <div class="notices-list">
                <?php
                $notice_query = "SELECT * FROM notice WHERE school_id = '$schoolId' ORDER BY timestamp DESC LIMIT 5";
                $notice_result = mysqli_query($conn, $notice_query);
                
                if (mysqli_num_rows($notice_result) > 0) {
                    while ($notice = mysqli_fetch_assoc($notice_result)) {
                        $importance_class = $notice['importance'] > 3 ? 'high' : ($notice['importance'] > 1 ? 'medium' : 'low');
                        ?>
                        <div class="notice-item <?php echo $importance_class; ?>">
                            <div class="notice-icon">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div class="notice-content">
                                <h4><?php echo htmlspecialchars($notice['title']); ?></h4>
                                <p><?php echo htmlspecialchars(substr($notice['body'], 0, 150)) . (strlen($notice['body']) > 150 ? '...' : ''); ?></p>
                                <small><?php echo date('d M, Y', strtotime($notice['timestamp'])); ?></small>
                            </div>
                            <?php if (!empty($notice['file'])) { ?>
                                <a href="../noticeUploads/<?php echo $notice['file']; ?>" class="notice-file" target="_blank">
                                    <i class="fas fa-file-download"></i>
                                </a>
                            <?php } ?>
                        </div>
                    <?php }
                } else { ?>
                    <div class="empty-state">
                        <i class="fas fa-bell-slash"></i>
                        <p>No notices available</p>
                    </div>
                <?php } ?>
            </div>
        </div>

    </div>

    <script src="script.js"></script>
</body>
</html>

