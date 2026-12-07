<?php
session_start();
include 'database/connect_db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $birthday = (date)($_POST['birthday'] ?? '');
    // $b_day = (int)($_POST['birthday_day'] ?? 0);
    // $b_month = (int)($_POST['birthday_month'] ?? 0);

    if (empty($username) || empty($email) || empty($password) || empty($birthday)) {
        header("Location: ./signup.php?error=empty_fields");
        exit();
    }

    if ($password !== $confirm_password) {
        header("Location: ./signup.php?error=password_mismatch");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare(
            "INSERT INTO users (username, email, user_password, birthday) 
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$username, $email, $hashed_password, $birthday]);

        header("Location: ./signup.php?registered=true");
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header("Location: ./signup.php?error=email_taken");
            exit();
        }
        header("Location: ./signup.php?error=server_error");
        exit();
    }
// } else {
//      // Block direct GET access to this script
//      header("Location: ./signup.php");
//      exit();
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Coffee Roll</title>
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
    <main class="auth-container">
        <h2>Create an Account</h2>
        
        <p id="form-error" style="color: red; display: none;"></p>

        <form id="register-form" action="auth/authorisation.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="8" required>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <label>Birthday</label>
            <div class="birthday-inputs">
                <input type="date" id="birthday" name="birthday" required>
            </div>

            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Log in here</a></p>
    </main>

    <script src="register.js"></script>
</body>
</html>