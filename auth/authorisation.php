<?php
require '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $b_day = (int)($_POST['birthday_day'] ?? 0);
    $b_month = (int)($_POST['birthday_month'] ?? 0);

    if (empty($username) || empty($email) || empty($password) || $b_day < 1 || $b_day > 31 || $b_month < 1 || $b_month > 12) {
        header("Location: ../register.html?error=empty_fields");
        exit();
    }

    if ($password !== $confirm_password) {
        header("Location: ../register.html?error=password_mismatch");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO users (username, email, user_password, birthday_day, birthday_month) 
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$username, $email, $hashed_password, $b_day, $b_month]);

        header("Location: ../login.html?registered=true");
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header("Location: ../register.html?error=email_taken");
            exit();
        }
        header("Location: ../register.html?error=server_error");
        exit();
    }
} else {
    // Block direct GET access to this script
    header("Location: ../register.html");
    exit();
}
?>