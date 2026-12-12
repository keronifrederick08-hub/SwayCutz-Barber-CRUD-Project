<?php
/**
 * Session Authentication Guard
 * Redirects unauthenticated visitors back to index.php (Login Gate).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=login_required");
    exit();
}
?>
