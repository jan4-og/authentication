<?php
session_start();
if (isset($_SESSION['user_name'])) { header("Location: index.php"); exit(); }

if (isset($_POST['login'])) {
    $users = json_decode(file_get_contents('users.json'), true) ?: [];
    foreach ($users as $user) {
        if ($user['email'] === $_POST['email'] && password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Private Access - L'Opéra</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="side-panel">
            <div class="opera-logo">L'Opéra</div>
            <p><i>"The Music of the Night is waiting..."</i></p>
        </div>
        <div class="form-panel">
            <h1>Private Access</h1>
            <form method="POST">
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login" class="btn-opera">Login</button>
            </form>
            <p class="link-footer">New to L'Opéra? <a href="register.php">Apply for Access</a></p>
        </div>
    </div>
</body>
</html>