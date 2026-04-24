<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Exiting the Theatre</title>
    <link rel="stylesheet" href="style.css">
    <meta http-equiv="refresh" content="2;url=login.php">
</head>
<body>
    <div style="text-align: center; color: white;">
        <h2 style="color: var(--opera-gold);">Leaving the Opera House...</h2>
        <p>The curtain falls. Returning to the box office.</p>
    </div>
</body>
</html>