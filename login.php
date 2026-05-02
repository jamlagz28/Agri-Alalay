<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND password = ? AND role = ?");
    $stmt->execute([$email, $password, $role]);
    $user = $stmt->fetch();
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        
        // Redirect based on role
        if ($role == 'farmer') header('Location: farmers/dashboard.php');
        elseif ($role == 'buyer') header('Location: buyers/dashboard.php');
        elseif ($role == 'trucker') header('Location: truckers/dashboard.php');
        elseif ($role == 'admin') header('Location: admin/dashboard.php');
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Agri-Alalay</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 50px auto;
        }
        .logo {
            text-align: center;
            font-size: 48px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body style="background: var(--cream);">
    <div class="login-container">
        <div class="logo">🌾 Agri-Alalay</div>
        <div class="card">
            <h2 style="text-align: center;">Welcome Back!</h2>
            <?php if(isset($error)) echo "<p style='color: red; text-align: center;'>{$error}</p>"; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required placeholder="Enter your email">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Enter your password">
                </div>
                <div class="form-group">
                    <label>Login as</label>
                    <select name="role" required>
                        <option value="farmer">👨‍🌾 Farmer</option>
                        <option value="buyer">🏪 Buyer</option>
                        <option value="trucker">🚛 Trucker</option>
                        <option value="admin">👑 Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%;">Login</button>
            </form>
            <p style="text-align: center; margin-top: 20px;">
                <a href="index.php">← Back to Home</a>
            </p>
        </div>
    </div>
</body>
</html>