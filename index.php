<?php
/**
 * SwayCutz Gatekeeper Entry Page (index.php)
 * Users must log in or register here before accessing Keroni Frederick's profile and booking pages.
 */
session_start();
require_once 'includes/db.php';

if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

$error = '';
$success = '';

if (isset($_GET['error']) && $_GET['error'] === 'login_required') {
    $error = "Please log in or create a SwayCutz account to view styles and book an appointment.";
}

// Handle Login Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Both email and password are required.";
    } else {
        $stmt = $pdo->prepare("SELECT id, full_name, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $email;
            header("Location: profile.php");
            exit();
        } else {
            $error = "Invalid email or password. Please try again.";
        }
    }
}

// Handle Registration Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($full_name) || empty($email) || empty($password)) {
        $error = "Please fill in all registration fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "An account with that email already exists. Please log in.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
            $insert->execute([$full_name, $email, $hash]);
            $success = "Welcome to SwayCutz! Your account is ready—log in now.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SwayCutz by Keroni Frederick</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-dark-theme text-light login-gate-body">

<div class="barber-pole-bar"></div>

<div class="container py-5">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-lg-10">
            <div class="card bg-card border-gold-subtle shadow-lg overflow-hidden auth-card-entrance">
                <div class="row g-0">
                    <!-- Left Visual Branding Panel -->
                    <div class="col-md-5 auth-hero-panel p-4 p-lg-5 d-flex flex-column justify-content-between text-white">
                        <div>
                            <span class="badge bg-gold text-dark fw-bold mb-3 px-3 py-2">SWAYCUTZ CLIENT PORTAL</span>
                            <h1 class="display-6 fw-bold mb-2">SWAY<span class="text-gold">CUTZ</span></h1>
                            <p class="small text-gold fw-semibold mb-3">Founded &amp; Operated by Keroni Frederick (Age 18)</p>
                            <p class="text-light opacity-75">Next-generation fades, razor-sharp tapers, sponge twists, and custom-engineered cuts built around your style.</p>
                        </div>
                        <div class="mt-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <i class="bi bi-check-circle-fill text-gold fs-5"></i>
                                <span class="small">11+ Signature Black Haircut Styles</span>
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <i class="bi bi-check-circle-fill text-gold fs-5"></i>
                                <span class="small">Custom Haircut Builder &amp; Exact Notes</span>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-check-circle-fill text-gold fs-5"></i>
                                <span class="small">In-Shop Chair or VIP House Call Booking</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Login / Register Forms -->
                    <div class="col-md-7 p-4 p-lg-5">
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($success) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Toggle Pills -->
                        <ul class="nav nav-pills nav-fill mb-4 bg-dark p-1 rounded-pill" id="authTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active rounded-pill fw-semibold" id="login-tab" data-bs-toggle="pill" data-bs-target="#login-pane" type="button" role="tab">Client Login</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-pill fw-semibold" id="register-tab" data-bs-toggle="pill" data-bs-target="#register-pane" type="button" role="tab">Create Account</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Login Tab -->
                            <div class="tab-pane fade show active" id="login-pane" role="tabpanel">
                                <h3 class="fw-bold mb-1">Step Into SwayCutz</h3>
                                <p class="text-secondary small mb-4">Sign in to check out Keroni's portfolio and lock in your chair time.</p>
                                <form method="POST" action="index.php" id="loginForm" novalidate>
                                    <input type="hidden" name="action" value="login">
                                    <div class="mb-3">
                                        <label for="loginEmail" class="form-label">Email Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-dark border-secondary text-gold"><i class="bi bi-envelope"></i></span>
                                            <input type="email" class="form-control bg-dark text-light border-secondary" id="loginEmail" name="email" placeholder="you@example.com" required>
                                        </div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="loginPassword" class="form-label">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-dark border-secondary text-gold"><i class="bi bi-lock"></i></span>
                                            <input type="password" class="form-control bg-dark text-light border-secondary" id="loginPassword" name="password" placeholder="Enter your password" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-gold w-100 py-2 fw-bold pulse-cta">
                                        Enter SwayCutz <i class="bi bi-arrow-right ms-1"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Register Tab -->
                            <div class="tab-pane fade" id="register-pane" role="tabpanel">
                                <h3 class="fw-bold mb-1">Join the SwayCutz Roster</h3>
                                <p class="text-secondary small mb-4">Create an account to book cuts, customize styles, and manage appointments.</p>
                                <form method="POST" action="index.php" id="registerForm" novalidate>
                                    <input type="hidden" name="action" value="register">
                                    <div class="mb-3">
                                        <label for="regName" class="form-label">Full Name</label>
                                        <input type="text" class="form-control bg-dark text-light border-secondary" id="regName" name="full_name" placeholder="Devon Charles" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="regEmail" class="form-label">Email Address</label>
                                        <input type="email" class="form-control bg-dark text-light border-secondary" id="regEmail" name="email" placeholder="devon@example.com" required>
                                    </div>
                                    <div class="row g-2 mb-4">
                                        <div class="col-sm-6">
                                            <label for="regPassword" class="form-label">Password (Min 6 chars)</label>
                                            <input type="password" class="form-control bg-dark text-light border-secondary" id="regPassword" name="password" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="regConfirm" class="form-label">Confirm Password</label>
                                            <input type="password" class="form-control bg-dark text-light border-secondary" id="regConfirm" name="confirm_password" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-gold w-100 py-2 fw-bold">
                                        Create Account <i class="bi bi-person-plus ms-1"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/app.js"></script>
</body>
</html>
