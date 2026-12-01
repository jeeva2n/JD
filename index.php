<?php
// Replace these values with your firm's verified contact details.
$firm = 'JD ASSOCIATES LLP';
$phone = ''; // Example format: +919876543210
$email = ''; // Your consultation email address
function esc($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
$logo = file_exists(__DIR__ . '/assets/logo.svg') ? 'assets/logo.svg' : (file_exists(__DIR__ . '/assets/logo.png') ? 'assets/logo.png' : '');
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($firm) ?> | Advocates & Legal Consultants</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preload" as="image" href="assets/Golden%20Lady%20Justice%20with%20Scales%20and%20Sword.png"
        fetchpriority="high">
    <link rel="preload" as="font" href="assets/fonts/marcellus-latin.woff2" type="font/woff2" crossorigin>
    <link rel="preload" as="font" href="assets/fonts/dm-sans-latin.woff2" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/css/intro.css">
    <script src="assets/js/intro.js" defer></script>
</head>

<body>
    <div class="page-intro" id="page-intro" aria-hidden="true">
        <div class="page-intro__loader">
            <span class="page-intro__ring" aria-hidden="true"></span>
            <img class="page-intro__image" src="assets/Golden%20Lady%20Justice%20with%20Scales%20and%20Sword.png"
                alt="">
        </div>
    </div>
    <header class="site-header">
        <a class="brand" href="./" aria-label="<?= esc($firm) ?> home">
            <?php if ($logo): ?><img src="<?= esc($logo) ?>" alt="<?= esc($firm) ?>">
            <?php else: ?><span class="brand-emblem" aria-hidden="true">⚖</span><span>JD ASSOCIATES<br><span
                        class="brand-sub">LLP</span></span><?php endif; ?>
        </a>
        <div class="header-actions">
            <?php if ($phone): ?><a class="phone" href="tel:<?= esc(preg_replace('/[^+0-9]/', '', $phone)) ?>"><svg
                        viewBox="0 0 24 24" aria-hidden="true">
                        <path
                            d="M6.5 3h3l1.5 5-2 1.5a15 15 0 0 0 5.5 5.5l1.5-2 5 1.5v3c0 2-1.5 3.5-3.5 3C9 19 5 15 3.5 6.5 3 4.5 4.5 3 6.5 3Z" />
                    </svg><?= esc($phone) ?></a><?php endif; ?>
            <button class="search-toggle" aria-label="Search this page" aria-expanded="false"
                aria-controls="search-panel"><svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="10.5" cy="10.5" r="6.5" />
                    <path d="m16 16 5 5" />
                </svg></button>
            <button class="split-button header-contact" data-contact><span class="plus">+</span><span
                    class="button-label">CONTACT US</span></button>
        </div>
        <form id="search-panel" class="search-panel" hidden role="search"><label for="site-search">Find text on this
                page</label>
            <div><input id="site-search" type="search" required placeholder="Enter a keyword"><button
                    type="submit">Find</button></div>
            <p id="search-status" role="status"></p>
        </form>
    </header>
    <main>
        <section class="hero" aria-labelledby="hero-title">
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
                    <img class="hero-statue" src="assets/Golden%20Lady%20Justice%20with%20Scales%20and%20Sword.png"
                        alt="Golden Lady Justice statue holding scales and a sword" width="1024" height="1536"
                        fetchpriority="high" decoding="async">
                </figure>
            </div>
        </section>

        <!-- Practice Areas Section -->
        <section class="practice-preview" aria-labelledby="practice-preview-title">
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

        <!-- Our Team Section -->
        <section class="team-preview" aria-labelledby="team-preview-title">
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
                            <h3>MAHESH AGARWAL</h3>
                            <p>PARTNER</p>
                        </div>
                    </article>
                    <article class="team-preview-card center">
                        <div class="team-preview-photo" style="background:#d2cfc7;"></div>
                        <div class="team-preview-info">
                            <h3>E.C. AGRAWALA</h3>
                            <p>FOUNDING PARTNER</p>
                        </div>
                    </article>
                    <article class="team-preview-card">
                        <div class="team-preview-photo" style="background:#d2cfc7;"></div>
                        <div class="team-preview-info">
                            <h3>PARTNER NAME</h3>
                            <p>PARTNER</p>
                        </div>
                    </article>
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
        toggle.addEventListener('click', () => { panel.hidden = !panel.hidden; toggle.setAttribute('aria-expanded', String(!panel.hidden)); if (!panel.hidden) document.querySelector('#site-search').focus(); });
        panel.addEventListener('submit', event => { event.preventDefault(); const term = document.querySelector('#site-search').value.trim().toLowerCase(); const found = document.querySelector('main').innerText.toLowerCase().includes(term); document.querySelector('#search-status').textContent = found ? 'Text found in the hero section.' : 'No matching text on this page.'; if (found) document.querySelector('#hero-title').scrollIntoView({ behavior: 'smooth', block: 'center' }); });
    </script>
</body>

</html>