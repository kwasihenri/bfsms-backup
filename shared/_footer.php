<footer>
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <!-- Insert website logo -->
          <img src="images/bright-future-logo.png" alt="Bright Future Logo">
          <!-- Display visitor count -->
          <p><strong>BRIGHT FUTURE SCHOOL MANAGEMENT SYSTEM</strong></p>
          <p><em>Where Technology Meets Education</em></p>
          <!-- Display time zone -->
          <p>Powered by <strong>Blazone</strong></p>
        </div>
        <div class="col-md-4">
          <p>Time Zone: <?php
              date_default_timezone_set('Africa/Accra'); // Changed timezone to Ghana 'HenriK 360
              $current_time = date('D M d Y H:i:s \G\M\TO (T)');
              echo "<p>$current_time</p>";
          ?></p>
      </div>

        <div class="col-md-4">
          <div class="footer-links">
           
          <p>follow us on</p>
          </div>
          <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f facebook"></i></a>
            <a href="#"><i class="fa-brands fa-x-twitter twitter"></i></a>
            <a href="#"><i class="fab fa-instagram instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in linked-in"></i></a>
          </div>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col-md-12">
          <p>&copy; <?php echo date('Y'); ?> <strong>Bright Future School Management System</strong> - Powered by <a href="#" target="_blank">Blazone</a>. All rights reserved.</p>
        </div>
      </div>
    </div>
  </footer>



  <script src="https://kit.fontawesome.com/a81368914c.js"></script>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="./shared/app.js"></script>
</body>

</html>
