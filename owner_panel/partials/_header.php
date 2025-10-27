<div class="header">
        <nav class="navbar navbar-expand-lg navbar-dark gradient-navbar shadow-sm">
  <div class="container-fluid">
    <!-- <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
      <img src="../images/bright-future-logo.png" alt="Logo" class="me-2" style="height:28px; width:auto;">
      BRIGHT FUTURE
    </a> -->
    <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
        <!-- <i class='bx bx-book-bookmark'></i> -->
        <?php
            $schoolLogoSrc = "../images/bright-future-logo.png";
            if (isset($_SESSION["school"]) && isset($_SESSION["school"]["logo"]) && $_SESSION["school"]["logo"] !== "") {
                $schoolLogoSrc = $_SESSION["school"]["logo"];
            }
        ?>
        <img alt="Logo" class="me-2" style="height:28px; width:auto;" src="<?php echo htmlspecialchars($schoolLogoSrc); ?>">
          <div class="logo-name"><span class="text-warning">
            <?php if(isset($_SESSION["school"])){
                echo $_SESSION["school"]["schoolName"];
                }else{
                    echo "Bright";
                }
            ?>
          </span>
          <!-- <br> -->
          <span class="darkTextColor"> 
          <?php if(isset($_SESSION["school"])){
                echo $_SESSION["school"]["schoolExtension"];
                }else{
                    echo "Future SMS";
                }
            ?>
          </span></div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?v=notices">Notice</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Fee Pay
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="index.php?v=make-payment">Make Payment</a></li>
            <li><a class="dropdown-item" href="index.php?v=payrolls">See Payments</a></li>
            <li><hr class="dropdown-divider"></li>
            <!-- <li><a class="dropdown-item" href="#">Something else here</a></li> -->
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?v=change-password">Change-Password</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?v=logout">Logout</a>
        </li>
      </ul>
      <form class="d-flex align-items-center">
            <div id="oranbyte-google-translator" class="me-2"
              data-default-lang="en"
              data-lang-root-style="code-flag"
              data-lang-list-style="code-flag"
              ></div>

        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>
    </div>
    <!-- Dashboard Header -->
    <section style="display: none;" class="dashboard-header py-4 py-md-5 text-white">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-12 col-lg-8">
            <!-- <h1 class="h3 h-md-2 fw-bold mb-1">Owner Dashboard</h1> -->
            <!-- <p class="mb-0 text-white-50">Monitor your school at a glance and jump into key actions.</p> -->
          </div>
          <div class="col-12 col-lg-4 mt-3 mt-lg-0">
            <div class="input-group">
              <span class="input-group-text bg-white border-0"><i class="fa fa-search text-muted"></i></span>
              <input type="text" class="form-control border-0" placeholder="Search in dashboard...">
              <a href="#" class="btn btn-dark">Search</a>
            </div>
          </div>
        </div>
      </div>
    </section>