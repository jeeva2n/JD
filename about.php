<?php
$pageTitle = 'About Us | JD ASSOCIATES LLP';
$metaDesc = 'Learn about JD ASSOCIATES LLP, an experienced Chennai law firm providing practical legal counsel across litigation, arbitration and corporate practice.';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="assets/css/pages/practice-areas.css">
    <link rel="preload" as="image" href="assets/images/law-office-legacy.png" fetchpriority="high">
</head>

<body
    style="background: #f4eee5 url('assets/images/people-bg.png') no-repeat center center fixed; background-size: cover;">
    <?php require __DIR__ . '/includes/nav.php'; ?>

    <section class="hero practice-hero" aria-labelledby="about-title"
        style="background-image: url('assets/images/law-office-legacy.png');">
        <div class="hero-inner">
            <div class="hero-copy">
                <!-- <p class="eyebrow">ABOUT US</p> -->
                <h1 id="about-title">About JD Associates</h1>
                <p class="hero-subtitle">Integrity, Commitment & Trust</p>
                <p class="hero-description">A Chennai-based law firm delivering clear, practical legal counsel for
                    individuals and businesses.</p>
            </div>
        </div>
    </section>

    <section class="practice-section" aria-labelledby="about-heading">
        <header class="practice-heading">
            <h1 id="about-heading">Who We Are</h1>
            <p>Experienced advocates committed to dependable representation.</p>
        </header>
        <div class="about-copy">
            <p>JD ASSOCIATES LLP is a full-service law firm based in Chennai, Tamil Nadu. We combine deep legal
                expertise with a practical, client-focused approach to help individuals and businesses navigate
                complex legal challenges with confidence.</p>
            <p>Our team advises across litigation, arbitration and mediation, corporate and insolvency matters, and
                regulatory compliance &mdash; always guided by integrity, clear communication, and a commitment to
                achieving results you can rely on.</p>
        </div>
    </section>
</body>

</html>