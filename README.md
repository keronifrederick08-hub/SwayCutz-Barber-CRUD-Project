# SwayCutz — Barber Studio & Custom Haircut CRUD Web Application

## Overview & Concept
**SwayCutz** is a full-stack PHP and MySQL web application built for a barbering brand focused on precision fades, clean tapers, textured-hair grooming, custom cut engineering, appointment management, and direct client inquiries. It combines a dark-and-gold studio aesthetic (with an optional Light / Dark theme toggle) with session authentication, prepared PDO database queries, interactive jQuery features, and full CRUD (Create, Read, Update, Delete) appointment workflows.

## Founder & Master Barber
**Keroni Frederick** (age 18) is the founder and master barber behind **SwayCutz**. The platform presents his age-18 barbering background, profile portrait (`images/barber-profile.jpg`), barbering skill breakdown bars, client cut and rating highlights, and flexible booking options covering in-chair studio appointments, pop-ups, and mobile house calls.

## Tech Stack & Architecture
* **Backend:** PHP (PDO with prepared statements for database operations, `password_hash()` and `password_verify()` for authentication, and PHP sessions for access control)
* **Database:** MySQL (`swaycutz_db`) with `users`, `bookings`, and `messages` tables
* **Frontend:** HTML5, CSS3 (CSS custom properties `:root` and `body.light-theme`, transitions, transforms, hover overlays, and `@keyframes` animations), Bootstrap 5, Bootstrap Icons, Google Fonts (`Montserrat` and `Poppins`), and jQuery

## Application Pages & Workflows
* **Client Portal & Authentication (`index.php` & `logout.php`):** Entry point offering client login and new account registration, backed by hashed passwords and session handling; `logout.php` destroys the active session and redirects back to `index.php`.
* **Session Guard (`includes/auth_check.php`):** Protects authenticated pages so unauthenticated visitors are redirected to `index.php`.
* **Barber Profile & Dashboard (`profile.php`):** Showcases Keroni Frederick's founder profile, portrait frame and floating badge, barbering skills, service highlights, and a live count of the signed-in client's bookings.
* **11-Style Lookbook (`styles.php` & `includes/cuts_data.php`):** Displays all 11 signature haircut styles with pricing, service duration, descriptions, hover detail overlays, live category filter buttons (`All`, `Tapers`, `Skin & Burst Fades`, `Twists & Locs`, `360 Waves`), and a link into custom cut booking.
* **Signature & Custom Haircut Booking (`booking.php`):** Supports booking any of the 11 preset cuts or using the **Create Your Own Haircut** builder (selecting fade/taper height, top styling, optional add-ons, custom notes, date, time, and location), plus editing existing appointments via `?edit_id=` with live jQuery price calculation.
* **Appointment Management (`my-bookings.php`):** Displays the logged-in user's appointments with custom vs. signature indicators, prices, dates/times, locations, and notes, along with edit links and delete/cancellation (`DELETE`) actions with confirmation prompts.
* **Direct Contact (`contact.php`):** Allows signed-in users to send messages, event requests, or grooming questions that are stored in the `messages` table.

## Complete 11-Style Haircut Catalog (`includes/cuts_data.php`)
1. **Low Taper Fade** — Category: `taper` — Price: `$25.00` — Duration: `35 mins` — Image: `images/cuts/low-taper-fade.jpg`
2. **Mid Taper Fade** — Category: `taper` — Price: `$25.00` — Duration: `40 mins` — Image: `images/cuts/mid-taper-fade.jpg`
3. **High Skin Fade** — Category: `fade` — Price: `$30.00` — Duration: `45 mins` — Image: `images/cuts/high-skin-fade.jpg`
4. **Drop Fade + Sponge Twists** — Category: `twists` — Price: `$35.00` — Duration: `50 mins` — Image: `images/cuts/drop-fade-twists.jpg`
5. **Burst Fade (South of France)** — Category: `fade` — Price: `$35.00` — Duration: `45 mins` — Image: `images/cuts/burst-fade.jpg`
6. **360 Waves Cut & Razor Lineup** — Category: `waves` — Price: `$25.00` — Duration: `35 mins` — Image: `images/cuts/360-waves.jpg`
7. **Temp Fade (Brooklyn Fade)** — Category: `taper` — Price: `$25.00` — Duration: `35 mins` — Image: `images/cuts/temp-fade.jpg`
8. **Low Fade + Beard Sculpt & Hot Towel** — Category: `fade` — Price: `$40.00` — Duration: `55 mins` — Image: `images/cuts/fade-beard-sculpt.jpg`
9. **Classic High Top Fade** — Category: `fade` — Price: `$35.00` — Duration: `50 mins` — Image: `images/cuts/high-top-fade.jpg`
10. **Two-Strand Twists Trim & Taper** — Category: `twists` — Price: `$30.00` — Duration: `40 mins` — Image: `images/cuts/twists-taper.jpg`
11. **Kids Classic Taper & Lineup (Under 16)** — Category: `taper` — Price: `$18.00` — Duration: `30 mins` — Image: `images/cuts/kids-taper.jpg`

## Database Schema (`database.sql` — `swaycutz_db`)
* **`users`:** `id`, `full_name`, `email` (unique), `password_hash`, and `created_at`.
* **`bookings`:** `id`, `user_id` (foreign key referencing `users.id` with `ON DELETE CASCADE`), `haircut_name`, `is_custom`, `custom_details`, `price`, `booking_date`, `booking_time`, `location_choice`, `status`, `created_at`, and `updated_at`.
* **`messages`:** `id`, `user_id` (foreign key referencing `users.id` with `ON DELETE SET NULL`), `sender_name`, `sender_email`, `subject`, `message`, and `submitted_at`.

## Project File Structure
```text
SwayCutz-Barber-CRUD-Project/
├── database.sql
├── index.php
├── profile.php
├── styles.php
├── booking.php
├── my-bookings.php
├── contact.php
├── logout.php
├── css/
│   └── style.css
├── js/
│   └── app.js
├── includes/
│   ├── db.php
│   ├── auth_check.php
│   ├── cuts_data.php
│   ├── header.php
│   └── footer.php
└── images/
    ├── barber-profile.jpg
    └── cuts/
        ├── low-taper-fade.jpg
        ├── mid-taper-fade.jpg
        ├── high-skin-fade.jpg
        ├── drop-fade-twists.jpg
        ├── burst-fade.jpg
        ├── 360-waves.jpg
        ├── temp-fade.jpg
        ├── fade-beard-sculpt.jpg
        ├── high-top-fade.jpg
        ├── twists-taper.jpg
        └── kids-taper.jpg