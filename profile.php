<?php
/**
 * Owner & Master Barber Profile Page (profile.php)
 * Features Keroni Frederick (18-year-old Founder of SwayCutz), personal photo slot, and mini-portfolio.
 */
require_once 'includes/auth_check.php';
require_once 'includes/db.php';
require_once 'includes/header.php';

// Count user's active bookings for quick dashboard status
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$booking_count = $stmt->fetchColumn();
?>

<main class="container py-5">
    <!-- Welcome Banner -->
    <div class="p-4 mb-5 rounded-4 bg-card border-gold-subtle d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 animation-element slide-left">
        <div>
            <span class="badge bg-gold text-dark fw-bold mb-2">SWAYCUTZ CLIENT DASHBOARD</span>
            <h2 class="fw-bold mb-1">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h2>
            <p class="text-secondary mb-0">You currently have <span class="text-gold fw-bold"><?= $booking_count ?></span> scheduled cut(s) with Keroni.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="styles.php" class="btn btn-outline-gold fw-semibold"><i class="bi bi-grid me-1"></i> Browse 11 Cuts</a>
            <a href="booking.php" class="btn btn-gold fw-bold pulse-cta"><i class="bi bi-calendar-plus me-1"></i> Book Chair</a>
        </div>
    </div>

    <!-- Owner & Master Barber Bio, Personal Photo & Mini-Portfolio Section -->
    <section class="row g-4 align-items-center mb-5">
        <div class="col-lg-5 text-center animation-element slide-left">
            <div class="barber-photo-frame mx-auto">
                <!-- REPLACE images/barber-profile.jpg WITH YOUR PERSONAL PHOTO OF KERONI FREDERICK -->
                <img src="images/barber-profile.jpg" alt="Keroni Frederick - 18-Year-Old Founder & Master Barber of SwayCutz" class="img-fluid rounded-4 shadow-lg barber-portrait">
                <div class="experience-badge shadow">
                    <span class="fw-bold fs-5 text-dark">AGE 18</span>
                    <small class="d-block text-dark fw-semibold">Founder &amp; Barber</small>
                </div>
            </div>
            <p class="small text-secondary mt-3"><i class="bi bi-geo-alt-fill text-gold"></i> SwayCutz Studio: St. George's, Grenada &bull; Mobile House Calls Available</p>
        </div>

        <div class="col-lg-7 animation-element slide-left">
            <span class="text-gold text-uppercase fw-bold tracking-wide small">Founder &amp; Master Barber &bull; SwayCutz</span>
            <h1 class="display-5 fw-bold mt-1 mb-3">Keroni Frederick: <span class="text-gold">18 Years Old. Elite Precision.</span></h1>
            <p class="text-light opacity-75 lead">
                At 18 years old, I founded <strong>SwayCutz</strong> with one mission: bringing modern, razor-sharp grooming and unmatched attention to detail to every client who sits in my chair. From seamless low tapers and bald skin fades to sponge twists, 360 waves, and custom-engineered cuts, every session is tailored specifically to your head shape and hair texture.
            </p>

            <!-- Mini Barbering Portfolio & Skill Bars -->
            <div class="card bg-card border-secondary p-4 mt-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-gold mb-0"><i class="bi bi-award me-2"></i>Keroni's Barbering Portfolio &amp; Skills</h5>
                    <span class="badge bg-dark border border-gold text-gold">4+ Yrs Hands-On Craft</span>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Skin Fades, Drop Fades &amp; Burst Fades</span>
                        <span class="text-gold">99%</span>
                    </div>
                    <div class="progress bg-dark" style="height: 8px;">
                        <div class="progress-bar bg-gold" role="progressbar" style="width: 99%;" aria-valuenow="99" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Surgical Razor Lineups, C-Cups &amp; Beard Sculpting</span>
                        <span class="text-gold">98%</span>
                    </div>
                    <div class="progress bg-dark" style="height: 8px;">
                        <div class="progress-bar bg-gold" role="progressbar" style="width: 98%;" aria-valuenow="98" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Sponge Twists, Loc Perimeters &amp; 360 Waves</span>
                        <span class="text-gold">97%</span>
                    </div>
                    <div class="progress bg-dark" style="height: 8px;">
                        <div class="progress-bar bg-gold" role="progressbar" style="width: 97%;" aria-valuenow="97" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <!-- Mini Portfolio Highlights Grid -->
                <div class="row g-3 mt-2 pt-2 border-top border-secondary text-center">
                    <div class="col-4">
                        <div class="p-2 rounded bg-dark">
                            <h4 class="fw-bold text-gold mb-0">450+</h4>
                            <small class="text-secondary">Client Cuts</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded bg-dark">
                            <h4 class="fw-bold text-gold mb-0">5.0★</h4>
                            <small class="text-secondary">SwayCutz Rating</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded bg-dark">
                            <h4 class="fw-bold text-gold mb-0">100%</h4>
                            <small class="text-secondary">Fresh Blades</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Signature Work Highlights -->
    <section class="pt-3">
        <h3 class="fw-bold mb-4 text-center">Why Clients Choose <span class="text-gold">SwayCutz</span></h3>
        <div class="row g-4">
            <div class="col-md-4 animation-element slide-left">
                <div class="card bg-card border-secondary h-100 p-4 rounded-4 service-highlight-card">
                    <i class="bi bi-stars text-gold fs-2 mb-3"></i>
                    <h5 class="fw-bold">Crisp Lineups &amp; Enhancements</h5>
                    <p class="text-secondary small mb-0">Straight-razor edge work with optional natural semi-permanent enhancements for graduations, parties, and photoshoots.</p>
                </div>
            </div>
            <div class="col-md-4 animation-element slide-left">
                <div class="card bg-card border-secondary h-100 p-4 rounded-4 service-highlight-card">
                    <i class="bi bi-sliders text-gold fs-2 mb-3"></i>
                    <h5 class="fw-bold">Create Your Own Haircut</h5>
                    <p class="text-secondary small mb-0">Want a specific guard number, fade height, or freestyle design? Build your exact cut online before sitting in the chair.</p>
                </div>
            </div>
            <div class="col-md-4 animation-element slide-left">
                <div class="card bg-card border-secondary h-100 p-4 rounded-4 service-highlight-card">
                    <i class="bi bi-house-door text-gold fs-2 mb-3"></i>
                    <h5 class="fw-bold">Studio Chair or House Calls</h5>
                    <p class="text-secondary small mb-0">Pull up to the main SwayCutz shop in St. George's, catch a campus pop-up slot, or book a VIP mobile house call.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>
