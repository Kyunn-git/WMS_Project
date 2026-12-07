<?php
session_start();
include 'database/connect_db.php';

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
                <select name="birthday_day" id="birthday_day" required>
                    <option value="">Day</option>
                </select>
                <select name="birthday_month" id="birthday_month" required>
                    <option value="">Month</option>
                    <option value="1">January</option>
                    <option value="2">February</option>
                    <option value="3">March</option>
                    <option value="4">April</option>
                    <option value="5">May</option>
                    <option value="6">June</option>
                    <option value="7">July</option>
                    <option value="8">August</option>
                    <option value="9">September</option>
                    <option value="10">October</option>
                    <option value="11">November</option>
                    <option value="12">December</option>
                </select>
            </div>

            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.html">Log in here</a></p>
    </main>

    <script src="register.js"></script>
</body>
</html>