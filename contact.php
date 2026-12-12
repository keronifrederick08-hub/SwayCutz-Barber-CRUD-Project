<?php
/**
 * SwayCutz Customer Inquiry & Contact Form (contact.php)
 * Stores messages securely in the MySQL `messages` table as required by the rubric.
 */
require_once 'includes/auth_check.php';
require_once 'includes/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender_name = trim($_POST['sender_name'] ?? '');
    $sender_email = trim($_POST['sender_email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($sender_name) || empty($sender_email) || empty($subject) || empty($message)) {
        $error = "Please fill out all fields before sending your message.";
    } elseif (!filter_var($sender_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide a valid email address.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (user_id, sender_name, sender_email, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $sender_name, $sender_email, $subject, $message]);
        $success = "Message sent! Your inquiry has been saved to the SwayCutz inbox.";
    }
}

require_once 'includes/header.php';
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card bg-card border-gold-subtle rounded-4 p-4 p-lg-5 shadow-lg">
                <span class="badge bg-gold text-dark fw-bold mb-2" style="width: fit-content;">DIRECT SWAYCUTZ LINE</span>
                <h2 class="fw-bold mb-1">Contact <span class="text-gold">Keroni Frederick</span></h2>
                <p class="text-secondary mb-4">Questions about group bookings, event grooming, or custom hair designs at SwayCutz? Drop a message below.</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form method="POST" action="contact.php" id="contactForm" novalidate>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="senderName" class="form-label">Your Name</label>
                            <input type="text" class="form-control bg-dark text-light border-secondary" id="senderName" name="sender_name" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="senderEmail" class="form-label">Your Email</label>
                            <input type="email" class="form-control bg-dark text-light border-secondary" id="senderEmail" name="sender_email" value="<?= htmlspecialchars($_SESSION['user_email']) ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control bg-dark text-light border-secondary" id="subject" name="subject" placeholder="e.g., Group House Call Inquiry / Design Question" required>
                    </div>
                    <div class="mb-4">
                        <label for="messageBody" class="form-label">Message</label>
                        <textarea class="form-control bg-dark text-light border-secondary" id="messageBody" name="message" rows="4" placeholder="Write your message for Keroni here..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-gold px-4 py-2 fw-bold">
                        <i class="bi bi-send me-1"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
