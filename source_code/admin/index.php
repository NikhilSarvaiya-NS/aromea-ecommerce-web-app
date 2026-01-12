<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login | Aromea</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- AdminLTE style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">

    <?php

    session_start();
    include("../db/connection.php");

    $errors = isset($_SESSION['admin_login_errors']) ? $_SESSION['admin_login_errors'] : [];
    $old = isset($_SESSION['admin_login_old']) ? $_SESSION['admin_login_old'] : [];


    ?>

  <style>
    /* Dark Theme Background */
    body {
      background: linear-gradient(135deg, #0d0d0d, #1a1a1a);
      color: #e6e6e6;
      font-family: 'Source Sans Pro', sans-serif;
    }

    .login-box {
      width: 400px;
      margin: 5% auto;
    }

    .card {
      background-color: #161616;
      color: #ffffff;
      border: none;
      border-radius: 12px;
      box-shadow: 0 6px 25px rgba(0,0,0,0.5);
      animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(-20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .card-header {
      background-color: #0d0d0d;
      border-bottom: 1px solid #1f1f1f;
      text-align: center;
      padding: 20px;
    }

    .card-header img {
      width: 60px;
      margin-bottom: 10px;
    }

    .card-header a {
      color: #ffffff;
      font-size: 1.6rem;
      font-weight: 600;
      display: block;
    }

    .login-box-msg {
      color: #bfbfbf;
      font-size: 14px;
      margin-bottom: 15px;
    }

    .form-control {
      background-color: #1a1a1a;
      border: 1px solid #333;
      color: #fff;
      border-radius: 8px;
      font-size: 15px;
    }

    .form-control:focus {
      border-color: #555;
      box-shadow: none;
    }

    .btn-primary {
      background-color: #0d6efd;
      border-color: #0d6efd;
      font-size: 16px;
      border-radius: 8px;
    }

    .btn-primary:hover {
      background-color: #0b5ed7;
      border-color: #0a58ca;
    }

    .footer-links {
      text-align: center;
      margin-top: 15px;
      font-size: 14px;
    }

    .footer-links a {
      color: #0d6efd;
      text-decoration: none;
    }

    .footer-links a:hover {
      text-decoration: underline;
    }

    /* Subtle glow on hover */
    .form-control:hover {
      border-color: #666;
    }

  </style>
</head>
<body class="hold-transition login-page">

<div class="login-box">
  <!-- Admin Login Card -->
  <div class="card card-outline card-primary">
    <div class="card-header">
      <!-- <img src="dist/img/admin-logo.png" alt="Admin Logo"> -->
      <a href="#" class="brand-text">AromeaAdmin</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Welcome back! Please sign in to continue.</p>

            <form action="admin_login_process.php" method="post">
                <!-- Username or Email -->
                <div class="input-group mb-1">
                    <input type="text" name="username_or_email" class="form-control" placeholder="Username Or Email"
                        value="<?php echo isset($old['username_or_email']) ? htmlspecialchars($old['username_or_email']) : ''; ?>" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>
                <?php if (!empty($errors['username_or_email'])): ?>
                    <small style="color: red; font-size: 13px;">• <?php echo htmlspecialchars($errors['username_or_email']); ?></small>
                <?php endif; ?>

                <!-- Password -->
                <div class="input-group mb-1 mt-2">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                <?php if (!empty($errors['password'])): ?>
                    <small style="color: red; font-size: 13px;">• <?php echo htmlspecialchars($errors['password']); ?></small>
                <?php endif; ?>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-block mt-3">Sign In</button>
            </form>
    </div>
  </div>
</div>
            <?php
                unset($errors);
                unset($old);
                unset($_SESSION['admin_login_errors']);
                unset($_SESSION['admin_login_old']);
			?>

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
