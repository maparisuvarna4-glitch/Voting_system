<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navbar for index (root) has slightly different links than includes/header which is for subpages 
     But to keep it simple, we can copy the navbar or include a root-specific header. 
     For simplicity in this mini-project, I'll inline the simple nav or adjust the paths. 
     Let's use absolute paths or adjustments. 
     Actually, let's just make a simple one here since includes/header.php uses "../" which assumes it's included from 'pages/'.
-->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="index.php">Voting System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">Home</a>
        </li>
        <?php if(isset($_SESSION['user_id'])): ?>
            <li class="nav-item">
            <a class="nav-link" href="pages/vote.php">Vote</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="pages/result.php">Results</a>
            </li>
            <li class="nav-item">
            <a class="nav-link btn btn-danger text-white btn-sm ms-2" href="pages/logout.php">Logout</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
            <a class="nav-link" href="pages/register.php">Register</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="pages/login.php">Login</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container text-center mt-5">
    <div class="jumbotron">
        <h1 class="display-4">Welcome to Online Voting System</h1>
        <p class="lead">Cast your vote securely and easily from anywhere.</p>
        <hr class="my-4">
        <p>Register today to participate in the upcoming elections.</p>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a class="btn btn-primary btn-lg" href="pages/register.php" role="button">Register Now</a>
            <a class="btn btn-secondary btn-lg" href="pages/login.php" role="button">Login</a>
        <?php else: ?>
            <a class="btn btn-success btn-lg" href="pages/vote.php" role="button">Go to Vote</a>
        <?php endif; ?>
    </div>
</div>

<footer class="bg-light text-center text-lg-start mt-5 fixed-bottom">
  <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
    © 2023 Online Voting System | Designed for College Project
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
