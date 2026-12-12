<?php
/**
 * SwayCutz Create & Update Haircut Bookings (booking.php)
 * Supports both Preset Haircuts and the "Create Your Own Haircut" Custom Builder,
 * plus editing an existing booking (?edit_id=X).
 */
require_once 'includes/auth_check.php';
require_once 'includes/db.php';
require_once 'includes/cuts_data.php';

$user_id = $_SESSION['user_id'];
$error = '';
$edit_booking = null;

// Check if editing an existing booking
if (isset($_GET['edit_id']) && is_numeric($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['edit_id'], $user_id]);
    $edit_booking = $stmt->fetch();
}

// Pre-select cut if coming from styles.php
$selected_cut_id = isset($_GET['cut_id']) ? (int)$_GET['cut_id'] : 1;
$default_mode = (isset($_GET['mode']) && $_GET['mode'] === 'custom') || ($edit_booking && $edit_booking['is_custom'] == 1) ? 'custom' : 'preset';

// Handle Form Submission (CREATE or UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_mode = $_POST['booking_mode'] ?? 'preset';
    $booking_date = $_POST['booking_date'] ?? '';
    $booking_time = $_POST['booking_time'] ?? '';
    $location_choice = trim($_POST['location_choice'] ?? '');
    $edit_id = isset($_POST['edit_id']) && is_numeric($_POST['edit_id']) ? (int)$_POST['edit_id'] : null;

    // Validate Date, Time & Place
    if (empty($booking_date) || empty($booking_time) || empty($location_choice)) {
        $error = "Please select your preferred date, time slot, and location.";
    } elseif ($booking_date < date('Y-m-d')) {
        $error = "Booking date cannot be in the past.";
    } else {
        if ($booking_mode === 'custom') {
            $fade_type = trim($_POST['custom_fade'] ?? 'Mid Taper');
            $top_style = trim($_POST['custom_top'] ?? 'Natural Curls');
            $addons = isset($_POST['addons']) && is_array($_POST['addons']) ? $_POST['addons'] : [];
            $exact_notes = trim($_POST['exact_notes'] ?? '');

            if (empty($exact_notes)) {
                $error = "Please describe exactly what you want in the Custom Haircut instructions box.";
            } else {
                $haircut_name = "Custom Cut: $fade_type + $top_style";
                $is_custom = 1;
                $addon_text = !empty($addons) ? " | Add-ons: " . implode(", ", $addons) : "";
                $custom_details = "Fade: $fade_type | Top: $top_style$addon_text | Client Notes: $exact_notes";
                // Base custom price $30 + $5 per add-on + $10 if house call
                $price = 30.00 + (count($addons) * 5.00);
                if (stripos($location_choice, 'House Call') !== false) {
                    $price += 10.00;
                }
            }
        } else {
            $preset_id = (int)($_POST['preset_cut_id'] ?? 1);
            $found_cut = $haircuts[0];
            foreach ($haircuts as $c) {
                if ($c['id'] === $preset_id) {
                    $found_cut = $c;
                    break;
                }
            }
            $haircut_name = $found_cut['name'];
            $is_custom = 0;
            $custom_details = trim($_POST['preset_notes'] ?? '');
            $price = $found_cut['price'];
            if (stripos($location_choice, 'House Call') !== false) {
                $price += 10.00;
            }
        }

        if (empty($error)) {
            if ($edit_id) {
                $stmt = $pdo->prepare("UPDATE bookings SET haircut_name = ?, is_custom = ?, custom_details = ?, price = ?, booking_date = ?, booking_time = ?, location_choice = ? WHERE id = ? AND user_id = ?");
                $stmt->execute([$haircut_name, $is_custom, $custom_details, $price, $booking_date, $booking_time, $location_choice, $edit_id, $user_id]);
                header("Location: my-bookings.php?msg=updated");
                exit();
            } else {
                $stmt = $pdo->prepare("INSERT INTO bookings (user_id, haircut_name, is_custom, custom_details, price, booking_date, booking_time, location_choice) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $haircut_name, $is_custom, $custom_details, $price, $booking_date, $booking_time, $location_choice]);
                header("Location: my-bookings.php?msg=created");
                exit();
            }
        }
    }
}

require_once 'includes/header.php';
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card bg-card border-gold-subtle rounded-4 shadow-lg p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <span class="badge bg-gold text-dark fw-bold mb-2"><?= $edit_booking ? 'UPDATE SWAYCUTZ APPOINTMENT' : 'NEW SWAYCUTZ RESERVATION' ?></span>
                        <h2 class="fw-bold mb-0"><?= $edit_booking ? 'Modify Your Booking' : 'Book Your Chair with Keroni' ?></h2>
                    </div>
                    <div class="text-end">
                        <small class="text-secondary d-block">Estimated Total</small>
                        <span class="fs-3 fw-bold text-gold" id="livePriceDisplay">$25.00</span>
                    </div>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="booking.php" id="bookingForm" novalidate>
                    <?php if ($edit_booking): ?>
                        <input type="hidden" name="edit_id" value="<?= $edit_booking['id'] ?>">
                    <?php endif; ?>

                    <!-- Mode Switcher: Preset Style vs. Create Your Own Haircut -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-gold">Step 1: Choose Booking Type</label>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="booking_mode" id="modePreset" value="preset" <?= $default_mode === 'preset' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-gold w-100 py-3 fw-bold" for="modePreset">
                                    <i class="bi bi-scissors me-2"></i> Signature Style (11 Cuts)
                                </label>
                            </div>
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="booking_mode" id="modeCustom" value="custom" <?= $default_mode === 'custom' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-gold w-100 py-3 fw-bold" for="modeCustom">
                                    <i class="bi bi-sliders me-2"></i> Create Your Own Haircut
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- PANEL A: Preset Style Selection -->
                    <div id="presetSection" class="<?= $default_mode === 'custom' ? 'd-none' : '' ?>">
                        <div class="mb-3">
                            <label for="presetCutSelect" class="form-label fw-semibold">Select Haircut Style</label>
                            <select class="form-select bg-dark text-light border-secondary" id="presetCutSelect" name="preset_cut_id">
                                <?php foreach ($haircuts as $cut): ?>
                                    <?php
                                        $is_sel = ($edit_booking && $edit_booking['haircut_name'] === $cut['name']) || (!$edit_booking && $selected_cut_id === $cut['id']);
                                    ?>
                                    <option value="<?= $cut['id'] ?>" data-price="<?= $cut['price'] ?>" <?= $is_sel ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cut['name']) ?> — $<?= number_format($cut['price'], 2) ?> (<?= $cut['duration'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="presetNotes" class="form-label">Optional Quick Notes for Keroni (e.g., guard size, natural lineup)</label>
                            <input type="text" class="form-control bg-dark text-light border-secondary" id="presetNotes" name="preset_notes" value="<?= $edit_booking && !$edit_booking['is_custom'] ? htmlspecialchars($edit_booking['custom_details']) : '' ?>" placeholder="e.g., Keep the top at a #2 guard, crisp C-cups">
                        </div>
                    </div>

                    <!-- PANEL B: Create Your Own Haircut Builder -->
                    <div id="customSection" class="<?= $default_mode === 'preset' ? 'd-none' : '' ?>">
                        <div class="p-3 p-md-4 rounded-3 bg-dark border border-secondary mb-4">
                            <h5 class="fw-bold text-gold mb-3"><i class="bi bi-tools me-2"></i>Custom Haircut Engineer ($30 Base)</h5>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="customFade" class="form-label small fw-semibold">Fade / Taper Height</label>
                                    <select class="form-select bg-card text-light border-secondary" id="customFade" name="custom_fade">
                                        <option value="Low Taper">Low Taper</option>
                                        <option value="Mid Taper">Mid Taper</option>
                                        <option value="High Taper">High Taper</option>
                                        <option value="Low Skin Fade">Low Skin Fade</option>
                                        <option value="Mid Drop Fade">Mid Drop Fade</option>
                                        <option value="High Bald Fade">High Bald Fade</option>
                                        <option value="Burst Fade">Burst Fade</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="customTop" class="form-label small fw-semibold">Top Hair Styling</label>
                                    <select class="form-select bg-card text-light border-secondary" id="customTop" name="custom_top">
                                        <option value="Natural Curls / Texture">Natural Curls / Texture</option>
                                        <option value="Curl Sponge Twists">Curl Sponge Twists</option>
                                        <option value="360 Waves Trim">360 Waves Trim</option>
                                        <option value="Even Buzz / Caesar">Even Buzz / Caesar</option>
                                        <option value="High Top Box">High Top Box</option>
                                        <option value="Twists / Locs Perimeter Only">Twists / Locs Perimeter Only</option>
                                    </select>
                                </div>
                            </div>

                            <label class="form-label small fw-semibold d-block">Optional Add-Ons (+$5 each)</label>
                            <div class="d-flex flex-wrap gap-3 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input custom-addon" type="checkbox" name="addons[]" value="Beard Sculpt & Razor Line" id="addonBeard">
                                    <label class="form-check-label small" for="addonBeard">Beard Sculpt (+$5)</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input custom-addon" type="checkbox" name="addons[]" value="Freestyle Razor Part / Design" id="addonDesign">
                                    <label class="form-check-label small" for="addonDesign">Freestyle Part/Design (+$5)</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input custom-addon" type="checkbox" name="addons[]" value="Hot Towel & Color Enhancement" id="addonEnhance">
                                    <label class="form-check-label small" for="addonEnhance">Hot Towel + Enhancement (+$5)</label>
                                </div>
                            </div>

                            <div>
                                <label for="exactNotes" class="form-label fw-semibold text-gold">State Exactly What You Want *</label>
                                <textarea class="form-control bg-card text-light border-secondary" id="exactNotes" name="exact_notes" rows="3" placeholder="Tell Keroni your exact vision: guard numbers, hairline shape, side part placement, beard fade blend, etc."><?= $edit_booking && $edit_booking['is_custom'] ? htmlspecialchars($edit_booking['custom_details']) : '' ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Date, Time & Place -->
                    <label class="form-label fw-semibold text-gold">Step 2: Pick Date, Time &amp; Place</label>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="bookingDate" class="form-label small">Preferred Date *</label>
                            <input type="date" class="form-control bg-dark text-light border-secondary" id="bookingDate" name="booking_date" min="<?= date('Y-m-d') ?>" value="<?= $edit_booking ? htmlspecialchars($edit_booking['booking_date']) : date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="bookingTime" class="form-label small">Time Slot *</label>
                            <select class="form-select bg-dark text-light border-secondary" id="bookingTime" name="booking_time" required>
                                <?php
                                $slots = ['09:00 AM', '10:00 AM', '11:00 AM', '12:30 PM', '02:00 PM', '03:30 PM', '05:00 PM', '06:30 PM'];
                                foreach ($slots as $slot):
                                    $sel = ($edit_booking && $edit_booking['booking_time'] === $slot) ? 'selected' : '';
                                ?>
                                    <option value="<?= $slot ?>" <?= $sel ?>><?= $slot ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="locationChoice" class="form-label small">Location / Place *</label>
                            <select class="form-select bg-dark text-light border-secondary" id="locationChoice" name="location_choice" required>
                                <option value="SwayCutz Main Studio (St. George's)" <?= ($edit_booking && strpos($edit_booking['location_choice'], 'Main Studio') !== false) ? 'selected' : '' ?>>SwayCutz Main Studio (St. George's)</option>
                                <option value="Campus Pop-Up Chair (TAMCC)" <?= ($edit_booking && strpos($edit_booking['location_choice'], 'Campus') !== false) ? 'selected' : '' ?>>Campus Pop-Up Chair (TAMCC)</option>
                                <option value="VIP Mobile House Call (+$10)" <?= ($edit_booking && strpos($edit_booking['location_choice'], 'House Call') !== false) ? 'selected' : '' ?>>VIP Mobile House Call (+$10)</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top border-secondary">
                        <a href="my-bookings.php" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-gold px-4 py-2 fw-bold pulse-cta">
                            <i class="bi bi-check2-circle me-1"></i> <?= $edit_booking ? 'Save Changes' : 'Confirm SwayCutz Appointment' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
