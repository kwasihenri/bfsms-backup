<?php
$schoolId = $_SESSION['school_id'];
$tSql = "SELECT COUNT(*) as total_rows FROM users WHERE role='teacher' AND school_id='$schoolId' ";
$sSql = "SELECT COUNT(*) as total_rows FROM users WHERE role='student' AND school_id='$schoolId' ";
$pSql = "SELECT SUM(amount) as total_rows FROM payrolls WHERE school_id='$schoolId' ";
$nSql = "SELECT COUNT(*) as total_rows FROM notice WHERE school_id='$schoolId' ";
$bSql = "SELECT COUNT(*) as total_rows FROM buses WHERE school_id='$schoolId' ";

$tQuery = mysqli_query($conn, $tSql);
$sQuery = mysqli_query($conn, $sSql);
$pQuery = mysqli_query($conn, $pSql);
$nQuery = mysqli_query($conn, $nSql);
$bQuery = mysqli_query($conn, $bSql);

$tQuery ? $totalTeachers = mysqli_num_rows($tQuery) > 0 ? mysqli_fetch_array($tQuery)["total_rows"] : "0" : "";
$sQuery ? $totalStudents = mysqli_num_rows($sQuery) > 0 ? mysqli_fetch_array($sQuery)["total_rows"] : "0" : "";
$pQuery ? $totalPayrolls = mysqli_num_rows($pQuery) > 0 ? mysqli_fetch_array($pQuery)["total_rows"] : "0" : "";
$nQuery ? $totalNotices = mysqli_num_rows($nQuery) > 0 ? mysqli_fetch_array($nQuery)["total_rows"] : "0" : "";
$bQuery ? $totalBuses = mysqli_num_rows($bQuery) > 0 ? mysqli_fetch_array($bQuery)["total_rows"] : "0" : "";
// echo "<div style='background-color: green'>";
// var_dump($totalTeachers);
// var_dump($totalStudents);
// var_dump($totalPayrolls);
// var_dump($totalNotices);
// var_dump($totalBuses);
// echo "</div>"
?>
<div class="owner home-view">
    <div class="row g-4 mb-1 stat-cards"  style="padding-bottom: max(1rem, 20px);">
        <div class="col-12 col-sm-6 col-lg-3">
            <div onClick="navTo('teachers')" class="card stat-card stat-indigo">
                <div class="stat-bg"></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small text-white-50">Total Teachers</div>
                            <div class="value mt-1"><?php echo $totalTeachers; ?></div>
                        </div>
                        <i class="fa fa-chalkboard-user fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div onClick="navTo('students')" class="card stat-card stat-emerald">
                <div class="stat-bg"></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small text-white-50">Total Students</div>
                            <div class="value mt-1"><?php echo $totalStudents; ?></div>
                        </div>
                        <i class="fa fa-user-graduate fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div onClick="navTo('payrolls')" class="card stat-card stat-sky">
                <div class="stat-bg"></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small text-white-50">Payments (This Month)</div>
                            <div class="value mt-1">¢<?php echo number_format($totalPayrolls, 2); ?></div>
                        </div>
                        <i class="fa fa-receipt fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div onClick="navTo('notices')" class="card stat-card stat-amber">
                <div class="stat-bg"></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="small text-white-50">Notices</div>
                            <div class="value mt-1"><?php echo $totalNotices; ?></div>
                        </div>
                        <i class="fa fa-bullhorn fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-12">
        <div class="row g-4">
            <div class="col-12 col-md-6">
                <div class="card kpi-card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <img src="img/teacher.png" alt="Teachers" class="flex-shrink-0 me-3" style="height:56px; width:auto;">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title mb-1">Total Teachers</h5>
                                <span class="badge bg-primary-soft text-primary">Live</span>
                            </div>
                            <p class="display-6 fw-bold mb-2"><?php echo $totalTeachers; ?></p>
                            <div class="d-flex gap-2">
                                <a href="index.php?v=teachers" class="btn btn-primary btn-sm">See Teachers</a>
                                <a href="index.php?v=payrolls" class="btn btn-outline-success btn-sm">Payments</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="card kpi-card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <img src="img/student.png" alt="Students" class="flex-shrink-0 me-3" style="height:56px; width:auto;">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title mb-1">Total Students</h5>
                                <span class="badge bg-success-soft text-success">Updated</span>
                            </div>
                            <p class="display-6 fw-bold mb-2"><?php echo $totalStudents; ?></p>
                            <div class="d-flex gap-2">
                                <a href="index.php?v=students" class="btn btn-success btn-sm">See Students</a>
                                <a href="index.php?v=attendance" class="btn btn-outline-primary btn-sm">Attendance</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <?php include_once("partials/_quick-actions.php"); ?>
    </div>

    <?php include_once("partials/_quick-actions.php"); ?>
    <script>
        function navTo(pageView){
            // alert("navigating to index.php?v="+pageView);
            const a = document.createElement("a");
            a.href = "index.php?v="+pageView;
            a.click();
        }
    </script>
</div>
