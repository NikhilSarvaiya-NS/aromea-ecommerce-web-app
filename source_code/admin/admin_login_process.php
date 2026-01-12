<?php
session_start();

include("../db/connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username_or_email = trim($_POST['username_or_email']);
    $password = trim($_POST['password']);

    $errors = [];

    // Store old value for repopulation
    $_SESSION['admin_login_old']['username_or_email'] = $username_or_email;

    // Validation
    if (empty($username_or_email)) {
        $errors['username_or_email'] = "Please enter Username or Email";
    }
    if (empty($password)) {
        $errors['password'] = "Please enter Password";
    }

    // If validation fails
    if (!empty($errors)) {
        $_SESSION['admin_login_errors'] = $errors;
        header("Location: index.php");
        exit;
    }

    // Check admin in DB
    $stmt = $conn->prepare("SELECT a_id, a_username, a_email, a_password FROM admins WHERE a_username = ? OR a_email = ?");
    $stmt->bind_param("ss", $username_or_email, $username_or_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        // Verify password
        if ($password==$admin['a_password']){
            $_SESSION['admin'] = [
                'id' => $admin['a_id'],
                'username' => $admin['a_username'],
                'email' => $admin['a_email']
            ];

            // Clear old data after success
            unset($_SESSION['admin_login_old']);
            unset($_SESSION['admin_login_errors']);

            header("Location: dashboard.php");
            exit;
        } else {
            $errors['password'] = "Invalid Password";
        }
    } else {
        $errors['username_or_email'] = "No admin found with this Username or Email";
    }

    // Store errors in session and redirect back
    $_SESSION['admin_login_errors'] = $errors;
    header("Location: index.php");
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>
