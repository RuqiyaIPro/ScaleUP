<?php
session_start();

$error = "";
$users_file = "users.json";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userEmail = trim($_POST['userEmail'] ?? '');
    $password  = trim($_POST['password'] ?? '');

    if (empty($userEmail) || empty($password)) {
        $error = "Please fill in all required fields.";
    } else {
        $users = [];

        if (file_exists($users_file)) {
            $json_data = file_get_contents($users_file);
            $users = json_decode($json_data, true);
            if (!is_array($users)) {
                $users = [];
            }
        }

        $matched_user = null;
        $valid_password = false;

        foreach ($users as $user) {
            if (isset($user['userEmail']) && strtolower(trim($user['userEmail'])) === strtolower($userEmail)) {
                $matched_user = $user;
                if (isset($user['password']) && $user['password'] === $password) {
                    $valid_password = true;
                }
                break;
            }
        }

        if ($matched_user !== null) {
            if ($valid_password) {
                $_SESSION['userEmail'] = $matched_user['userEmail'];
                $_SESSION['username']  = $matched_user['username'] ?? $matched_user['userEmail'];
                if (isset($matched_user['userRoles'])) {
                    $_SESSION['userRoles'] = $matched_user['userRoles'];
                }
                header("Location: profile.php");
                exit();
            } else {
                $error = "Incorrect password!";
            }
        } else {
            $error = "User not found! Please sign up first.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ScaleUp - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-container">
    <h2 class="infor-title">Login to ScaleUp</h2>

    <?php if (!empty($error)): ?>
        <div class="error-msg" style="color: red; margin-bottom: 15px;">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="userEmail">User Email</label>
            <input type="email" id="userEmail" name="userEmail" placeholder="Enter your email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>
        <br>
        <button type="submit" class="contact-btn">Login</button>
        <br><br>
        <button type="button" class="contact-btn" onclick="window.location.href='signUp.php'">Go to Sign Up</button>
    </form>
</div>
</body>
</html>