<?php
session_start();

$error = "";
$users_file = "users.json";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $username  = trim($_POST['username'] ?? '');
    $userEmail = trim($_POST['userEmail'] ?? '');
    $password  = trim($_POST['password'] ?? '');
    
    $userRoles = isset($_POST['userRoles']) && is_array($_POST['userRoles']) ? $_POST['userRoles'] : [];

    if (empty($username) || empty($userEmail) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif (empty($userRoles)) {
        $error = "Please select at least one user role.";
    } else {
        $users = [];
        
        if (file_exists($users_file)) {
            $json_data = file_get_contents($users_file);
            $users = json_decode($json_data, true);
            if (!is_array($users)) {
                $users = [];
            }
        }

        $exists = false;
        foreach ($users as $user) {
            if (isset($user['userEmail']) && $user['userEmail'] === $userEmail) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $error = "Email already taken!";
        } else {
            $new_user = [
                "username"  => $username,
                "userEmail" => $userEmail,
                "password"  => $password,
                "userRoles" => $userRoles 
            ];
            
            $users[] = $new_user;
            file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            
            $_SESSION['username'] = $username;
            $_SESSION['userRoles'] = $userRoles;
            header("Location: profile.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScaleUp - Sign Up</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .roles-group {
            margin: 10px 0;
            text-align: left;
        }
        .roles-group label {
            display: inline-block;
            margin-right: 15px;
            font-weight: normal;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Sign Up for ScaleUp</h2>

        <?php if (!empty($error)): ?>
            <div class="error-msg" style="color: red; margin-bottom: 15px;">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form action="signup.php" method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>
            </div>
            <br>
            <div class="form-group">
                <label for="userEmail">Email:</label>
                <input type="email" id="userEmail" name="userEmail" placeholder="Enter your email" required>
            </div>
            <br>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <br>
            <div class="form-group">
                <label>Select Your Roles (You can choose more than one):</label>
                <div class="roles-group">
                    <input type="checkbox" id="role1" name="userRoles[]" value="Idea Owner">
                    <label for="role1">Idea Owner</label>
                    
                    <input type="checkbox" id="role2" name="userRoles[]" value="Investor">
                    <label for="role2">Investor</label>
                    
                    <input type="checkbox" id="role3" name="userRoles[]" value="Factory Owner">
                    <label for="role3">Factory Owner</label>
                </div>
            </div>
            <br>
            <button type="submit" class="contact-btn">Sign Up</button>
            <br><br>
            <button type="button" class="contact-btn" onclick="window.location.href='login.php'">Go to Login</button>
        </form>
    </div>
</body>
</html>