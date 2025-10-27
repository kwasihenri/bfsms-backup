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
    <title>Fee Status - Parent Portal</title>
    <link rel="shortcut icon" href="../images/bright-future-logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .fee-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .fee-table {
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .fee-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .fee-table th {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        .fee-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .fee-table tr:hover {
            background: var(--light);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
        }

        .status-badge.paid {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.overdue {
            background: #fee2e2;
            color: #991b1b;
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
            <a href="timetable.php" class="menu-item">
                <i class="fas fa-clock"></i>
                <span>Time Table</span>
            </a>
            <a href="notices.php" class="menu-item">
                <i class="fas fa-bell"></i>
                <span>Notices</span>
            </a>
            <a href="fees.php" class="menu-item active">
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
                    <i class="fas fa-money-bill"></i>
                    Fee Status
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
                <select id="studentSelect" onchange="window.location.href='fees.php?student_id='+this.value" style="width: 100%; max-width: 300px; padding: 10px 15px; border: 2px solid var(--border); border-radius: 8px; font-size: 14px;">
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
            
            $fee_query = "SELECT * FROM fee_record 
                         WHERE id = '$selected_student_id' 
                         AND school_id = '$schoolId'
                         ORDER BY timestamp DESC";
            $fee_result = mysqli_query($conn, $fee_query);
            
            // Calculate totals
            $total_amount = 0;
            $total_paid = 0;
            $total_balance = 0;
            
            mysqli_data_seek($fee_result, 0);
            while ($fee = mysqli_fetch_assoc($fee_result)) {
                $total_amount += $fee['total'];
                $total_paid += $fee['paid'];
                $total_balance += $fee['balance'];
            }
        ?>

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
        <div class="fee-summary">
            <div class="summary-box total">
                <div class="icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h3>Gh₵<?php echo number_format($total_amount, 2); ?></h3>
                <p>Total Amount</p>
            </div>
            <div class="summary-box present">
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Gh₵<?php echo number_format($total_paid, 2); ?></h3>
                <p>Total Paid</p>
            </div>
            <div class="summary-box absent">
                <div class="icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <h3>Gh₵<?php echo number_format($total_balance, 2); ?></h3>
                <p>Balance Due</p>
            </div>
        </div>

        <!-- Fee Records -->
        <div class="content-card">
            <div class="card-header">
                <h2>
                    <i class="fas fa-list"></i>
                    Fee Payment History
                </h2>
            </div>

            <?php if (mysqli_num_rows($fee_result) > 0): ?>
                <div class="fee-table">
                    <table class='notranslate'
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Total Amount</th>
                                <th>Paid Amount</th>
                                <th>Balance</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            mysqli_data_seek($fee_result, 0);
                            while ($fee = mysqli_fetch_assoc($fee_result)):
                                $status = $fee['balance'] == 0 ? 'paid' : 'pending';
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($fee['month']); ?></strong></td>
                                <td>Gh₵<?php echo number_format($fee['total'], 2); ?></td>
                                <td>Gh₵<?php echo number_format($fee['paid'], 2); ?></td>
                                <td>Gh₵<?php echo number_format($fee['balance'], 2); ?></td>
                                <td><?php echo date('d M, Y', strtotime($fee['timestamp'])); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $status; ?>">
                                        <?php echo ucfirst($status); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <p>No fee records available</p>
                    <small>Fee payment history will appear here</small>
                </div>
            <?php endif; ?>
        </div>

        <?php else: ?>
            <div class="content-card">
                <div class="empty-state">
                    <i class="fas fa-child"></i>
                    <p>No student selected</p>
                    <small>Please select a child to view their fee status</small>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script src="script.js"></script>
</body>
</html>

