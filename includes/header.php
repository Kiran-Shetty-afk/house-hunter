<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<div class="header sticky-top">
  <nav class="navbar navbar-expand-md navbar-light">
    <a class="navbar-brand" href="index.php">
      <img  class="logo1" src="img/logo.png"/>
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#my-navbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="my-navbar">
      <ul class="navbar-nav">

        <?php
          // Check if user is logged in
          if (!isset($_SESSION["user_id"])) {
        ?>
            <!-- Signup and Login Links (if not logged in) -->
            <li class="nav-item">
              <a class="nav-link" href="#" data-toggle="modal" data-target="#signup-modal">
                <i class="fas fa-user"></i> Signup
              </a>
            </li>
            <div class="nav-vl"></div>
            <li class="nav-item">
              <a class="nav-link" href="#" data-toggle="modal" data-target="#login-modal">
                <i class="fas fa-sign-in-alt"></i> Login
              </a>
            </li>
            <div class="nav-vl"></div>
            <li class="nav-item">
              <a class="nav-link" href="#" data-toggle="modal" data-target="#postPropertyModal">
                <i class="fas fa-plus-square"></i> Post Property
              </a>
            </li>
        <?php
          } else {
        ?>
            <!-- Personalized Greeting, Dashboard, Logout Links (if logged in) -->
            <div class="nav-name">
              Hi, <?php
                $first_name = explode(" ", $_SESSION["full_name"])[0];
                echo htmlspecialchars($first_name); // Display the user's first name
              ?>
            </div>
            <li class="nav-item">
              <a class="nav-link" href="dashboard.php">
                <i class="fas fa-user"></i> Dashboard
              </a>
            </li>
            <div class="nav-vl"></div>
            <li class="nav-item">
              <a class="nav-link" href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
              </a>
            </li>
            <div class="nav-vl"></div>
            <li class="nav-item">
              <a class="nav-link" href="#" data-toggle="modal" data-target="#postPropertyModal">
                <i class="fas fa-plus-square"></i> Post Property
              </a>
            </li>
        <?php
          }
        ?>
      </ul>
    </div>
  </nav>
</div>

<!-- Loading screen -->
<div id="loading"></div>

<!-- Post Property Modal (for non-logged-in users)
<div class="modal fade" id="postPropertyModal" tabindex="-1" role="dialog" aria-labelledby="postPropertyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="postPropertyModalLabel">Login Required</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>You need to be logged in to post a property. Please login or signup to proceed.</p>
        <a href="#" class="btn btn-primary" data-toggle="modal" data-target="#login-modal">Login</a>
        <a href="#" class="btn btn-secondary" data-dismiss="modal">Close</a>
      </div>
    </div>
  </div>
</div> -->
