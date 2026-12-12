<?php
/**
 * SwayCutz Haircut Styles Catalog & Custom Haircut Builder (styles.php)
 * Displays 11 Black haircut styles with photos, prices, hover transitions, and category filters.
 */
require_once 'includes/auth_check.php';
require_once 'includes/cuts_data.php';
require_once 'includes/header.php';
?>

<main class="container py-5">
    <div class="text-center mb-4">
        <span class="badge bg-gold text-dark fw-bold mb-2">SWAYCUTZ LOOKBOOK &amp; PRICING</span>
        <h1 class="display-5 fw-bold">Signature <span class="text-gold">Haircut Styles</span></h1>
        <p class="text-secondary mx-auto" style="max-width: 650px;">
            Explore 11 popular cuts tailored for textured hair by Keroni Frederick. Hover over any style to inspect details, filter by fade type, or build your own custom cut below.
        </p>

        <!-- Interactive jQuery Category Filter Buttons -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-4" id="styleFilters">
            <button class="btn btn-gold btn-sm fw-semibold filter-btn active" data-filter="all">All Styles (11)</button>
            <button class="btn btn-outline-gold btn-sm fw-semibold filter-btn" data-filter="taper">Tapers</button>
            <button class="btn btn-outline-gold btn-sm fw-semibold filter-btn" data-filter="fade">Skin &amp; Burst Fades</button>
            <button class="btn btn-outline-gold btn-sm fw-semibold filter-btn" data-filter="twists">Twists &amp; Locs</button>
            <button class="btn btn-outline-gold btn-sm fw-semibold filter-btn" data-filter="waves">360 Waves</button>
        </div>
    </div>

    <!-- 11 Haircut Cards Grid -->
    <div class="row g-4" id="cutsGrid">
        <?php foreach ($haircuts as $cut): ?>
        <div class="col-sm-6 col-lg-4 cut-item animation-element slide-left" data-category="<?= htmlspecialchars($cut['category']) ?>">
            <div class="card bg-card border-secondary h-100 rounded-4 overflow-hidden cut-card">
                <div class="cut-img-wrapper position-relative">
                    <img src="<?= htmlspecialchars($cut['image']) ?>" alt="<?= htmlspecialchars($cut['alt']) ?>" class="card-img-top cut-img">
                    <!-- CSS Hover Overlay Reveal -->
                    <div class="cut-overlay d-flex flex-column justify-content-center align-items-center text-center p-3">
                        <span class="badge bg-gold text-dark fw-bold mb-2"><i class="bi bi-clock me-1"></i><?= htmlspecialchars($cut['duration']) ?></span>
                        <p class="small text-white mb-3"><?= htmlspecialchars($cut['description']) ?></p>
                        <a href="booking.php?cut_id=<?= $cut['id'] ?>" class="btn btn-gold btn-sm fw-bold">
                            Select &amp; Book <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <span class="price-tag fw-bold">$<?= number_format($cut['price'], 2) ?></span>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($cut['name']) ?></h5>
                        </div>
                        <p class="card-text text-secondary small mt-2"><?= htmlspecialchars($cut['description']) ?></p>
                    </div>
                    <div class="mt-3 pt-2 border-top border-dark d-flex justify-content-between align-items-center">
                        <span class="text-gold fw-bold fs-5">$<?= number_format($cut['price'], 2) ?></span>
                        <a href="booking.php?cut_id=<?= $cut['id'] ?>" class="btn btn-outline-gold btn-sm fw-semibold">
                            Book This Cut
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Create Your Own Haircut Callout Section -->
    <section class="mt-5 p-4 p-lg-5 rounded-4 bg-card border-gold-subtle shadow-lg animation-element slide-left">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-gold text-dark fw-bold mb-2">BESPOKE SWAYCUTZ BUILDER</span>
                <h2 class="fw-bold mb-2">Want Something Custom? <span class="text-gold">Create Your Own Haircut</span></h2>
                <p class="text-secondary mb-0">
                    Mix and match your exact fade height, guard length on top, beard sculpt, or freestyle razor design, and tell Keroni exactly what you want before locking in your time and place.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="booking.php?mode=custom" class="btn btn-gold btn-lg fw-bold pulse-cta px-4">
                    <i class="bi bi-sliders me-2"></i> Build Custom Cut
                </a>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>
