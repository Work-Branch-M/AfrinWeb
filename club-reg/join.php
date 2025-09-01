<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Check if user is logged in
checkAuth();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $club_id = isset($_POST['club_id']) ? $_POST['club_id'] : null;
    
    if (!$club_id) {
        header("Location: dashboard.php?error=Invalid club selection");
        exit();
    }

    // Check if user is already a member of any club
    $stmt = $pdo->prepare("SELECT id FROM membership WHERE student_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $existing_membership = $stmt->fetch();

    if ($existing_membership) {
        header("Location: dashboard.php?error=You are already a member of a club. You can only join one club at a time.");
        exit();
    }

    // Check if club exists
    $stmt = $pdo->prepare("SELECT id FROM clubs WHERE id = ?");
    $stmt->execute([$club_id]);
    $club = $stmt->fetch();

    if (!$club) {
        header("Location: dashboard.php?error=Club not found");
        exit();
    }

    // Join the club
    try {
        $stmt = $pdo->prepare("INSERT INTO membership (student_id, club_id, join_date) VALUES (?, ?, NOW())");
        $stmt->execute([$_SESSION['user_id'], $club_id]);
        
        header("Location: dashboard.php?success=Successfully joined the club!");
        exit();
    } catch (PDOException $e) {
        // Handle unique constraint violation
        if ($e->getCode() == 23000) {
            header("Location: dashboard.php?error=You are already a member of a club");
        } else {
            header("Location: dashboard.php?error=Failed to join club. Please try again.");
        }
        exit();
    }
} else {
    // If not POST request, redirect to dashboard
    header("Location: dashboard.php");
    exit();
}
?>
