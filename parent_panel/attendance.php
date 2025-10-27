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
    <title>Attendance - Parent Portal</title>
    <link rel="shortcut icon" href="../images/bright-future-logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .attendance-filter {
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

        .filter-group select,
        .filter-group input {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            background: white;
            transition: all 0.3s ease;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .attendance-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .summary-box .icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 15px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .summary-box.present .icon {
            background: linear-gradient(135deg, var(--success), #059669);
        }

        .summary-box.absent .icon {
            background: linear-gradient(135deg, var(--danger), #dc2626);
        }

        .summary-box.total .icon {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .summary-box h3 {
            font-size: 32px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .summary-box p {
            font-size: 14px;
            color: var(--gray);
        }

        .attendance-table {
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .attendance-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .attendance-table th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        .attendance-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .attendance-table tr:hover {
            background: var(--light);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
        }

        .status-badge.present {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.absent {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-badge.holiday {
            background: #dbeafe;
            color: #1e40af;
        }

        .chart-container {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .search-box {
            position: relative;
            margin-bottom: 20px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 20px 12px 45px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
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
            <a href="attendance.php" class="menu-item active">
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
                    <i class="fas fa-calendar-check"></i>
                    Attendance Records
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

        // Get month filter
        $selected_month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
        ?>

        <!-- Filter -->
        <div class="attendance-filter">
            <div class="filter-group">
                <label>Select Child</label>
                <select id="studentSelect" onchange="filterAttendance()">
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
                <label>Select Month</label>
                <input type="month" id="monthSelect" value="<?php echo $selected_month; ?>" onchange="filterAttendance()">
            </div>
            <div class="filter-group">
                <label>&nbsp;</label>
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i>
                    Print Report
                </button>
            </div>
        </div>

        <?php if (!empty($selected_student_id)): 
            // Get student details
            $student_query = "SELECT * FROM students WHERE id='$selected_student_id'";
            $student_result = mysqli_query($conn, $student_query);
            $student = mysqli_fetch_assoc($student_result);
            
            // Get attendance records for selected month
            $attendance_query = "SELECT * FROM attendence 
                                WHERE student_id = '$selected_student_id' 
                                AND school_id = '$schoolId'
                                AND DATE_FORMAT(date, '%Y-%m') = '$selected_month'
                                ORDER BY date DESC";
            $attendance_result = mysqli_query($conn, $attendance_query);
            
            // Calculate statistics
            $total_days = 0;
            $present_days = 0;
            $absent_days = 0;
            
            mysqli_data_seek($attendance_result, 0);
            while ($att = mysqli_fetch_assoc($attendance_result)) {
                $total_days++;
                // Attendance is stored as '1' for present, '0' for absent
                if ($att['attendence'] == '1' || strtolower($att['attendence']) == 'present') {
                    $present_days++;
                } else {
                    $absent_days++;
                }
            }
            
            $attendance_percentage = $total_days > 0 ? round(($present_days / $total_days) * 100, 2) : 0;
        ?>

        <!-- Student Info Card -->
        <div class="content-card">
            <div class="card-header">
                <h2>
                    <i class="fas fa-user-graduate"></i>
                    <?php echo htmlspecialchars($student['fname'] . ' ' . $student['lname']); ?>
                </h2>
                <span style="color: var(--gray);">
                    Class: <?php echo htmlspecialchars($student['class'] . ' - ' . $student['section']); ?>
                </span>
            </div>
        </div>

        <!-- Summary -->
        <div class="attendance-summary">
            <div class="summary-box total">
                <div class="icon">
                    <i class="fas fa-calendar"></i>
                </div>
                <h3><?php echo $total_days; ?></h3>
                <p>Total Days</p>
            </div>
            <div class="summary-box present">
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3><?php echo $present_days; ?></h3>
                <p>Present</p>
            </div>
            <div class="summary-box absent">
                <div class="icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <h3><?php echo $absent_days; ?></h3>
                <p>Absent</p>
            </div>
            <div class="summary-box total">
                <div class="icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <h3><?php echo $attendance_percentage; ?>%</h3>
                <p>Attendance Rate</p>
            </div>
        </div>

        <!-- Attendance Chart -->
        <div class="chart-container">
            <h3 style="margin-bottom: 20px; color: var(--dark);">
                <i class="fas fa-chart-pie"></i>
                Attendance Overview - <?php echo date('F Y', strtotime($selected_month . '-01')); ?>
            </h3>
            <div id="attendanceChart" style="height: 300px;"></div>
        </div>

        <!-- Attendance Table -->
        <div class="content-card">
            <div class="card-header">
                <h2>
                    <i class="fas fa-list"></i>
                    Attendance Details
                </h2>
            </div>

            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Search by date..." onkeyup="searchTable('searchInput', 'attendanceTable')">
            </div>

            <?php if (mysqli_num_rows($attendance_result) > 0): ?>
                <div class="attendance-table">
                    <table id="attendanceTable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Status</th>
                                <th>Class</th>
                                <th>Section</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            mysqli_data_seek($attendance_result, 0);
                            while ($att = mysqli_fetch_assoc($attendance_result)):
                                $date = date('d M, Y', strtotime($att['date']));
                                $day = date('l', strtotime($att['date']));
                                // Convert numeric values to text: '1' = present, '0' = absent
                                $status = ($att['attendence'] == '1') ? 'present' : 'absent';
                            ?>
                            <tr>
                                <td><strong><?php echo $date; ?></strong></td>
                                <td><?php echo $day; ?></td>
                                <td>
                                    <span class="status-badge <?php echo $status; ?>">
                                        <?php echo ucfirst($status); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($att['class']); ?></td>
                                <td><?php echo htmlspecialchars($att['section']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>No attendance records found</p>
                    <small>Attendance records for <?php echo date('F Y', strtotime($selected_month . '-01')); ?> will appear here</small>
                </div>
            <?php endif; ?>
        </div>

        <?php else: ?>
            <div class="content-card">
                <div class="empty-state">
                    <i class="fas fa-child"></i>
                    <p>No student selected</p>
                    <small>Please select a child to view their attendance</small>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script>
        function filterAttendance() {
            const studentId = document.getElementById('studentSelect').value;
            const month = document.getElementById('monthSelect').value;
            if (studentId) {
                window.location.href = `attendance.php?student_id=${studentId}&month=${month}`;
            }
        }

        function searchTable(inputId, tableId) {
            const input = document.getElementById(inputId);
            const filter = input.value.toUpperCase();
            const table = document.getElementById(tableId);
            const tr = table.getElementsByTagName('tr');

            for (let i = 0; i < tr.length; i++) {
                const td = tr[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        const txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                
                if (found) {
                    tr[i].style.display = '';
                } else {
                    tr[i].style.display = 'none';
                }
            }
        }

        // Google Charts
        <?php if (!empty($selected_student_id) && $total_days > 0): ?>
        google.charts.load('current', {'packages':['corechart']});
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['Status', 'Days'],
                ['Present', <?php echo $present_days; ?>],
                ['Absent', <?php echo $absent_days; ?>]
            ]);

            var options = {
                title: 'Attendance Distribution',
                colors: ['#10b981', '#ef4444'],
                pieHole: 0.4,
                legend: { position: 'bottom' },
                chartArea: { width: '90%', height: '75%' }
            };

            var chart = new google.visualization.PieChart(document.getElementById('attendanceChart'));
            chart.draw(data, options);
        }
        <?php endif; ?>
    </script>
    <script src="script.js"></script>
</body>
</html>

