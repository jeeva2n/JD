<?php
require __DIR__ . '/includes/config.php';
$pageTitle = 'JD Associates LLP | About Our Law Firm in Chennai';
$metaDesc = 'Learn about JD ASSOCIATES LLP, a Chennai-based law firm guided by integrity, commitment and trust, offering thoughtful and practical legal guidance.';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <base href="<?php echo rtrim(BASE_PATH, '/') . '/'; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="assets/css/pages/about.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="preload" as="image" href="assets/images/law-office-legacy.png" fetchpriority="high">
</head>

<body
    style="background: #f4eee5 url('assets/images/people-bg.png') no-repeat center center fixed; background-size: cover;">
    <?php require __DIR__ . '/includes/nav.php'; ?>

    <section class="hero practice-hero" aria-labelledby="about-title"
        style="background-image: url('assets/images/law-office-legacy.png');">
        <div class="hero-inner">
            <div class="hero-copy">
                <h1 id="about-title">About JD Associates</h1>
                <p class="hero-subtitle">Integrity, Commitment & Trust</p>
                <p class="hero-description">A Chennai-based law firm committed to providing thoughtful legal guidance,
                    professional support and practical solutions for individuals and businesses.</p>
            </div>
        </div>
    </section>

    <!-- Who We Are -->
    <section class="practice-section" aria-labelledby="about-heading">
        <header class="practice-heading">
            <h2 id="about-heading">Experienced Advocates. A Commitment to Justice.</h2>
        </header>
        <div class="about-intro">
            <div class="about-copy">
                <p><b>JD ASSOCIATES LLP</b> is a law firm based in Chennai, Tamil Nadu, built on the principles of
                    integrity,
                    professional responsibility and commitment to justice.</p>
                <p>We believe that effective legal practice begins with understanding. Every client, organisation and
                    legal matter comes with its own circumstances and challenges. We take a thoughtful and practical
                    approach to understanding these requirements and providing appropriate legal guidance.</p>
                <p>Our focus is to make legal processes easier to understand, help clients make informed decisions and
                    provide responsible professional support throughout their legal journey.</p>
                <p>We value trust, transparency and clear communication in every professional relationship.</p>
                <p><a class="text-link" href="our-team.php">Meet Our Team</a></p>
            </div>
            <div class="about-photo-frame">
                <img src="assets/images/aboutus.png" alt="JD Associates LLP team and office">
            </div>
        </div>
    </section>

    <!-- Our Philosophy -->
    <section class="practice-section" aria-labelledby="philosophy-title">
        <header class="practice-heading">
            <h2 id="philosophy-title">Law with Purpose. Practice with Integrity.</h2>
        </header>
        <div class="values-grid">
            <article class="value-card">
                <span class="value-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6z" />
                        <path d="M9 12l2 2 4-4" />
                    </svg>
                </span>
                <h3>Integrity</h3>
                <p>We uphold honesty, ethical conduct and professional responsibility in our work and relationships.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </span>
                <h3>Commitment</h3>
                <p>We approach every professional responsibility with diligence, preparation and dedication.</p>
            </article>
            <article class="value-card">
                <span class="value-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 21s-7-4.5-9-9a5 5 0 0 1 9-3 5 5 0 0 1 9 3c-2 4.5-9 9-9 9z" />
                    </svg>
                </span>
                <h3>Trust</h3>
                <p>We value transparent communication, confidentiality and lasting professional relationships built on
                    mutual respect.</p>
            </article>
        </div>
    </section>

    <!-- Our Approach -->
    <section class="practice-section" aria-labelledby="approach-title">
        <header class="practice-heading">
            <h2 id="approach-title">A Thoughtful and Responsible Approach to Legal Practice.</h2>
        </header>
        <ol class="approach-list">
            <li class="approach-step">
                <span class="approach-step__num">1</span>
                <div>
                    <h3>Understanding Every Matter</h3>
                    <p>Listening carefully and understanding the circumstances, concerns and expectations involved in
                        each engagement.</p>
                </div>
            </li>
            <li class="approach-step">
                <span class="approach-step__num">2</span>
                <div>
                    <h3>Clarity in Communication</h3>
                    <p>Explaining legal issues and procedures in a clear and understandable manner.</p>
                </div>
            </li>
            <li class="approach-step">
                <span class="approach-step__num">3</span>
                <div>
                    <h3>Careful Preparation</h3>
                    <p>Valuing detailed preparation, proper documentation and consideration of relevant legal
                        requirements.</p>
                </div>
            </li>
            <li class="approach-step">
                <span class="approach-step__num">4</span>
                <div>
                    <h3>Professional Responsibility</h3>
                    <p>Maintaining ethical conduct, confidentiality and professional standards.</p>
                </div>
            </li>
            <li class="approach-step">
                <span class="approach-step__num">5</span>
                <div>
                    <h3>Client-Focused Support</h3>
                    <p>Providing appropriate guidance and maintaining professional communication.</p>
                </div>
            </li>
        </ol>
    </section>

    <!-- Our Vision -->
    <section class="practice-section" aria-labelledby="vision-title">
        <header class="practice-heading">
            <h2 id="vision-title">Contributing to a More Just and Responsible Society.</h2>
        </header>
        <div class="info-panel">
            <p>To contribute to a progressive legal environment where justice, fairness, constitutional values and
                professional integrity remain at the centre of legal practice.</p>
            <p>We aspire to build lasting professional trust through responsible legal guidance, continuous learning
                and meaningful contributions to society.</p>
        </div>
    </section>

    <!-- Our Mission -->
    <section class="practice-section" aria-labelledby="mission-title">
        <header class="practice-heading">
            <h2 id="mission-title">Making Legal Guidance Clearer and More Accessible.</h2>
        </header>
        <div class="info-panel">
            <p>To provide thoughtful legal guidance and responsible professional support while maintaining the highest
                regard for integrity, diligence, confidentiality and the rule of law.</p>
            <p>We are committed to understanding the needs of those we serve, strengthening professional standards and
                continuously improving our approach to legal practice.</p>
        </div>
    </section>

    <!-- Our Commitment -->
    <section class="practice-section" aria-labelledby="commitment-title">
        <header class="practice-heading">
            <h2 id="commitment-title">Every Matter Deserves Attention. Every Responsibility Deserves Integrity.</h2>
        </header>
        <div class="commitment-panel">
            <p>At JD ASSOCIATES LLP, we recognise the importance of trust in the legal profession.</p>
            <p>We are committed to approaching our responsibilities with sincerity, maintaining professional standards
                and respecting the confidence placed in us.</p>
            <p class="commitment-panel__tagline">Justice. Integrity. Professionalism.</p>
            <p class="commitment-panel__sub">Guided by principles. Driven by commitment. Built on trust.</p>
            <a class="button-link" href="contact.php">Book & Contact</a>
        </div>
    </section>
    <?php require __DIR__ . '/includes/footer-quote.php'; ?>
</body>

</html>