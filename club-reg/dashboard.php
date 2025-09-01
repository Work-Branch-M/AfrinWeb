<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Check if user is logged in
checkAuth();

// Fetch all clubs
$stmt = $pdo->query("SELECT * FROM clubs ORDER BY club_name");
$clubs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch user's current membership
$stmt = $pdo->prepare("
    SELECT m.*, c.club_name, c.description 
    FROM membership m 
    JOIN clubs c ON m.club_id = c.id 
    WHERE m.student_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$current_membership = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Online Club Registration System</title>
    <link rel="stylesheet" href="public/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <p><?php echo htmlspecialchars($_GET['success']); ?></p>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <p><?php echo htmlspecialchars($_GET['error']); ?></p>
            </div>
        <?php endif; ?>

        <div class="dashboard-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
        </div>

        <?php if ($current_membership): ?>
        <div class="current-membership">
            <h2>Your Current Membership</h2>
            <div class="membership-card">
                <h3><?php echo htmlspecialchars($current_membership['club_name']); ?></h3>
                <p><?php echo htmlspecialchars($current_membership['description']); ?></p>
                <p><strong>Joined:</strong> <?php echo date('F j, Y', strtotime($current_membership['join_date'])); ?></p>
            </div>
        </div>
        <?php else: ?>
        <div class="no-membership">
            <h2>Available Clubs</h2>
            <p>You haven't joined any club yet. Choose from the available clubs below:</p>
            
            <div class="clubs-grid">
                <?php foreach ($clubs as $club): ?>
                <div class="club-card">
                    <h3><?php echo htmlspecialchars($club['club_name']); ?></h3>
                    <p><?php echo htmlspecialchars($club['description']); ?></p>
                    <form method="POST" action="join.php" style="display: inline;">
                        <input type="hidden" name="club_id" value="<?php echo $club['id']; ?>">
                        <button type="submit" class="btn btn-success">Join Club</button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($current_membership): ?>
        <div class="all-clubs-section">
            <h2>All Available Clubs</h2>
            <div class="clubs-grid">
                <?php foreach ($clubs as $club): ?>
                <div class="club-card <?php echo ($current_membership['club_id'] == $club['id']) ? 'current-club' : ''; ?>">
                    <h3><?php echo htmlspecialchars($club['club_name']); ?></h3>
                    <p><?php echo htmlspecialchars($club['description']); ?></p>
                    <?php if ($current_membership['club_id'] == $club['id']): ?>
                        <span class="badge badge-success">Current Club</span>
                    <?php else: ?>
                        <span class="badge badge-info">Already in a club</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
