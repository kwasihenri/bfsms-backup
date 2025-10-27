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
    <title>Exam Results - Parent Portal</title>
    <link rel="shortcut icon" href="../images/bright-future-logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .results-filter {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
        }

        .filter-group select {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            background: white;
            transition: all 0.3s ease;
        }

        .filter-group select:focus {
            outline: none;
            border-color: var(--primary);
        }

        .result-table {
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .result-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .result-table th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        .result-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .result-table tr:hover {
            background: var(--light);
        }

        .marks-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
        }

        .marks-badge.excellent {
            background: #d1fae5;
            color: #065f46;
        }

        .marks-badge.good {
            background: #dbeafe;
            color: #1e40af;
        }

        .marks-badge.average {
            background: #fef3c7;
            color: #92400e;
        }

        .marks-badge.poor {
            background: #fee2e2;
            color: #991b1b;
        }

        .marks-badge.na {
            background: #f1f5f9;
            color: #64748b;
        }

        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .summary-item {
            text-align: center;
            padding: 15px;
            background: var(--light);
            border-radius: 8px;
        }

        .summary-item h4 {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .summary-item p {
            font-size: 12px;
            color: var(--gray);
        }

        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray);
        }

        .no-results i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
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
            <a href="results.php" class="menu-item active">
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
                    <i class="fas fa-chart-bar"></i>
                    Exam Results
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
        $sql = "SELECT s.* FROM students s 
                INNER JOIN parent_student ps ON s.id = ps.student_id 
                WHERE ps.parent_id = '$parent_id' AND s.school_id = '$schoolId'";
        $children_result = mysqli_query($conn, $sql);
        
        // Get selected student ID
        $selected_student_id = isset($_GET['student_id']) ? $_GET['student_id'] : '';
        if (empty($selected_student_id) && mysqli_num_rows($children_result) > 0) {
            $first_child = mysqli_fetch_assoc($children_result);
            $selected_student_id = $first_child['id'];
            mysqli_data_seek($children_result, 0);
        }
        ?>

        <!-- Filter -->
        <div class="results-filter">
            <div class="filter-group">
                <label>Select Child</label>
                <select id="studentSelect" onchange="window.location.href='results.php?student_id='+this.value">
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
            <div class="filter-group">
                <label>&nbsp;</label>
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i>
                    Print Results
                </button>
            </div>
        </div>

        <?php if (!empty($selected_student_id)): 
            // Get student details
            $student_query = "SELECT * FROM students WHERE id='$selected_student_id'";
            $student_result = mysqli_query($conn, $student_query);
            $student = mysqli_fetch_assoc($student_result);
            
            // Get all exams for this student
            $exams_query = "SELECT DISTINCT e.exam_id, e.exam_title, e.class, e.section, e.timestamp 
                           FROM exams e 
                           WHERE e.class = '{$student['class']}' 
                           AND e.section = '{$student['section']}' 
                           AND e.school_id = '$schoolId'
                           ORDER BY e.timestamp DESC";
            $exams_result = mysqli_query($conn, $exams_query);
        ?>

        <!-- Student Info Card -->
        <div class="content-card">
            <div class="card-header">
                <h2>
                    <i class="fas fa-user-graduate"></i>
                    Student Information
                </h2>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div>
                    <strong>Name:</strong> <?php echo htmlspecialchars($student['fname'] . ' ' . $student['lname']); ?>
                </div>
                <div>
                    <strong>Class:</strong> <?php echo htmlspecialchars($student['class'] . ' - ' . $student['section']); ?>
                </div>
                <div>
                    <strong>Roll No:</strong> <?php echo htmlspecialchars($student['id']); ?>
                </div>
            </div>
        </div>

        <?php if (mysqli_num_rows($exams_result) > 0): ?>
            <?php while ($exam = mysqli_fetch_assoc($exams_result)): 
                // Get marks for this exam
                $marks_query = "SELECT m.*, e.subject, e.total_marks, e.passing_marks 
                               FROM marks m 
                               INNER JOIN exams e ON m.exam_id = e.exam_id AND m.subject = e.subject
                               WHERE m.student_id = '$selected_student_id' 
                               AND m.exam_id = '{$exam['exam_id']}'
                               AND m.school_id = '$schoolId'";
                $marks_result = mysqli_query($conn, $marks_query);
                
                if (mysqli_num_rows($marks_result) > 0):
                    // Calculate summary
                    $total_marks_obtained = 0;
                    $total_marks_possible = 0;
                    $subjects_count = 0;
                    $passed_count = 0;
                    
                    mysqli_data_seek($marks_result, 0);
                    while ($mark = mysqli_fetch_assoc($marks_result)) {
                        if (is_numeric($mark['marks'])) {
                            $total_marks_obtained += (float)$mark['marks'];
                            $total_marks_possible += (float)$mark['total_marks'];
                            $subjects_count++;
                            if ((float)$mark['marks'] >= (float)$mark['passing_marks']) {
                                $passed_count++;
                            }
                        }
                    }
                    
                    $percentage = $total_marks_possible > 0 ? round(($total_marks_obtained / $total_marks_possible) * 100, 2) : 0;
            ?>
            
            <!-- Exam Results Card -->
            <div class="content-card">
                <div class="card-header">
                    <h2>
                        <i class="fas fa-file-alt"></i>
                        <?php echo htmlspecialchars($exam['exam_title']); ?>
                    </h2>
                    <span style="color: var(--gray); font-size: 14px;">
                        <?php echo date('d M, Y', strtotime($exam['timestamp'])); ?>
                    </span>
                </div>

                <!-- Summary -->
                <div class="summary-card">
                    <h3 style="margin-bottom: 10px; color: var(--dark);">Performance Summary</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <h4><?php echo $total_marks_obtained; ?>/<?php echo $total_marks_possible; ?></h4>
                            <p>Total Marks</p>
                        </div>
                        <div class="summary-item">
                            <h4><?php echo $percentage; ?>%</h4>
                            <p>Percentage</p>
                        </div>
                        <div class="summary-item">
                            <h4><?php echo $passed_count; ?>/<?php echo $subjects_count; ?></h4>
                            <p>Subjects Passed</p>
                        </div>
                        <div class="summary-item">
                            <h4><?php 
                                if ($percentage >= 90) echo 'A+';
                                elseif ($percentage >= 80) echo 'A';
                                elseif ($percentage >= 70) echo 'B';
                                elseif ($percentage >= 60) echo 'C';
                                elseif ($percentage >= 50) echo 'D';
                                else echo 'F';
                            ?></h4>
                            <p>Grade</p>
                        </div>
                    </div>
                </div>

                <!-- Marks Table -->
                <div class="result-table">
                    <table class='notranslate'
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Marks Obtained</th>
                                <th>Total Marks</th>
                                <th>Passing Marks</th>
                                <th>Percentage</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            mysqli_data_seek($marks_result, 0);
                            while ($mark = mysqli_fetch_assoc($marks_result)):
                                if (is_numeric($mark['marks'])) {
                                    $subject_percentage = ($mark['marks'] / $mark['total_marks']) * 100;
                                    $passed = $mark['marks'] >= $mark['passing_marks'];
                                    
                                    if ($subject_percentage >= 80) $badge_class = 'excellent';
                                    elseif ($subject_percentage >= 60) $badge_class = 'good';
                                    elseif ($subject_percentage >= 40) $badge_class = 'average';
                                    else $badge_class = 'poor';
                                } else {
                                    $badge_class = 'na';
                                    $subject_percentage = 0;
                                    $passed = false;
                                }
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($mark['subject']); ?></strong></td>
                                <td><?php echo is_numeric($mark['marks']) ? $mark['marks'] : 'N/A'; ?></td>
                                <td><?php echo $mark['total_marks']; ?></td>
                                <td><?php echo $mark['passing_marks']; ?></td>
                                <td><?php echo is_numeric($mark['marks']) ? round($subject_percentage, 2) . '%' : 'N/A'; ?></td>
                                <td>
                                    <span class="marks-badge <?php echo $badge_class; ?>">
                                        <?php echo $passed ? 'Pass' : (is_numeric($mark['marks']) ? 'Fail' : 'N/A'); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php 
                endif;
            endwhile; 
            ?>

        <?php else: ?>
            <div class="content-card">
                <div class="no-results">
                    <i class="fas fa-file-alt"></i>
                    <p>No exam results available yet</p>
                    <small>Results will appear here once exams are conducted and marks are published</small>
                </div>
            </div>
        <?php endif; ?>

        <?php else: ?>
            <div class="content-card">
                <div class="no-results">
                    <i class="fas fa-child"></i>
                    <p>No student selected</p>
                    <small>Please select a child to view their results</small>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script src="script.js"></script>
</body>
</html>

