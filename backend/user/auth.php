<?php
session_start();
include "../config/db.php";

$action = $_GET['action'] ?? '';

/*
---------------------------------------------
REGISTER
---------------------------------------------
*/
if ($action === "register" && $_SERVER['REQUEST_METHOD'] === "POST") {

    $u_uname       = trim($_POST['u_uname'] ?? "");
    $u_fname       = trim($_POST['u_fname'] ?? "");
    $u_mname       = trim($_POST['u_mname'] ?? "");
    $u_lname       = trim($_POST['u_lname'] ?? "");
    $u_email       = trim($_POST['u_email'] ?? "");
    $u_password    = $_POST['u_password'] ?? "";
    $u_phonenumber = trim($_POST['u_phonenumber'] ?? "");
    $u_role        = $_POST['u_role'] ?? "customer";

    // Validate required fields
    if (!$u_uname || !$u_fname || !$u_lname || !$u_email || !$u_password || !$u_phonenumber) {
        die("Please fill all required fields.");
    }

    if (!filter_var($u_email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address.");
    }

    // Check if email exists
    $chkEmail = $conn->prepare("SELECT u_id FROM users WHERE u_email=? LIMIT 1");
    $chkEmail->bind_param("s", $u_email);
    $chkEmail->execute();
    $chkEmail->store_result();
    if ($chkEmail->num_rows > 0) die("Email already exists.");

    // Check if username exists
    $chkUser = $conn->prepare("SELECT u_id FROM users WHERE u_uname=? LIMIT 1");
    $chkUser->bind_param("s", $u_uname);
    $chkUser->execute();
    $chkUser->store_result();
    if ($chkUser->num_rows > 0) die("Username already exists.");

    $hashed = password_hash($u_password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users (u_uname, u_fname, u_mname, u_lname, u_email, u_password, u_phonenumber, u_role)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssssssss", $u_uname, $u_fname, $u_mname, $u_lname, $u_email, $hashed, $u_phonenumber, $u_role);

    if ($stmt->execute()) {
        if ($u_role === "admin") {
            header("Location: /restaurant_review/frontend/admin/admin_h.php?register=success");
        } else {
            header("Location: /restaurant_review/frontend/user/login.php?register=success");
        }
        exit;
    } else {
        die("Error: " . $stmt->error);
    }
}

/*
---------------------------------------------
LOGIN
---------------------------------------------
*/
if ($action === "login" && $_SERVER['REQUEST_METHOD'] === "POST") {

    $email    = trim($_POST['u_email'] ?? "");
    $password = $_POST['u_password'] ?? "";

    if (!$email || !$password) die("Email and Password required.");

    $stmt = $conn->prepare("SELECT * FROM users WHERE u_email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) die("User not found.");
    if (!password_verify($password, $user['u_password'])) die("Incorrect password.");

    $_SESSION['user_id'] = $user['u_id'];
    $_SESSION['user_role'] = $user['u_role'];
    $_SESSION['username'] = $user['u_uname'];

    if ($user['u_role'] === "admin") {
        header("Location: /restaurant_review/frontend/admin/admin_h.php");
    } else {
        header("Location: /restaurant_review/frontend/user/user_h.php");
    }
    exit;
}

/*
---------------------------------------------
FORGOT PASSWORD
---------------------------------------------
*/
if ($action === "forgot_password" && $_SERVER['REQUEST_METHOD'] === "POST") {

    $email = trim($_POST['u_email'] ?? "");
    if (!$email) die("Email required.");

    $stmt = $conn->prepare("SELECT u_id FROM users WHERE u_email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) die("Email not found.");

    $token = bin2hex(random_bytes(50));
    $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

    $stmt = $conn->prepare("UPDATE users SET u_reset_token=?, u_reset_expiry=? WHERE u_email=?");
    $stmt->bind_param("sss", $token, $expiry, $email);
    $stmt->execute();

    $resetLink = "http://localhost/restaurant_review/frontend/user/reset_password.php?token=$token";
    $subject = "Password Reset Request";
    $message = "Click this link to reset your password: $resetLink\nLink expires in 1 hour.";
    $headers = "From: no-reply@restaurant_review.com\r\n";

    if (mail($email, $subject, $message, $headers)) {
        echo "Password reset email sent. Check your inbox.";
    } else {
        echo "Failed to send email.";
    }
}

/*
---------------------------------------------
RESET PASSWORD
---------------------------------------------
*/
if ($action === "reset_password" && $_SERVER['REQUEST_METHOD'] === "POST") {

    $token = $_POST['token'] ?? "";
    $new_password = $_POST['u_password'] ?? "";
    $confirm_password = $_POST['u_password_confirm'] ?? "";

    if (!$token || !$new_password || !$confirm_password) die("All fields required.");
    if ($new_password !== $confirm_password) die("Passwords do not match.");

    $stmt = $conn->prepare("SELECT u_id FROM users WHERE u_reset_token=? AND u_reset_expiry > NOW() LIMIT 1");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) die("Invalid or expired token.");

    $hashed = password_hash($new_password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET u_password=?, u_reset_token=NULL, u_reset_expiry=NULL WHERE u_id=?");
    $stmt->bind_param("si", $hashed, $user['u_id']);
    if ($stmt->execute()) {
        echo "Password reset successful. <a href='login.php'>Login here</a>";
        exit;
    } else {
        die("Error: " . $stmt->error);
    }
}

die("Invalid Request.");
?>
