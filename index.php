<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Your Invitation - Palais Garnier</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap" rel="stylesheet">
</head>
<body>

    <div class="envelope-bg">
        <div class="invitation-card">
            <p style="font-style: italic;">By Royal Decree and Private Appointment,</p>
            
            <h1>A Private Box Awaits</h1>
            
            <p style="margin: 20px 0; font-size: 1.2rem;">
                Monsieur/Mademoiselle <br>
                <strong style="font-size: 1.5rem; border-bottom: 1px solid var(--opera-gold);">
                    <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                </strong>
            </p>
            
            <p style="line-height: 1.6;">
                You are formally recognized as a Patron of <strong>Le Palais Garnier</strong>. 
                Your seat in Box Five is prepared. Do not ignore the instructions of the Opera Ghost.
            </p>

            <div class="seal">P</div>
            
            <p style="margin-top: 20px; font-size: 0.8rem; color: var(--opera-gold);">
                Valid for the 1881 Performance Season
            </p>

            <div style="margin-top: 40px;">
                <a href="logout.php" class="btn-exit">Logout &rarr;</a>
            </div>
        </div>
    </div>

</body>
</html>