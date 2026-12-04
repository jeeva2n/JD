<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';

function h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function icon($name)
{
    $paths = [
        'phone' => '<path d="M7 3h4l2 6-3 2q2 5 7 7l2-3 6 2v4q0 2-2 2C9 23 3 17 3 7q0-2 2-2z"/>',
        'mail' => '<rect x="3" y="6" width="26" height="20" rx="2"/><path d="m3 8 13 9 13-9"/>',
        'pin' => '<path d="M16 3q9 0 9 9 0 8-9 17-9-9-9-17 0-9 9-9z"/><circle cx="16" cy="12" r="4"/>',
        'calendar' => '<rect x="4" y="6" width="24" height="23" rx="2"/><path d="M4 13h24M10 3v6M22 3v6M10 19h3M19 19h3M10 24h3"/>',
        'scales' => '<path d="M16 4v24M9 28h14M6 11h20M16 4l-2 3h4zM7 11l-5 10h10zM25 11l-5 10h10zM2 21q5 6 10 0M20 21q5 6 10 0"/>',
        'building' => '<path d="M6 29V6l10-3 10 3v23M6 29h20M12 29v-6h8v6M11 10h2M19 10h2M11 15h2M19 15h2"/>',
        'clock' => '<circle cx="16" cy="16" r="12"/><path d="M16 9v7l5 3"/>',
        'check' => '<path d="m6 17 7 7L27 8"/>',
        'doc' => '<path d="M8 3h12l6 6v20H8zM20 3v7h6M12 14h10M12 18h10M12 22h6"/>',
        'people' => '<circle cx="16" cy="7" r="4"/><circle cx="5" cy="16" r="3"/><circle cx="27" cy="16" r="3"/><path d="M10 18v-3q6-5 12 0v3M1 29v-5q4-5 8 0l5 2M31 29v-5q-4-5-8 0l-5 2M10 30l6-6 6 6"/>',
        'briefcase' => '<rect x="3" y="10" width="26" height="17" rx="2"/><path d="M11 10V5h10v5M3 17q13 6 26 0M14 17h4v5h-4z"/>',
        'shield' => '<path d="m16 3 10 5v9q0 8-10 13C6 25 6 21 6 17V8zM11 16l4 4 7-9"/>',
    ];
    $d = $paths[$name] ?? $paths['doc'];

    return '<svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}

// Practice areas actually offered by the firm (mirrors practice-areas.php).
$consultServices = [
    ['Corporate & Commercial Law', 'briefcase'],
    ['Civil Litigation', 'scales'],
    ['Arbitration', 'people'],
    ['Property & Real Estate', 'building'],
    ['Family & Personal Legal Matters', 'shield'],
    ['Other Legal Matters', 'doc'],
];

// ── CSRF protection ──
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfValid(string $token): bool
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// ── Input sanitization ──
function sanitizeInput(string $value): string
{
    return trim(htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'));
}

// ── Form handling ──
$formSuccess = false;
$formErrors = [];
$csrfToken = csrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment'])) {
    // CSRF validation
    if (!csrfValid($_POST['csrf_token'] ?? '')) {
        $formErrors[] = 'Invalid security token. Please refresh the page and try again.';
    } else {
        // Sanitize all inputs
        $fullName = sanitizeInput($_POST['fullName'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $phone = sanitizeInput($_POST['phone'] ?? '');
        $practiceArea = sanitizeInput($_POST['practiceArea'] ?? '');
        $prefDate = sanitizeInput($_POST['prefDate'] ?? '');
        $prefTime = sanitizeInput($_POST['prefTime'] ?? '');
        $message = sanitizeInput($_POST['message'] ?? '');

        // Server-side validation
        if ($fullName === '') {
            $formErrors[] = 'Full name is required.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $formErrors[] = 'A valid email address is required.';
        }
        if ($phone === '') {
            $formErrors[] = 'Phone number is required.';
        }
        if ($practiceArea === '') {
            $formErrors[] = 'Please select a practice area.';
        }
        if ($prefDate === '') {
            $formErrors[] = 'Preferred consultation date is required.';
        }
        if ($prefTime === '') {
            $formErrors[] = 'Preferred time is required.';
        }
        if ($message === '') {
            $formErrors[] = 'Please describe your legal matter.';
        }

        if (empty($formErrors)) {
            $formSuccess = true;
            // Regenerate CSRF token after successful submission
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $csrfToken = $_SESSION['csrf_token'];
        }
    }
}

$faqs = [
    ['How can I book a consultation?', 'Fill out the appointment request form on this page with your preferred date and time. You can also call or email our office directly and our team will assist you.'],
    ['What documents should I bring?', 'Please bring any documents relevant to your matter — agreements, notices, correspondence, ID proof, and prior orders. If you are unsure, our team will advise you when confirming the appointment.'],
    ['Can I request an online consultation?', 'Yes. Online and telephonic consultations are available on request. Mention your preference in the form and our office will confirm the arrangements.'],
    ['How will my appointment be confirmed?', 'Our team reviews every enquiry and a member of our office will contact you by phone or email to confirm the date, time, and mode of consultation.'],
    ['What are your office hours?', 'Our office is open Monday to Friday, 9:30 AM to 6:00 PM, and Saturdays by prior appointment. Contact us to arrange a time outside these hours.'],
];
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <base href="<?php echo rtrim(BASE_PATH, '/') . '/'; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking & Contact Us | <?= h(SITE_NAME) ?></title>
    <meta name="description"
        content="Book a legal consultation with <?= h(SITE_NAME) ?>. Reach our office by phone, email, or request an appointment online.">
    <link rel="stylesheet" href="assets/css/pages/contact.css">
    <link rel="stylesheet" href="assets/css/components/legal-motifs.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="preload" as="image" href="assets/images/get in touch.jpg" fetchpriority="high">
</head>

<body>
    <?php require __DIR__ . '/includes/nav.php'; ?>

    <main>
        <!-- 01. Hero -->
        <section class="hero contact-hero" aria-labelledby="contact-title">
            <div class="hero-inner">
                <div class="hero-copy">
                    <p class="eyebrow">GET IN TOUCH</p>
                    <h1 id="contact-title">Booking & Contact Us</h1>
                    <p class="hero-subtitle">We're Here to Help You</p>
                    <p class="hero-description">Reach out to <?= h(ADVOCATE_NAME) ?> at <?= h(SITE_NAME) ?> to discuss
                        your legal needs and arrange a consultation with an experienced advocate.</p>
                </div>
            </div>
        </section>

        <!-- 02. Quick contact information -->
        <section class="contact-section" aria-labelledby="quick-contact-title">
            <span class="legal-motif legal-motif--books legal-motif--corner-right" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M14 66h46M14 56h42a4 4 0 0 1 4 4v6H14zM14 56v10" />
                    <path d="M18 46h40a4 4 0 0 1 4 4v6H18zM18 46v10" />
                    <path d="M24 36h38a4 4 0 0 1 4 4v6H24zM24 36v10" />
                    <path d="M56 56v10M60 46v10" />
                    <path d="M30 51h18M26 61h22M34 41h18" />
                </svg>
            </span>
            <div class="container">
                <header class="section-heading">
                    <h2 id="quick-contact-title">Quick Contact Information</h2>
                    <p>Choose the most convenient way to connect with our office.</p>
                </header>
                <div class="contact-cards">
                    <a class="contact-card" href="tel:<?= h(preg_replace('/[^0-9+]/', '', PHONE)) ?>">
                        <span class="contact-card__icon"><?= icon('phone') ?></span>
                        <h3>Call Our Office</h3>
                        <p><?= h(PHONE) ?><br><?= h(PHONE_ALT) ?></p>
                    </a>
                    <a class="contact-card" href="mailto:<?= h(CONTACT_EMAIL) ?>">
                        <span class="contact-card__icon"><?= icon('mail') ?></span>
                        <h3>Email Us</h3>
                        <p><?= h(CONTACT_EMAIL) ?></p>
                    </a>
                    <div class="contact-card">
                        <span class="contact-card__icon"><?= icon('pin') ?></span>
                        <h3>Visit Our Office</h3>
                        <p><?= h(ADDRESS_LINE1) ?><br><?= h(ADDRESS_LINE2) ?></p>
                    </div>
                    <a class="contact-card" href="contact.php#appointment">
                        <span class="contact-card__icon"><?= icon('calendar') ?></span>
                        <h3>Book Consultation</h3>
                        <p>Request an appointment online</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- 03. Book an appointment -->
        <section class="contact-section" id="appointment" aria-labelledby="appointment-title">
            <span class="legal-motif legal-motif--diary legal-motif--corner-left" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <rect x="18" y="10" width="46" height="60" rx="3" />
                    <path d="M26 10v60M52 10v60" />
                    <path d="M36 10v26l5-3 5 3V10" />
                    <path d="M31 44h14M31 50h10" />
                </svg>
            </span>
            <div class="container appointment-wrap">
                <div class="appointment-aside">
                    <h2 id="appointment-title">Book an Appointment</h2>
                    <p>Share a few details about your matter and your preferred schedule. Our team will review your
                        request and get back to you to confirm the consultation.</p>
                    <ul class="aside-list">
                        <li><?= icon('check') ?><span>Confidential and handled with care.</span></li>
                        <li><?= icon('check') ?><span>Flexible in-person, phone, or online consultations.</span></li>
                        <li><?= icon('check') ?><span>Reviewed by an experienced legal professional.</span></li>
                    </ul>
                    <img class="appointment-aside__image"
                        src="assets/images/Luxury%20Law%20Books%20and%20Gavel%20Branding%20Set.png"
                        alt="Luxury Law Books and Gavel — JD ASSOCIATES LLP legal consultation" loading="lazy"
                        decoding="async" width="640" height="480">
                </div>

                <form class="appointment-form" method="post" action="contact.php#appointment" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                    <?php if ($formSuccess): ?>
                        <p class="form-note" role="status"
                            style="grid-column:1/-1;background:#eef6ec;border:1px solid #cfe3c8;color:#2f6b32;padding:14px 16px;border-radius:10px;">
                            Thank you — your appointment request has been received. Our office will contact you shortly to
                            confirm.</p>
                    <?php endif; ?>
                    <?php if (!empty($formErrors)): ?>
                        <div class="form-errors" role="alert"
                            style="grid-column:1/-1;background:#fdecea;border:1px solid #e3b3b3;color:#8a1f1f;padding:14px 16px;border-radius:10px;margin-bottom:16px;">
                            <strong>Please fix the following:</strong>
                            <ul style="margin:8px 0 0 0;padding-left:20px;">
                                <?php foreach ($formErrors as $err): ?>
                                    <li><?= h($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="form-field">
                            <label for="fullName">Full Name <span class="req">*</span></label>
                            <input type="text" id="fullName" name="fullName" autocomplete="name" required>
                        </div>
                        <div class="form-field">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <input type="email" id="email" name="email" autocomplete="email" required>
                        </div>
                        <div class="form-field">
                            <label for="phone">Phone Number <span class="req">*</span></label>
                            <input type="tel" id="phone" name="phone" autocomplete="tel" required>
                        </div>
                        <div class="form-field">
                            <label for="practiceArea">Practice Area <span class="req">*</span></label>
                            <select id="practiceArea" name="practiceArea" required>
                                <option value="" selected disabled>Select a practice area</option>
                                <?php foreach ($consultServices as [$label, $sym]): ?>
                                    <option value="<?= h($label) ?>"><?= h($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="prefDate">Preferred Consultation Date <span class="req">*</span></label>
                            <input type="date" id="prefDate" name="prefDate" required>
                        </div>
                        <div class="form-field">
                            <label for="prefTime">Preferred Time <span class="req">*</span></label>
                            <input type="time" id="prefTime" name="prefTime" required>
                        </div>
                        <div class="form-field form-field--full">
                            <label for="message">Brief Description of Your Legal Matter <span
                                    class="req">*</span></label>
                            <textarea id="message" name="message" required
                                placeholder="Briefly describe how we can help..."></textarea>
                        </div>
                        <button type="submit" name="appointment" value="1" class="form-submit">Submit Appointment
                            Request</button>
                        <p class="form-note">Your information is kept strictly confidential and used only to respond to
                            your
                            enquiry.</p>
                    </div>
                </form>
            </div>
        </section>

        <!-- 04. Consultation services -->
        <section class="contact-section" aria-labelledby="services-title">
            <span class="legal-motif legal-motif--briefcase legal-motif--corner-right" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <rect x="12" y="26" width="56" height="38" rx="4" />
                    <path d="M28 26v-6a4 4 0 0 1 4-4h16a4 4 0 0 1 4 4v6" />
                    <path d="M12 40h22M46 40h22M34 40h12v8H34z" />
                    <path d="M20 40v6M60 40v6" />
                </svg>
            </span>
            <div class="container">
                <header class="section-heading">
                    <h2 id="services-title">Consultation Services</h2>
                    <p>Expert guidance across the practice areas our firm handles.</p>
                </header>
                <div class="service-grid">
                    <?php foreach ($consultServices as [$label, $sym]): ?>
                        <div class="service-item">
                            <span class="service-item__icon"><?= icon($sym) ?></span>
                            <h3><?= h($label) ?></h3>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 05. What happens next -->
        <section class="contact-section" aria-labelledby="next-title">
            <div class="container">
                <header class="section-heading">
                    <h2 id="next-title">What Happens Next?</h2>
                    <p>A simple, transparent process from enquiry to consultation.</p>
                </header>
                <div class="steps-grid">
                    <div class="step-card">
                        <span class="step-card__num">1</span>
                        <h3>Submit Your Request</h3>
                        <p>Complete the appointment form with your details and preferred schedule.</p>
                    </div>
                    <div class="step-card">
                        <span class="step-card__num">2</span>
                        <h3>We Review Your Enquiry</h3>
                        <p>Our team carefully reviews your matter to prepare for the consultation.</p>
                    </div>
                    <div class="step-card">
                        <span class="step-card__num">3</span>
                        <h3>We Confirm With You</h3>
                        <p>Our office contacts you to confirm the date, time, and mode of consultation.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 06. Visit our office -->
        <section class="contact-section" aria-labelledby="visit-title">
            <span class="legal-motif legal-motif--constitution legal-motif--corner-left" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M18 14h38a4 4 0 0 1 4 4v52H22a4 4 0 0 1-4-4z" />
                    <path d="M18 14v52a4 4 0 0 0 4 4M56 18v48" />
                    <circle cx="39" cy="42" r="9" />
                    <path d="M39 33v18M30 42h18M33 36l12 12M45 36 33 48" />
                </svg>
            </span>
            <div class="container">
                <header class="section-heading">
                    <h2 id="visit-title">Visit Our Office</h2>
                    <p>Drop by for an in-person consultation at our office.</p>
                </header>
                <div class="visit-wrap">
                    <div class="visit-info">
                        <div class="visit-block">
                            <span class="visit-block__icon"><?= icon('pin') ?></span>
                            <div>
                                <h3>Office Address</h3>
                                <p><?= h(ADDRESS_LINE1) ?><br><?= h(ADDRESS_LINE2) ?></p>
                            </div>
                        </div>
                        <div class="visit-block">
                            <span class="visit-block__icon"><?= icon('clock') ?></span>
                            <div>
                                <h3>Working Hours</h3>
                                <p>Monday – Friday: 9:30 AM – 6:00 PM<br>Saturday: By prior appointment</p>
                            </div>
                        </div>
                        <div class="visit-block">
                            <span class="visit-block__icon"><?= icon('building') ?></span>
                            <div>
                                <h3>Directions & Parking</h3>
                                <p>Visitor parking is available on-site. Please share your vehicle details in advance so
                                    we
                                    can assist with access.</p>
                            </div>
                        </div>
                    </div>
                    <div class="visit-map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3886.766351435664!2d80.09031297507785!3d13.050538987271981!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTPCsDAzJzAxLjkiTiA4MMKwMDUnMzQuNCJF!5e0!3m2!1sen!2sin!4v1796362467083!5m2!1sen!2sin"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                </div>
            </div>
        </section>

        <!-- 07. FAQ -->
        <section class="contact-section" aria-labelledby="faq-title">
            <span class="legal-motif legal-motif--gown legal-motif--corner-right" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M31 12l9 6 9-6 8 8-5 8-3-1v30l9 11H21l9-11V27l-3 1-5-8z" />
                    <path d="M35 17l5 8 5-8" />
                    <path d="M36 20h3v11h-3zM42 20h3v11h-3z" />
                    <path d="M27 42l-7 15M40 46v22M53 42l7 15" />
                    <path d="M32 34l-4 8M48 34l4 8" />
                </svg>
            </span>
            <div class="container">
                <header class="section-heading">
                    <h2 id="faq-title">Frequently Asked Questions</h2>
                    <p>Answers to common questions about booking a consultation.</p>
                </header>
                <div class="faq-list">
                    <?php foreach ($faqs as [$q, $a]): ?>
                        <details class="faq-item">
                            <summary><?= h($q) ?></summary>
                            <div class="faq-item__answer"><?= h($a) ?></div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 08. Final CTA -->
        <section class="contact-cta" aria-labelledby="cta-title">
            <span class="legal-motif legal-motif--stamp legal-motif--corner-left" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M35 10h10v16H35z" />
                    <path d="M31 26h18l5 18H26z" />
                    <path d="M22 44h36v14H22z" />
                    <path d="M30 58v8M50 58v8" />
                    <ellipse cx="40" cy="70" rx="9" ry="4" />
                </svg>
            </span>
            <span class="legal-motif legal-motif--recorder legal-motif--corner-right" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <rect x="28" y="10" width="24" height="58" rx="5" />
                    <rect x="33" y="17" width="14" height="9" rx="1" />
                    <path d="M35 31h10M35 35h10M35 39h10" />
                    <circle cx="40" cy="50" r="7" />
                    <circle cx="40" cy="50" r="2.5" />
                    <path d="M35 64h10M52 22h3v12h-3z" />
                    <circle cx="32" cy="14" r="1" />
                </svg>
            </span>
            <div class="container">
                <h2 id="cta-title">Let Us Help You Find the Right Legal Way Forward.</h2>
                <p>Connect with our team today and take the first step toward clear, practical legal counsel.</p>
                <div class="cta-buttons">
                    <a class="cta-btn cta-btn--primary" href="contact.php#appointment">Book a Consultation</a>
                    <a class="cta-btn cta-btn--ghost" href="mailto:<?= h(CONTACT_EMAIL) ?>">Contact Our Team</a>
                </div>
            </div>
        </section>

        <?php require __DIR__ . '/includes/footer.php'; ?>
</body>

</html>