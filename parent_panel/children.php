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
    <title>My Children - Parent Portal</title>
    <link rel="shortcut icon" href="../images/bright-future-logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .child-detail-card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .child-profile-header {
            display: flex;
            gap: 30px;
            align-items: flex-start;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 2px solid var(--border);
        }

        .child-profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 12px;
            overflow: hidden;
            border: 4px solid var(--primary);
            flex-shrink: 0;
        }

        .child-profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .child-profile-info {
            flex: 1;
        }

        .child-profile-info h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .child-profile-info .badges {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge.primary {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }

        .badge.success {
            background: #d1fae5;
            color: #065f46;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .info-item i {
            width: 24px;
            color: var(--primary);
            font-size: 18px;
            margin-top: 2px;
        }

        .info-item .label {
            font-size: 12px;
            color: var(--gray);
            margin-bottom: 4px;
        }

        .info-item .value {
            font-size: 15px;
            font-weight: 600;
            color: var(--dark);
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .action-btn {
            padding: 20px;
            background: white;
            border: 2px solid var(--border);
            border-radius: 12px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .action-btn:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .action-btn i {
            font-size: 32px;
            color: var(--primary);
        }

        .action-btn span {
            font-weight: 600;
            color: var(--dark);
        }
    </style>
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
            <a href="children.php" class="menu-item active">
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
                    <i class="fas fa-child"></i>
                    My Children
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

        <?php
        // Get all children for this parent
        $sql = "SELECT s.*, ps.relation 
                FROM students s 
                INNER JOIN parent_student ps ON s.id = ps.student_id 
                WHERE ps.parent_id = '$parent_id' AND s.school_id = '$schoolId'";
        $children_result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($children_result) > 0):
            while ($child = mysqli_fetch_assoc($children_result)):
                // Get attendance stats
                // Attendance is stored as '1' for present, '0' for absent
                $attendance_query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN attendence = '1' THEN 1 ELSE 0 END) as present
                    FROM attendence 
                    WHERE student_id = '{$child['id']}' AND school_id = '$schoolId'";
                $attendance_result = mysqli_query($conn, $attendance_query);
                $attendance = mysqli_fetch_assoc($attendance_result);
                $attendance_percentage = $attendance['total'] > 0 ? round(($attendance['present'] / $attendance['total']) * 100, 1) : 0;
                
                // Get average marks
                $marks_query = "SELECT AVG(CAST(m.marks AS DECIMAL(5,2))) as avg_marks 
                               FROM marks m 
                               WHERE m.student_id = '{$child['id']}' AND m.school_id = '$schoolId'";
                $marks_result = mysqli_query($conn, $marks_query);
                $marks_data = mysqli_fetch_assoc($marks_result);
                $avg_marks = $marks_data['avg_marks'] ? round($marks_data['avg_marks'], 1) : 'N/A';
                
                // Get guardian info
                $guardian_query = "SELECT * FROM student_guardian WHERE id = '{$child['id']}' AND school_id = '$schoolId' LIMIT 1";
                $guardian_result = mysqli_query($conn, $guardian_query);
                $guardian = mysqli_fetch_assoc($guardian_result);
        ?>

        <!-- Child Detail Card -->
        <div class="child-detail-card">
            <div class="child-profile-header">
                <div class="child-profile-photo">
                    <img src="../studentUploads/<?php echo htmlspecialchars($child['image']); ?>" alt="<?php echo htmlspecialchars($child['fname']); ?>">
                </div>
                <div class="child-profile-info">
                    <h2><?php echo htmlspecialchars($child['fname'] . ' ' . $child['lname']); ?></h2>
                    <div class="badges">
                        <span class="badge primary"><?php echo htmlspecialchars($child['relation']); ?></span>
                        <span class="badge primary">ID: <?php echo htmlspecialchars($child['id']); ?></span>
                        <span class="badge <?php echo $attendance_percentage >= 75 ? 'success' : 'warning'; ?>">
                            Attendance: <?php echo $attendance_percentage; ?>%
                        </span>
                    </div>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <i class="fas fa-school"></i>
                            <div>
                                <div class="label">Class & Section</div>
                                <div class="value"><?php echo htmlspecialchars($child['class'] . ' - ' . $child['section']); ?></div>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-birthday-cake"></i>
                            <div>
                                <div class="label">Date of Birth</div>
                                <div class="value"><?php echo htmlspecialchars($child['dob']); ?></div>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-venus-mars"></i>
                            <div>
                                <div class="label">Gender</div>
                                <div class="value"><?php echo htmlspecialchars($child['gender']); ?></div>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-star"></i>
                            <div>
                                <div class="label">Average Marks</div>
                                <div class="value"><?php echo $avg_marks; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h3 style="margin-bottom: 15px; color: var(--dark);">Contact Information</h3>
            <div class="info-grid" style="margin-bottom: 30px;">
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <div class="label">Phone Number</div>
                        <div class="value"><?php echo htmlspecialchars($child['phone']); ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <div class="label">Email Address</div>
                        <div class="value"><?php echo htmlspecialchars($child['email']); ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <div class="label">Address</div>
                        <div class="value"><?php echo htmlspecialchars($child['address'] . ', ' . $child['city']); ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-user"></i>
                    <div>
                        <div class="label">Father's Name</div>
                        <div class="value"><?php echo htmlspecialchars($child['father']); ?></div>
                    </div>
                </div>
            </div>

            <?php if ($guardian): ?>
            <h3 style="margin-bottom: 15px; color: var(--dark);">Guardian Information</h3>
            <div class="info-grid" style="margin-bottom: 30px;">
                <div class="info-item">
                    <i class="fas fa-user-shield"></i>
                    <div>
                        <div class="label">Guardian Name</div>
                        <div class="value"><?php echo htmlspecialchars($guardian['gname']); ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <div class="label">Guardian Phone</div>
                        <div class="value"><?php echo htmlspecialchars($guardian['gphone']); ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-heart"></i>
                    <div>
                        <div class="label">Relation</div>
                        <div class="value"><?php echo htmlspecialchars($guardian['relation']); ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-home"></i>
                    <div>
                        <div class="label">Guardian Address</div>
                        <div class="value"><?php echo htmlspecialchars($guardian['gaddress'] . ', ' . $guardian['gcity']); ?></div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <h3 style="margin-bottom: 15px; color: var(--dark);">Quick Actions</h3>
            <div class="quick-actions">
                <a href="results.php?student_id=<?php echo $child['id']; ?>" class="action-btn">
                    <i class="fas fa-chart-bar"></i>
                    <span>View Results</span>
                </a>
                <a href="attendance.php?student_id=<?php echo $child['id']; ?>" class="action-btn">
                    <i class="fas fa-calendar-check"></i>
                    <span>View Attendance</span>
                </a>
                <a href="timetable.php?student_id=<?php echo $child['id']; ?>" class="action-btn">
                    <i class="fas fa-clock"></i>
                    <span>View Timetable</span>
                </a>
                <a href="fees.php?student_id=<?php echo $child['id']; ?>" class="action-btn">
                    <i class="fas fa-money-bill"></i>
                    <span>View Fee Status</span>
                </a>
            </div>
        </div>

        <?php 
            endwhile;
        else: 
        ?>
            <div class="content-card">
                <div class="empty-state">
                    <i class="fas fa-users"></i>
                    <p>No children linked to your account</p>
                    <small>Please contact the school administration to link your children to your parent account</small>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script src="script.js"></script>
</body>
</html>

