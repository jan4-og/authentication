<?php
session_start();
if (isset($_SESSION['user_name'])) { header("Location: index.php"); exit(); }

if (isset($_POST['register'])) {
    $users = json_decode(file_get_contents('users.json'), true) ?: [];
    $users[] = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
    ];
    file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Request Invitation - L'Opéra</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="side-panel">
            <div class="opera-logo">L'Opéra</div>
            <p><i>"A world of shadows and song..."</i></p>
        </div>
        <div class="form-panel">
            <h2>Request Invitation</h2>
            <form method="POST">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Create Password" required>
                <button type="submit" name="register" class="btn-opera">Submit Application</button>
            </form>
            <p class="link-footer">Already a Patron? <a href="login.php">Login here</a></p>
        </div>
    </div>
</body>
</html>