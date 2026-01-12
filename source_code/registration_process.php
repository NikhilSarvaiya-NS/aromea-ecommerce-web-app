<?php
session_start();
include("db/connection.php");

$errors = [];
$old = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $mno = trim($_POST['mno']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Store old values for form refill
    $old['username'] = $username;
    $old['email'] = $email;
    $old['mno'] = $mno;

    // Validation
    if(empty($username)){
        $errors['username'] = "Username is required";
    }
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['email'] = "Valid email is required";
    }
    if(empty($mno) || !preg_match("/^[0-9]{10}$/", $mno)){
        $errors['mno'] = "Valid 10-digit mobile number is required";
    }
    if(empty($password) || strlen($password) < 8){
        $errors['password'] = "Password must be at least 8 characters";
    }
    if($password !== $confirm_password){
        $errors['confirm_password'] = "Passwords do not match";
    }

    if(empty($errors)){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $t = time();

        $sql = "INSERT INTO users (u_username, u_password, u_email, u_mno, u_time)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $username, $hashedPassword, $email, $mno, $t);

        if(mysqli_stmt_execute($stmt)){

            $u_id = mysqli_insert_id($conn);

            $_SESSION['user'] = [
                'id'     => $u_id,     
                'username' => $username,
                'email' => $email,
                'mno' => $mno
            ];
            header("Location: index.php");
            exit;
        } else {
            $_SESSION['errors']['db'] = "Database error: " . mysqli_error($conn);
            header("Location: registration.php");
            exit;
        }
    } else {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $old;
        header("Location: registration.php");
        exit;
    }
}
else{
    header("Location: registration.php");
    exit;
}
?>