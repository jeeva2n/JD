<?php
$pageTitle = $pageTitle ?? SITE_NAME;
$metaDesc = $metaDesc ?? 'JD Law Associates provides clear, practical legal counsel for individuals and businesses.';
$current = basename($_SERVER['PHP_SELF']);

function navActive(string $page, string $current): string
{
    return $page === $current ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
    <link rel="canonical" href="<?= SITE_URL . '/' . $current ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Source+Sans+3:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preload" as="image" href="assets/Golden%20Lady%20Justice%20with%20Scales%20and%20Sword.png"
        fetchpriority="high">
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

    <div class="cursor-dot"></div>
    <div class="cursor-ring"></div>

    <header class="site-header">
        <div class="container nav-wrap">
            <a href="index.php" class="brand">JD Law <span>Associates</span></a>
            <nav class="main-nav" aria-label="Main navigation">
                <a href="index.php" class="<?= navActive('index.php', $current) ?>">Home</a>
                <a href="practice-areas.php" class="<?= navActive('practice-areas.php', $current) ?>">Practice Areas</a>
                <a href="about.php" class="<?= navActive('about.php', $current) ?>">About</a>
                <a href="contact.php" class="btn btn-small">Free Consultation</a>
            </nav>
        </div>
    </header>

    <main></main>