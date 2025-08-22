<?php
  require "controllers/ControllerTemplate.php";
  $controller = new ControllerTemplate();
  $controller->checkEndDate();
?>
<!DOCTYPE html>
<html lang="it" class="h-100">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Sale</title>
  <link href="http://lab.isit100.fe.it:8092/goumri/astavanza/lib/bootstrap.css" rel="stylesheet">

</head>

<body class="h-100 d-flex flex-column">
  <!-- Navigation-->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="mainNav">
      <div class="container">
          <a class="navbar-brand" href="?option=home">Astavanza</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
              Menu
              <i class="fas fa-bars ms-1"></i>
          </button>
          <div class="collapse navbar-collapse" id="navbarResponsive">
              <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0 align-items-center">
                  <li class="nav-item"><a class="nav-link" href="?option=home">Home</a></li>
                  <?php if (empty($_SESSION['userdata'])) : ?>
                    <li class="nav-item"><a class="btn btn-outline-primary" href="?option=register">Sign-up</a></li>
                    <li class="nav-item"><a class="btn btn-primary" href="?option=login">Sign-in</a></li>
                  <?else:?>
                    <?if($_SESSION['userdata']['role'] == 'seller'):?>
                      <li class="nav-item"><a class="nav-link" href="?option=createAuction">Create Auction</a></li>
                    <? else :?>
                      <li class="nav-item"><a class="nav-link" href="?option=seller">Become a seller</a></li>
                    <?endif;?>
                    <?php 
                        $avaCredit = $controller->getCredit();
                    ?>
                    <li class="nav-item text-white"><?= $avaCredit ?>€</li>
                    <li class="nav-item dropdown position-relative">

                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <img src="./lib/icons8-user-48.png" alt="User Image" class="img-brand rounded-circle" style="width: 40px; height: 40px;">
                    </a>
                    <ul class="dropdown-menu p-2 shadow rounded border-0 custom-dropdown" aria-labelledby="userDropdown">
                      <li><p class="text-center text-muted fw-bold fs-6"><?= $_SESSION['userdata']['name'] ?></p></li>
                      <li><a class="dropdown-item" href="?option=dashboard">Dashboard</a></li>
                      <li><a class="dropdown-item d-flex align-items-center" href="?option=login&task=logout"><img class="img-fluid me-2" src="./lib/logout.png" style="width: 20px;">Logout</a></li>
                    </ul>
                  </li>
                  <?endif;?>
              </ul>
          </div>
      </div>
  </nav>
  <!-- message box -->
  <div class="container mt-3" style="flex: 1;">
    <div class="text-center" id="message_box">
      <?php
      if(isset($_SESSION['msg'])){
        if($_SESSION['status'] == 'success'){
          $type = 'alert-success';
        } else {
          $type = 'alert-danger';
        }
        $msg = $_SESSION['msg'];
        echo "<div class='alert {$type}' role='alert'>{$msg}</div>";
        unset($_SESSION['msg']);
        unset($_SESSION['status']);
      } elseif (!empty($msg)) {
        $type = empty($status) ? 'alert-success' : 'alert-danger';
        echo "<div class='alert {$type}' role='alert'>{$msg}</div>";
      }
      ?>
      </div>

      <?php include "views/View{$this->view}.php"; ?>
      

  </div>
  <footer class="bg-dark text-white py-4 mt-4">
    <div class="container">
      <div class="row">
        <!-- Colonna Sinistra -->
        <div class="col-md-4">
          <p>&copy; 2025 AstaAvanza. All rights reserved.</p>
          <p>Easy and secure online auction management</p>
        </div>
        <!-- Colonna Centrale -->
        <div class="col-md-4">
          <ul class="list-unstyled">
            <li><a href="?" class="text-white text-decoration-none">Terms and Conditions</a></li>
            <li><a href="?" class="text-white text-decoration-none">Privacy Policy</a></li>
            <li><a href="?" class="text-white text-decoration-none">Frequently Asked Questions</a></li>
            <li><a href="?" class="text-white text-decoration-none">Contacts</a></li>
          </ul>
        </div>

        <!-- Colonna Destra -->
        <div class="col-md-4">
          <h5>Follow us on:</h5>
          <ul class="list-unstyled d-flex gap-3">
            <li><a href="https://facebook.com" target="_blank" class="text-white"><i class="bi bi-facebook"></i> Facebook</a></li>
            <li><a href="https://twitter.com" target="_blank" class="text-white"><i class="bi bi-twitter"></i> Twitter</a></li>
            <li><a href="https://instagram.com" target="_blank" class="text-white"><i class="bi bi-instagram"></i> Instagram</a></li>
            <li><a href="https://linkedin.com" target="_blank" class="text-white"><i class="bi bi-linkedin"></i> LinkedIn</a></li>
          </ul>
        </div>
      </div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>