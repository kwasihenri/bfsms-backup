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
    <title>Timetable - Parent Portal</title>
    <link rel="shortcut icon" href="../images/bright-future-logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .timetable-container {
            overflow-x: auto;
        }

        .timetable {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }

        .timetable th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
        }

        .timetable td {
            padding: 15px;
            border: 1px solid var(--border);
            text-align: center;
            font-size: 14px;
        }

        .timetable td.time-cell {
            background: var(--light);
            font-weight: 600;
            color: var(--primary);
        }

        .timetable td.subject-cell {
            background: white;
            transition: all 0.3s ease;
        }

        .timetable td.subject-cell:hover {
            background: rgba(99, 102, 241, 0.05);
            transform: scale(1.02);
        }

        .filter-group {
            margin-bottom: 20px;
        }

        .filter-group select {
            width: 100%;
            max-width: 300px;
            padding: 10px 15px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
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
            <a href="timetable.php" class="menu-item active">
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
                    <i class="fas fa-clock"></i>
                    Class Timetable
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
        // Get all children
        $sql = "SELECT s.* FROM students s 
                INNER JOIN parent_student ps ON s.id = ps.student_id 
                WHERE ps.parent_id = '$parent_id' AND s.school_id = '$schoolId'";
        $children_result = mysqli_query($conn, $sql);
        
        $selected_student_id = isset($_GET['student_id']) ? $_GET['student_id'] : '';
        if (empty($selected_student_id) && mysqli_num_rows($children_result) > 0) {
            $first_child = mysqli_fetch_assoc($children_result);
            $selected_student_id = $first_child['id'];
            mysqli_data_seek($children_result, 0);
        }
        ?>

        <!-- Filter -->
        <div class="content-card">
            <div class="filter-group">
                <label>Select Child</label>
                <select id="studentSelect" onchange="window.location.href='timetable.php?student_id='+this.value">
                    <option value="">Choose a child</option>
                    <?php
                    mysqli_data_seek($children_result, 0);
                    while ($child = mysqli_fetch_assoc($children_result)) {
                        $selected = ($child['id'] == $selected_student_id) ? 'selected' : '';
                        echo "<option value='{$child['id']}' $selected>{$child['fname']} {$child['lname']} - {$child['class']}</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <?php if (!empty($selected_student_id)): 
            $student_query = "SELECT * FROM students WHERE id='$selected_student_id'";
            $student_result = mysqli_query($conn, $student_query);
            $student = mysqli_fetch_assoc($student_result);
            
            $timetable_query = "SELECT * FROM time_table 
                               WHERE class = '{$student['class']}' 
                               AND section = '{$student['section']}'
                               AND school_id = '$schoolId'
                               ORDER BY start_time ASC";
            $timetable_result = mysqli_query($conn, $timetable_query);
        ?>

        <div class="content-card">
            <div class="card-header">
                <h2>
                    <i class="fas fa-table"></i>
                    Timetable for <?php echo htmlspecialchars($student['fname'] . ' ' . $student['lname']); ?>
                </h2>
                <span style="color: var(--gray);">
                    Class: <?php echo htmlspecialchars($student['class'] . ' - ' . $student['section']); ?>
                </span>
            </div>

            <?php if (mysqli_num_rows($timetable_result) > 0): ?>
                <div class="timetable-container">
                    <table class="timetable">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Monday</th>
                                <th>Tuesday</th>
                                <th>Wednesday</th>
                                <th>Thursday</th>
                                <th>Friday</th>
                                <th>Saturday</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($slot = mysqli_fetch_assoc($timetable_result)): ?>
                            <tr>
                                <td class="time-cell">
                                    <?php echo htmlspecialchars($slot['start_time']) . ' - ' . htmlspecialchars($slot['end_time']); ?>
                                </td>
                                <td class="subject-cell"><?php echo htmlspecialchars($slot['mon'] ?: '-'); ?></td>
                                <td class="subject-cell"><?php echo htmlspecialchars($slot['tue'] ?: '-'); ?></td>
                                <td class="subject-cell"><?php echo htmlspecialchars($slot['wed'] ?: '-'); ?></td>
                                <td class="subject-cell"><?php echo htmlspecialchars($slot['thu'] ?: '-'); ?></td>
                                <td class="subject-cell"><?php echo htmlspecialchars($slot['fri'] ?: '-'); ?></td>
                                <td class="subject-cell"><?php echo htmlspecialchars($slot['sat'] ?: '-'); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>No timetable available</p>
                    <small>The class timetable has not been created yet</small>
                </div>
            <?php endif; ?>
        </div>

        <?php else: ?>
            <div class="content-card">
                <div class="empty-state">
                    <i class="fas fa-child"></i>
                    <p>No student selected</p>
                    <small>Please select a child to view their timetable</small>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script src="script.js"></script>
</body>
</html>

