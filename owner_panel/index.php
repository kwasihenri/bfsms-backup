<?php
include("../assets/noSessionRedirect.php");
include('./fetch-data/verfyRoleRedirect.php');


error_reporting(0);
?>
<?php
//    if(session_status()===PHP_SESSION_NONE){
//     session_start();
// }
//    $uid=$_SESSION['id'];
    $view = isset($_GET["v"])?$_GET["v"]:"home";
    if($view == "logout"){
        session_unset();
        header('Location: ../login.php');
    }
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="../images/bright-future-logo.png">
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <!-- <link rel="stylesheet" type="text/css" href="css/style.css"> -->
    <title>Bright Future School Management System - Owner Panel - Powered by Blazone</title>
    <link rel="stylesheet" href="../css/oranbyte-google-translator.css">
    <script src="../js/oranbyte-google-translator.js"></script>
</head>

<body>
    <?php include_once("partials/_header.php"); ?>
    <div class="rowbox">
        <?php include_once("partials/_sidebar.php"); ?>
        <section class="main-content">
            <?php if($view=="home"): ?>
                <?php include_once("home-content.php"); ?>
            <?php elseif($view=="teachers"): ?>
                <?php include_once("teachers-content.php"); ?>
            <?php elseif($view=="vt"): ?>
                <?php include_once("view-teacher-content.php"); ?>
            <?php elseif($view=="students"): ?>
                <?php include_once("students-content.php"); ?>
            <?php elseif($view=="vs"): ?>
                <?php include_once("view-student-content.php"); ?>
            <?php elseif($view=="va"): ?>
                <?php include_once("view-attendance.php"); ?>
            <?php elseif($view=="notices"): ?>
                <?php include_once("notices-content.php"); ?>
            <?php elseif($view=="payrolls"):?>
                <?php include_once("payrolls-content.php"); ?>
            <?php elseif($view=="make-payment"): ?>
                <?php include_once("make-payment-content.php"); ?>
            <?php elseif($view=="logout"): ?>
                <?php include_once("logout.php"); ?>
            <?php elseif($view=="change-password"): ?>
                <?php include_once("change-password.php"); ?>
            <?php endif ?>
        </section>
    </div>


    <footer class="text-center bg-body-tertiary">
        <!-- Grid container -->

        <!-- Copyright -->
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
            © <?php echo date('Y'); ?> Copyright: Blazone
            <!-- <a class="text-body" target="_blank" href="https://www.github.com/ProjectsAndPrograms">ProjectsAndPrograms</a> -->
        </div>
    </footer>
    <script type="text/javascript">
        import {
            Ripple,
            initMDB
        } from "mdb-ui-kit";

        initMDB({
            Ripple
        });
    </script>
</body>

</html>