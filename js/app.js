/* ============================================================================
   SwayCutz Interactive jQuery & UI Script
   ============================================================================ */

$(document).ready(function () {

    // 1. Light / Dark Mode Theme Toggle with localStorage Persistence
    function syncThemeButton() {
        const isLight = $('body').hasClass('light-theme');
        if (isLight) {
            $('#themeIcon').removeClass('bi-sun-fill').addClass('bi-moon-stars-fill');
            $('#themeText').text('Dark');
        } else {
            $('#themeIcon').removeClass('bi-moon-stars-fill').addClass('bi-sun-fill');
            $('#themeText').text('Light');
        }
    }
    syncThemeButton();

    $('#themeToggleBtn').on('click', function () {
        $('body').toggleClass('light-theme');
        const isLight = $('body').hasClass('light-theme');
        localStorage.setItem('swaycutz_theme', isLight ? 'light' : 'dark');
        syncThemeButton();
    });

    // 2. Initialize Bootstrap Tooltips
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));

    // 3. Scroll-Triggered Slide-In Animations
    function checkAnimations() {
        const windowBottom = $(window).scrollTop() + $(window).height();
        $('.animation-element').each(function () {
            const elementTop = $(this).offset().top + 40;
            if (windowBottom > elementTop) {
                $(this).addClass('in-view');
            }
        });
    }
    checkAnimations();
    $(window).on('scroll resize', checkAnimations);

    // 4. Cut Styles Category Filter (styles.php)
    $('.filter-btn').on('click', function () {
        $('.filter-btn').removeClass('active btn-gold').addClass('btn-outline-gold');
        $(this).removeClass('btn-outline-gold').addClass('active btn-gold');

        const selectedCategory = $(this).data('filter');
        $('.cut-item').each(function () {
            const itemCategory = $(this).data('category');
            if (selectedCategory === 'all' || itemCategory === selectedCategory) {
                $(this).fadeIn(220);
            } else {
                $(this).fadeOut(180);
            }
        });
    });

    // 5. Booking Mode Toggle & Live Price Calculator (booking.php)
    function updateBookingPrice() {
        const mode = $('input[name="booking_mode"]:checked').val();
        if (mode === 'custom') {
            $('#signatureCutSection').hide();
            $('#customCutSection').fadeIn(200);

            let total = parseFloat($('#customBase').find(':selected').data('price')) || 30;
            total += parseFloat($('#customTop').find(':selected').data('price')) || 0;
            $('.custom-addon:checked').each(function () {
                total += parseFloat($(this).data('price')) || 0;
            });
            $('#livePriceDisplay').text('$' + total.toFixed(2));
        } else {
            $('#customCutSection').hide();
            $('#signatureCutSection').fadeIn(200);

            const sigPrice = parseFloat($('#signatureCutSelect').find(':selected').data('price')) || 25;
            $('#livePriceDisplay').text('$' + sigPrice.toFixed(2));
        }
    }

    if ($('#bookingForm').length) {
        updateBookingPrice();
        $('input[name="booking_mode"], #signatureCutSelect, #customBase, #customTop, .custom-addon').on('change', updateBookingPrice);
    }

    // 6. Confirm Before Canceling/Deleting a Booking (my-bookings.php)
    $('.delete-booking-form').on('submit', function (e) {
        if (!confirm('Are you sure you want to cancel and remove this appointment?')) {
            e.preventDefault();
        }
    });

});