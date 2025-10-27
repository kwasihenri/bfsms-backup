<!-- <aside class="col-12 col-lg-3"> -->
<!-- <aside class="col-12 col-lg-3"> -->
<aside class="side-aside">

    <div class="sidebar" id="sidebar">
        <div class="card sidebar-card p-3 mb-3">
            <div class="d-flex align-items-center mb-3">
                <img src="../images/bright-future-logo.png" style="height:32px" class="me-2" />
                <div>
                    <div class="fw-bold">BRIGHT FUTURE</div>
                    <small class="text-muted">Owner Panel</small>
                </div>
            </div>
            <nav class="nav flex-column sidebar">
                <a class="nav-link active" href="index.php"><i class="fa fa-gauge me-2"></i> Dashboard</a>
                <a class="nav-link" href="index.php?v=students"><i class="fa fa-user-graduate me-2"></i> Students</a>
                <a class="nav-link" href="index.php?v=teachers"><i class="fa fa-chalkboard-user me-2"></i> Teachers</a>
                <a class="nav-link" href="index.php?v=notices"><i class="fa fa-bullhorn me-2"></i> Notices</a>
                <a class="nav-link" href="index.php?v=payrolls"><i class="fa fa-receipt me-2"></i> Payments</a>
                <a class="nav-link" href="index.php?v=make-payment"><i class="fa fa-credit-card me-2"></i> Payroll</a>
                <a class="nav-link" href="index.php?v=change-password"><i class="fa fa-key me-2"></i> Security</a>
            </nav>
        </div>

        <div class="card sidebar-card p-3">
            <div class="d-flex align-items-center mb-2"><i class="fa fa-circle text-success me-2"></i><span class="fw-semibold">System Status</span></div>
            <small class="text-muted">All systems operational</small>
        </div>
    </div>
    <!-- will use this for side bar pull to view later -->
    <div class="sidebar-puller" style="display: none;">
        <i id="puller" class="fa fa-chevron-right puller"></i>
    </div>
</aside>
<script>
    // const puller = document.getElementById("puller");
    // const sidebar = document.getElementById("sidebar");
    // var mobView;
    // puller.addEventListener("click", toggleSidebar);

    // window.addEventListener("resize", () => {
    //     checkAndShowSidebar();
    //     if (mobView) {
    //         // sidebar.style.position = "absolute";
    //         // sidebar.style.top = "-349px"
    //         // sidebar.style.position = "absolute";
    //     }
    // })
    // checkAndShowSidebar();

    // function checkAndShowSidebar() {
    //     if (window.innerWidth < 600) {
    //         if (!sidebar.classList.contains("outview")) {
    //             sidebar.classList.add("outview");
    //         }
    //         mobView = true;
    //     } else {
    //         if (sidebar.classList.contains("outview")) {
    //             sidebar.classList.remove("outview");
    //         }
    //         mobView = false;
    //     }
    // }

    // function toggleSidebar() {
    //     if (sidebar.classList.contains("outview")) {
    //         sidebar.classList.remove("outview");
    //         sidebar.classList.add("inview");
    //     } else {
    //         sidebar.classList.remove("inview");
    //         sidebar.classList.add("outview");
    //     }
    // }
</script>