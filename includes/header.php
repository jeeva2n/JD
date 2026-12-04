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
    <base href="<?php echo rtrim(BASE_PATH, '/') . '/'; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-Frame-Options" content="SAMEORIGIN">
    <meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
    <link rel="canonical" href="<?= SITE_URL . '/' . $current ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Source+Sans+3:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/core/style.css">
    <link rel="preload" as="image" href="assets/images/golden-lady-justice.png" fetchpriority="high">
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

    <div class="cursor-dot"></div>
    <div class="cursor-ring"></div>

    <?php require __DIR__ . '/nav.php'; ?>

    <main></main>