<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = $page_title ?? 'SwayCutz | Keroni Frederick';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body class="bg-dark-theme d-flex flex-column min-vh-100">
<script>
    if (localStorage.getItem('swaycutz_theme') === 'light') {
        document.body.classList.add('light-theme');
    }
</script>

<div class="barber-pole-bar"></div>

<nav class="navbar navbar-expand-lg navbar-dark bg-nav sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="profile.php">
            <span class="brand-badge"><i class="bi bi-scissors"></i></span>
            <span>SWAY<span class="text-gold">CUTZ</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#swayNavbar" aria-controls="swayNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="swayNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'profile.php' ? 'active' : '' ?>" href="profile.php">
                        <i class="bi bi-person-badge me-1"></i>Keroni's Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'styles.php' ? 'active' : '' ?>" href="styles.php">
                        <i class="bi bi-grid-3x3-gap me-1"></i>Cut Styles (11)
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'booking.php' ? 'active' : '' ?>" href="booking.php">
                        <i class="bi bi-calendar-plus me-1"></i>Book / Custom Cut
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'my-bookings.php' ? 'active' : '' ?>" href="my-bookings.php">
                        <i class="bi bi-journal-check me-1"></i>My Bookings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page === 'contact.php' ? 'active' : '' ?>" href="contact.php">
                        <i class="bi bi-chat-dots me-1"></i>Contact
                    </a>
                </li>
                <li class="nav-item ms-lg-2 my-2 my-lg-0">
                    <button type="button" id="themeToggleBtn" class="btn btn-sm btn-outline-gold rounded-pill px-3">
                        <i class="bi bi-sun-fill" id="themeIcon"></i> <span id="themeText">Light</span>
                    </button>
                </li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item ms-lg-1">
                        <a class="btn btn-sm btn-gold fw-semibold rounded-pill px-3" href="logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>