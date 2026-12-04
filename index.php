<?php
require __DIR__ . '/includes/config.php';
// Replace these values with your firm's verified contact details.
$firm = SITE_NAME;
$phone = PHONE; // Example format: +919876543210
$email = CONTACT_EMAIL; // Your consultation email address
$address1 = ADDRESS_LINE1;
$address2 = ADDRESS_LINE2;
function esc($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
$logo = file_exists(__DIR__ . '/assets/images/Logo.jpeg')
    ? 'assets/images/Logo.jpeg'
    : (file_exists(__DIR__ . '/assets/logo.svg') ? 'assets/logo.svg' : (file_exists(__DIR__ . '/assets/logo.png') ? 'assets/logo.png' : ''));
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <base href="<?php echo rtrim(BASE_PATH, '/') . '/'; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($firm) ?> | Advocates & Legal Consultants</title>
    <link rel="stylesheet" href="assets/css/pages/home.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="preload" as="image" href="assets/images/golden-lady-justice.png" fetchpriority="high">
    <link rel="preload" as="font" href="assets/fonts/marcellus-latin.woff2" type="font/woff2" crossorigin>
    <link rel="preload" as="font" href="assets/fonts/dm-sans-latin.woff2" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/css/pages/intro.css">
    <script src="assets/js/intro.js" defer></script>
</head>

<body>
    <div class="page-intro" id="page-intro" aria-hidden="true">
        <div class="page-intro__loader">
            <span class="page-intro__ring" aria-hidden="true"></span>
            <img class="page-intro__image" src="assets/images/golden-lady-justice.png" alt="">
        </div>
    </div>
    <?php require __DIR__ . '/includes/nav.php'; ?>
    <aside class="social-dock" aria-label="Connect with us">
        <a class="social-dock__link social-dock__whatsapp" href="https://wa.me/919884728889" target="_blank"
            rel="noopener noreferrer" aria-label="Chat on WhatsApp">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path
                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
            </svg>
            <span class="social-dock__tooltip">WhatsApp</span>
        </a>
        <a class="social-dock__link social-dock__facebook" href="https://facebook.com" target="_blank"
            rel="noopener noreferrer" aria-label="Visit our Facebook page">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path
                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
            </svg>
            <span class="social-dock__tooltip">Facebook</span>
        </a>
        <a class="social-dock__link social-dock__instagram" href="https://instagram.com" target="_blank"
            rel="noopener noreferrer" aria-label="Follow us on Instagram">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path
                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z" />
            </svg>
            <span class="social-dock__tooltip">Instagram</span>
        </a>
        <a class="social-dock__link social-dock__linkedin" href="https://linkedin.com" target="_blank"
            rel="noopener noreferrer" aria-label="Connect on LinkedIn">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path
                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
            </svg>
            <span class="social-dock__tooltip">LinkedIn</span>
        </a>
        <a class="social-dock__link social-dock__map" href="https://maps.google.com/?q=JD+Associates+LLP+Chennai"
            target="_blank" rel="noopener noreferrer" aria-label="Find us on the map">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path
                    d="M12 0C7.802 0 4 3.403 4 7.602 4 11.8 7.469 16.812 10.817 21.093A2.002 2.002 0 0012 22a2.002 2.002 0 001.183-.907C16.531 16.812 20 11.8 20 7.602 20 3.403 16.198 0 12 0zm0 11a3 3 0 110-6 3 3 0 010 6z" />
            </svg>
            <span class="social-dock__tooltip">Map Location</span>
        </a>
    </aside>
    <main>
        <section class="hero" aria-labelledby="hero-title">
            <span class="legal-motif legal-motif--pen" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M14 66l6-16L56 14q3-3 6 0l4 4q3 3 0 6L30 60l-16 6Z" />
                    <path d="M20 50l10 10M52 18l10 10" />
                    <path d="M14 66l5-5 4 4-9 1ZM26 54l-3 3M32 48l-3 3" />
                </svg>
            </span>
            <div class="hero-inner">
                <div class="hero-copy">
                    <p class="eyebrow">LAW FIRM IN CHENNAI, TAMIL NADU</p>
                    <h1 id="hero-title"><span>JD ASSOCIATES</span> <span>LLP</span></h1>
                    <p class="hero-subtitle">ADVOCATES & LEGAL CONSULTANTS</p>
                    <p class="hero-description">Professional legal guidance and dependable representation, built on
                        integrity,
                        commitment and trust.</p>
                    <div class="hero-actions">
                        <button class="split-button consultation" data-contact><span class="plus">+</span><span
                                class="button-label">TALK TO A LAWYER</span></button>
                        <button class="split-button header-contact hero-contact" data-contact><span
                                class="plus">+</span><span class="button-label">CONTACT US</span></button>
                    </div>
                </div>
                <figure class="hero-figure">
                    <span class="hero-figure__halo" aria-hidden="true"></span>
                    <span class="hero-figure__rule" aria-hidden="true"></span>
                    <img class="hero-statue" src="assets/images/golden-lady-justice.png"
                        alt="Golden Lady Justice statue holding scales and a sword" width="1024" height="1536"
                        fetchpriority="high" decoding="async">
                </figure>
            </div>
        </section>

        <!-- About Section -->
        <section class="about-preview" aria-labelledby="about-preview-title">
            <span class="legal-motif legal-motif--folder" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M12 22h20l5 6h31v38H12z" />
                    <path d="M12 30h56" />
                    <path d="M22 22V14h18l6 8" />
                    <path d="M26 43h28M26 51h20M26 59h24" />
                </svg>
            </span>
            <div class="about-preview-inner">
                <span class="legal-motif legal-motif--books" aria-hidden="true">
                    <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                        <path d="M14 66h46M14 56h42a4 4 0 0 1 4 4v6H14zM14 56v10" />
                        <path d="M18 46h40a4 4 0 0 1 4 4v6H18zM18 46v10" />
                        <path d="M24 36h38a4 4 0 0 1 4 4v6H24zM24 36v10" />
                        <path d="M56 56v10M60 46v10" />
                        <path d="M30 51h18M26 61h22M34 41h18" />
                    </svg>
                </span>
                <div class="about-preview-copy">
                    <p class="about-preview-eyebrow">ABOUT JD ASSOCIATES</p>
                    <h2 id="about-preview-title">Integrity, Commitment & Trust</h2>
                    <p>A Chennai-based law firm delivering clear, practical legal counsel for individuals and
                        businesses. We combine deep legal expertise with a client-focused approach to help you navigate
                        complex challenges with confidence.</p>
                    <a href="about.php" class="about-preview-link">More About Us <svg width="20" height="20"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg></a>
                </div>
                <div class="about-preview-stats">
                    <div class="about-preview-stat">
                        <span class="about-preview-stat-num">15+</span>
                        <span class="about-preview-stat-label">Years of Practice</span>
                    </div>
                    <div class="about-preview-stat">
                        <span class="about-preview-stat-num">11</span>
                        <span class="about-preview-stat-label">Practice Areas</span>
                    </div>
                    <div class="about-preview-stat">
                        <span class="about-preview-stat-num">500+</span>
                        <span class="about-preview-stat-label">Clients Served</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Practice Areas Section -->
        <section class="practice-preview" aria-labelledby="practice-preview-title">
            <span class="legal-motif legal-motif--briefcase" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <rect x="12" y="26" width="56" height="38" rx="4" />
                    <path d="M28 26v-6a4 4 0 0 1 4-4h16a4 4 0 0 1 4 4v6" />
                    <path d="M12 40h22M46 40h22M34 40h12v8H34z" />
                    <path d="M20 40v6M60 40v6" />
                </svg>
            </span>
            <span class="legal-motif legal-motif--laptop" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M18 18h44v32H18zM23 24h34v20H23z" />
                    <path d="M14 58h52l7 8H7z" />
                    <path d="M34 62h12" />
                </svg>
            </span>
            <span class="legal-motif legal-motif--diary" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <rect x="18" y="10" width="46" height="60" rx="3" />
                    <path d="M26 10v60M52 10v60" />
                    <path d="M36 10v26l5-3 5 3V10" />
                    <path d="M31 44h14M31 50h10" />
                </svg>
            </span>
            <div class="practice-preview-inner">
                <header class="practice-preview-header">
                    <h2 id="practice-preview-title">Our Practice Areas</h2>
                    <p>Comprehensive legal expertise across diverse fields</p>
                    <a href="practice-areas.php" class="practice-preview-link">View All Practice Areas <svg width="20"
                            height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg></a>
                </header>
                <div class="practice-preview-grid">
                    <article class="practice-preview-card">
                        <div class="practice-preview-icon">
                            <svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="M16 4v24M9 28h14M6 11h20M16 4l-2 3h4zM7 11l-5 10h10zM25 11l-5 10h10zM2 21q5 6 10 0M20 21q5 6 10 0" />
                            </svg>
                        </div>
                        <h3>Arbitration Law</h3>
                        <p>ICA, Domestic & International Arbitrations</p>
                    </article>
                    <article class="practice-preview-card">
                        <div class="practice-preview-icon">
                            <svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M8 3h12l6 6v20H8zM20 3v7h6M12 14h10M12 18h10M12 22h6M4 7v22h4" />
                                <path d="m24 20 5 2v4q-1 4-5 5-4-1-5-5v-4zM22 25l2 2 3-3" />
                            </svg>
                        </div>
                        <h3>Commercial Litigation</h3>
                        <p>Civil Law & Dispute Resolution</p>
                    </article>
                    <article class="practice-preview-card">
                        <div class="practice-preview-icon">
                            <svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="16" cy="7" r="4" />
                                <circle cx="5" cy="16" r="3" />
                                <circle cx="27" cy="16" r="3" />
                                <path
                                    d="M10 18v-3q6-5 12 0v3M1 29v-5q4-5 8 0l5 2M31 29v-5q-4-5-8 0l-5 2M10 30l6-6 6 6M10 20l6 4 6-4" />
                            </svg>
                        </div>
                        <h3>Constitutional Law</h3>
                        <p>Fundamental Rights & Public Interest</p>
                    </article>
                    <article class="practice-preview-card">
                        <div class="practice-preview-icon">
                            <svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="10" width="26" height="17" rx="2" />
                                <path d="M11 10V5h10v5M3 17q13 6 26 0M14 17h4v5h-4z" />
                            </svg>
                        </div>
                        <h3>Corporate & Insolvency</h3>
                        <p>IBC, Mergers & Acquisitions</p>
                    </article>
                    <article class="practice-preview-card">
                        <div class="practice-preview-icon">
                            <svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="m16 3 10 5v9q0 8-10 13C6 25 6 21 6 17V8zM11 16l4 4 7-9M2 14v9l5 6M30 14v9l-5 6" />
                            </svg>
                        </div>
                        <h3>Criminal Law</h3>
                        <p>White Collar, PMLA & Regulatory</p>
                    </article>
                    <article class="practice-preview-card">
                        <div class="practice-preview-icon">
                            <svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="M16 28V13M16 19C3 19 5 5 5 5s14 1 11 14zM16 14C15 3 28 3 28 3s1 12-12 11zM7 27h18M10 24h12M10 9l6 10M23 8l-7 6" />
                            </svg>
                        </div>
                        <h3>Environmental Laws</h3>
                        <p>Compliance, Litigation & Policy</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Expertise Section -->
        <section class="expertise-preview" aria-labelledby="expertise-preview-title">
            <span class="legal-motif legal-motif--gown" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M31 12l9 6 9-6 8 8-5 8-3-1v30l9 11H21l9-11V27l-3 1-5-8z" />
                    <path d="M35 17l5 8 5-8" />
                    <path d="M36 20h3v11h-3zM42 20h3v11h-3z" />
                    <path d="M27 42l-7 15M40 46v22M53 42l7 15" />
                    <path d="M32 34l-4 8M48 34l4 8" />
                </svg>
            </span>
            <span class="legal-motif legal-motif--constitution" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M18 14h38a4 4 0 0 1 4 4v52H22a4 4 0 0 1-4-4z" />
                    <path d="M18 14v52a4 4 0 0 0 4 4M56 18v48" />
                    <circle cx="39" cy="42" r="9" />
                    <path d="M39 33v18M30 42h18M33 36l12 12M45 36 33 48" />
                </svg>
            </span>
            <div class="expertise-preview-inner">
                <header class="expertise-preview-header">
                    <h2 id="expertise-preview-title">Our Expertise</h2>
                    <p>Complete legal solutions across courts, tribunals and corporate practice</p>
                    <a href="expertise.php" class="expertise-preview-link">Explore Our Expertise <svg width="20"
                            height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg></a>
                </header>
                <div class="expertise-preview-grid">
                    <article class="expertise-preview-card">
                        <div class="expertise-preview-icon">
                            <svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="M16 4v24M9 28h14M6 11h20M16 4l-2 3h4zM7 11l-5 10h10zM25 11l-5 10h10zM2 21q5 6 10 0M20 21q5 6 10 0" />
                            </svg>
                        </div>
                        <h3>Litigation Across Courts & Tribunals</h3>
                        <p>Representation before all tiers of the judiciary</p>
                    </article>
                    <article class="expertise-preview-card">
                        <div class="expertise-preview-icon">
                            <svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="16" cy="7" r="4" />
                                <circle cx="5" cy="16" r="3" />
                                <circle cx="27" cy="16" r="3" />
                                <path
                                    d="M10 18v-3q6-5 12 0v3M1 29v-5q4-5 8 0l5 2M31 29v-5q-4-5-8 0l-5 2M10 30l6-6 6 6M10 20l6 4 6-4" />
                            </svg>
                        </div>
                        <h3>Alternate Dispute Resolution</h3>
                        <p>Arbitration, mediation & negotiated settlements</p>
                    </article>
                    <article class="expertise-preview-card">
                        <div class="expertise-preview-icon">
                            <svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="10" width="26" height="17" rx="2" />
                                <path d="M11 10V5h10v5M3 17q13 6 26 0M14 17h4v5h-4z" />
                            </svg>
                        </div>
                        <h3>Corporate & Commercial Practice</h3>
                        <p>Advisory, compliance & transactional support</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Our Team Section -->
        <section class="team-preview" aria-labelledby="team-preview-title">
            <span class="legal-motif legal-motif--coat" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M40 4v8a4 4 0 1 1-4 4" />
                    <path d="M40 12L22 24M40 12l18 12" />
                    <path d="M22 24l-7 12 10 6v26h30V42l10-6-7-12-14 8h-8z" />
                    <path d="M32 24l8 12 8-12" />
                    <path d="M40 36v32M36 40l-3 20M44 40l3 20" />
                    <circle cx="40" cy="48" r="1.5" />
                </svg>
            </span>
            <span class="legal-motif legal-motif--stamp" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M35 10h10v16H35z" />
                    <path d="M31 26h18l5 18H26z" />
                    <path d="M22 44h36v14H22z" />
                    <path d="M30 58v8M50 58v8" />
                    <ellipse cx="40" cy="70" rx="9" ry="4" />
                </svg>
            </span>
            <span class="legal-motif legal-motif--recorder" aria-hidden="true">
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
            <div class="team-preview-inner">
                <header class="team-preview-header">
                    <h2 id="team-preview-title">Our Team</h2>
                    <p>Experienced partners leading with purpose</p>
                    <a href="our-team.php" class="team-preview-link">Meet Our Team <svg width="20" height="20"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg></a> <br> <br> <br>

                </header>
                <div class="team-preview-grid">
                    <article class="team-preview-card">
                        <div class="team-preview-photo" style="background:#d2cfc7;"></div>
                        <div class="team-preview-info">
                            <h3>PAUL CHARLES NOVA</h3>
                            <p>DIRECTOR – HR &amp; IR</p>
                            <div class="team-preview-social">
                                <a href="mailto:Advocatechristy@gmail.com" aria-label="Email Paul Charles Nova"><svg
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <path
                                            d="M2.2 5.1A2.4 2.4 0 0 1 4.5 3.5h15a2.4 2.4 0 0 1 2.3 1.6L12 11.4 2.2 5.1Zm-.2 2.2v11.2a2.5 2.5 0 0 0 2.5 2.5h15a2.5 2.5 0 0 0 2.5-2.5V7.3l-9.5 6.1a1 1 0 0 1-1.1 0L2 7.3Z" />
                                    </svg></a>
                                <a href="tel:9884728889" aria-label="Call Paul Charles Nova"><svg viewBox="0 0 24 24"
                                        aria-hidden="true">
                                        <path
                                            d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.58 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .58 3.6 1 1 0 0 1-.24 1l-2.24 2.2Z" />
                                    </svg></a>
                            </div>
                        </div>
                    </article>
                    <article class="team-preview-card center">
                        <img class="team-preview-photo" src="assets/images/doss.jpeg"
                            alt="Portrait of Advocate D. Davis Simon Christy Doss" loading="lazy" decoding="async">
                        <div class="team-preview-info">
                            <h3>ADVOCATE D. DAVIS SIMON CHRISTY DOSS</h3>
                            <p>MANAGING DIRECTOR</p>
                            <div class="team-preview-social">
                                <a href="mailto:Advocatechristy@gmail.com"
                                    aria-label="Email Advocate D. Davis Simon Christy Doss"><svg viewBox="0 0 24 24"
                                        aria-hidden="true">
                                        <path
                                            d="M2.2 5.1A2.4 2.4 0 0 1 4.5 3.5h15a2.4 2.4 0 0 1 2.3 1.6L12 11.4 2.2 5.1Zm-.2 2.2v11.2a2.5 2.5 0 0 0 2.5 2.5h15a2.5 2.5 0 0 0 2.5-2.5V7.3l-9.5 6.1a1 1 0 0 1-1.1 0L2 7.3Z" />
                                    </svg></a>
                                <a href="tel:9884728889" aria-label="Call Advocate D. Davis Simon Christy Doss"><svg
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <path
                                            d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.58 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .58 3.6 1 1 0 0 1-.24 1l-2.24 2.2Z" />
                                    </svg></a>
                            </div>
                        </div>
                    </article>
                    <article class="team-preview-card">
                        <img class="team-preview-photo" src="assets/images/divya.jpeg" alt="Portrait of Dhivya P."
                            loading="lazy" decoding="async">
                        <div class="team-preview-info">
                            <h3>DHIVYA P.</h3>
                            <p>DIRECTOR</p>
                            <div class="team-preview-social">
                                <a href="mailto:dhivya.joyful@gmail.com" aria-label="Email Dhivya P."><svg
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <path
                                            d="M2.2 5.1A2.4 2.4 0 0 1 4.5 3.5h15a2.4 2.4 0 0 1 2.3 1.6L12 11.4 2.2 5.1Zm-.2 2.2v11.2a2.5 2.5 0 0 0 2.5 2.5h15a2.5 2.5 0 0 0 2.5-2.5V7.3l-9.5 6.1a1 1 0 0 1-1.1 0L2 7.3Z" />
                                    </svg></a>
                                <a href="tel:9791052489" aria-label="Call Dhivya P."><svg viewBox="0 0 24 24"
                                        aria-hidden="true">
                                        <path
                                            d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.58 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .58 3.6 1 1 0 0 1-.24 1l-2.24 2.2Z" />
                                    </svg></a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="contact-preview" aria-labelledby="contact-preview-title">
            <span class="legal-motif legal-motif--folder" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M12 22h20l5 6h31v38H12z" />
                    <path d="M12 30h56" />
                    <path d="M22 22V14h18l6 8" />
                    <path d="M26 43h28M26 51h20M26 59h24" />
                </svg>
            </span>
            <span class="legal-motif legal-motif--stamp" aria-hidden="true">
                <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                    <path d="M35 10h10v16H35z" />
                    <path d="M31 26h18l5 18H26z" />
                    <path d="M22 44h36v14H22z" />
                    <path d="M30 58v8M50 58v8" />
                    <ellipse cx="40" cy="70" rx="9" ry="4" />
                </svg>
            </span>
            <span class="legal-motif legal-motif--recorder" aria-hidden="true">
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
            <div class="contact-preview-inner">
                <header class="contact-preview-header">
                    <p class="contact-preview-eyebrow">GET IN TOUCH</p>
                    <h2 id="contact-preview-title">Contact Us</h2>
                    <p>Reach out to discuss your legal needs. We're here to help.</p>
                </header>
                <div class="contact-preview-grid">
                    <div class="contact-preview-cards">
                        <a class="contact-preview-card" href="tel:<?= esc(preg_replace('/[^0-9+]/', '', $phone)) ?>">
                            <div class="contact-preview-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                            </div>
                            <div class="contact-preview-card-body">
                                <h3>Call Us</h3>
                                <p><?= esc($phone) ?></p>
                            </div>
                        </a>
                        <a class="contact-preview-card" href="mailto:<?= esc($email) ?>">
                            <div class="contact-preview-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="4" width="20" height="16" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                            </div>
                            <div class="contact-preview-card-body">
                                <h3>Email Us</h3>
                                <p><?= esc($email) ?></p>
                            </div>
                        </a>
                        <a class="contact-preview-card"
                            href="https://maps.google.com/?q=<?= urlencode($address1 . ' ' . $address2) ?>"
                            target="_blank" rel="noopener noreferrer">
                            <div class="contact-preview-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </div>
                            <div class="contact-preview-card-body">
                                <h3>Visit Us</h3>
                                <p><?= esc($address1) ?><br><?= esc($address2) ?></p>
                            </div>
                        </a>
                    </div>
                    <div class="contact-preview-cta">
                        <p>Have a legal matter you'd like to discuss? Book a consultation with our team.</p>
                        <a href="contact.php" class="contact-preview-button">Book a Consultation <svg width="20"
                                height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14M12 5l7 7-7 7" />
                            </svg></a>
                    </div>
                    <div class="contact-preview-map">
                        <a href="https://www.google.com/maps/search/?api=1&query=13.050538987271981,80.09031297507785"
                            target="_blank" rel="noopener noreferrer" class="contact-preview-map__link"
                            aria-label="Open JD Associates LLP office location on Google Maps">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3886.766351435664!2d80.09031297507785!3d13.050538987271981!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTPCsDAzJzAxLjkiTiA4MMKwMDUnMzQuNCJF!5e0!3m2!1sen!2sin!4v1796362467083!5m2!1sen!2sin"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin"></iframe>
                            <span class="contact-preview-map__overlay">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" aria-hidden="true">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                View on Google Maps
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <dialog id="contact-dialog" aria-labelledby="contact-title">
        <button class="close-dialog" aria-label="Close contact details">&times;</button>
        <h2 id="contact-title">Talk to a lawyer</h2>
        <p><?= esc($firm) ?></p>
        <?php if ($phone): ?>
            <p><a href="tel:<?= esc(preg_replace('/[^+0-9]/', '', $phone)) ?>"><?= esc($phone) ?></a></p><?php endif; ?>
        <?php if ($email): ?>
            <p><a href="mailto:<?= esc($email) ?>"><?= esc($email) ?></a></p><?php endif; ?>
        <?php if (!$phone && !$email): ?>
            <p>Contact details have not been configured. Please add the firm's phone number or email in index.php before
                publishing.</p><?php endif; ?>
    </dialog>
    <script>
        const dialog = document.querySelector('#contact-dialog');
        document.querySelectorAll('[data-contact]').forEach(button => button.addEventListener('click', () => dialog.showModal()));
        document.querySelector('.close-dialog').addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', event => { if (event.target === dialog) { const r = dialog.getBoundingClientRect(); if (event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom) dialog.close(); } });
        const toggle = document.querySelector('.search-toggle'), panel = document.querySelector('#search-panel');
        if (toggle && panel) {
            toggle.addEventListener('click', () => { panel.hidden = !panel.hidden; toggle.setAttribute('aria-expanded', String(!panel.hidden)); if (!panel.hidden) document.querySelector('#site-search').focus(); });
            panel.addEventListener('submit', event => { event.preventDefault(); const term = document.querySelector('#site-search').value.trim().toLowerCase(); const found = document.querySelector('main').innerText.toLowerCase().includes(term); document.querySelector('#search-status').textContent = found ? 'Text found in the hero section.' : 'No matching text on this page.'; if (found) document.querySelector('#hero-title').scrollIntoView({ behavior: 'smooth', block: 'center' }); });
        }
    </script>
    <?php require __DIR__ . '/includes/footer-quote.php'; ?>
</body>

</html>