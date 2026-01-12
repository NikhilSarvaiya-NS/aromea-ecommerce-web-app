<?php
session_start();
include("db/connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {


    $email_or_username = trim($_POST['email_or_username']);
    $password = trim($_POST['password']);

    

    $errors = [];

    // Store old values for repopulation
    $_SESSION['login_old']['email_or_username'] = $email_or_username;

    // Validate fields
    if (empty($email_or_username)) {
        $errors['email_or_username'] = 'Please enter Email or Username';
    }
    if (empty($password)) {
        $errors['password'] = 'Please enter Password';
    }

    if (!empty($errors)) {  
        $_SESSION['login_errors'] = $errors;
        header("Location: login.php");
        exit;
    }

    // Prepare and execute query
    $sql = "SELECT u_id, u_username, u_email, u_mno, u_password FROM users WHERE u_email = ? OR u_username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $email_or_username, $email_or_username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Verify password
        if (password_verify($password, $row['u_password'])) {
            $_SESSION['user'] = [
                'id' => $row['u_id'],
                'username' => $row['u_username'],
                'email' => $row['u_email'],
                'mno' => $row['u_mno']
            ];
            // Clear old data on success
            unset($_SESSION['login_old']);
            header("Location: index.php");
            exit;
        } else {
            $errors['password'] = 'Invalid Password';
            $_SESSION['login_errors'] = $errors;
            header("Location: login.php");
            exit;
        }
    } else {
        $errors['email_or_username'] = 'No user found with this Email or Username';
        $_SESSION['login_errors'] = $errors;
        header("Location: login.php");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>
