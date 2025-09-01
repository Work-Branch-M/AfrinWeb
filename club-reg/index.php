<?php
session_start();
require_once 'includes/db.php';

// Fetch all clubs from database
$stmt = $pdo->query("SELECT * FROM clubs ORDER BY club_name");
$clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Club Registration System</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="hero-section">
            <h1>Welcome to Online Club Registration System</h1>
            <p>Discover and join exciting clubs at your university!</p>
        </div>

        <div class="clubs-section">
            <h2>Available Clubs</h2>
            <div class="clubs-grid">
                <?php foreach ($clubs as $club): ?>
                <div class="club-card">
                    <h3><?php echo htmlspecialchars($club['club_name']); ?></h3>
                    <p><?php echo htmlspecialchars($club['description']); ?></p>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="btn btn-primary">View in Dashboard</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary">Login to Join</a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="cta-section">
            <h2>Ready to Join?</h2>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-success">Register Now</a>
                <a href="login.php" class="btn btn-primary">Login</a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
