<?php
/**
 * SwayCutz Read & Delete Bookings Management Page (my-bookings.php)
 * Completes the CRUD loop (Read, Link to Update, and Delete with confirmation).
 */
require_once 'includes/auth_check.php';
require_once 'includes/db.php';

$user_id = $_SESSION['user_id'];
$feedback = '';

// Handle DELETE Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id']) && is_numeric($_POST['delete_id'])) {
    $del = $pdo->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $del->execute([$_POST['delete_id'], $user_id]);
    $feedback = "Appointment cancelled and removed from your SwayCutz schedule.";
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'created') $feedback = "Your SwayCutz appointment with Keroni has been confirmed!";
    if ($_GET['msg'] === 'updated') $feedback = "Your appointment details have been updated.";
}

// READ User's Bookings
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY booking_date ASC, booking_time ASC");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<main class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-gold text-dark fw-bold mb-2">SWAYCUTZ APPOINTMENT MANAGER</span>
            <h1 class="fw-bold mb-0">My Scheduled <span class="text-gold">Bookings</span></h1>
        </div>
        <a href="booking.php" class="btn btn-gold fw-bold pulse-cta">
            <i class="bi bi-plus-circle me-1"></i> Book Another Cut
        </a>
    </div>

    <?php if ($feedback): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($feedback) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($bookings)): ?>
        <div class="card bg-card border-secondary text-center p-5 rounded-4">
            <i class="bi bi-calendar-x text-gold display-4 mb-3"></i>
            <h4>No Appointments Yet</h4>
            <p class="text-secondary">Choose from our 11 signature styles or build your own custom haircut to lock in your chair time with Keroni.</p>
            <div class="mt-2">
                <a href="styles.php" class="btn btn-gold fw-bold px-4">Explore Styles</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($bookings as $b): ?>
            <div class="col-md-6 animation-element slide-left">
                <div class="card bg-card border-secondary h-100 rounded-4 p-4 shadow-sm booking-item-card">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <span class="badge <?= $b['is_custom'] ? 'bg-info text-dark' : 'bg-gold text-dark' ?> fw-bold mb-2">
                                <?= $b['is_custom'] ? 'CUSTOM ENGINEERED CUT' : 'SIGNATURE STYLE' ?>
                            </span>
                            <h5 class="fw-bold mb-0"><?= htmlspecialchars($b['haircut_name']) ?></h5>
                        </div>
                        <span class="fs-4 fw-bold text-gold">$<?= number_format($b['price'], 2) ?></span>
                    </div>

                    <div class="my-3 p-3 rounded bg-dark small">
                        <div class="mb-1"><i class="bi bi-calendar-event text-gold me-2"></i><strong>Date &amp; Time:</strong> <?= htmlspecialchars($b['booking_date']) ?> at <?= htmlspecialchars($b['booking_time']) ?></div>
                        <div class="mb-1"><i class="bi bi-geo-alt text-gold me-2"></i><strong>Place:</strong> <?= htmlspecialchars($b['location_choice']) ?></div>
                        <?php if (!empty($b['custom_details'])): ?>
                            <div class="mt-2 pt-2 border-top border-secondary text-light opacity-75">
                                <strong>Instructions:</strong> <?= htmlspecialchars($b['custom_details']) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-auto">
                        <a href="booking.php?edit_id=<?= $b['id'] ?>" class="btn btn-outline-gold btn-sm fw-semibold">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>
                        <form method="POST" action="my-bookings.php" class="d-inline delete-booking-form">
                            <input type="hidden" name="delete_id" value="<?= $b['id'] ?>">
                            <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                                <i class="bi bi-trash me-1"></i> Cancel
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once 'includes/footer.php'; ?>
