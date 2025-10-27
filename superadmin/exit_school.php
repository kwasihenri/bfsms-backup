<?php
if(session_status()===PHP_SESSION_NONE){
    session_start();
}

// Remove school view session
unset($_SESSION['viewing_school']);

header("Location: index.php");
exit;
