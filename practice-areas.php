<?php
require __DIR__ . '/includes/config.php';
// Practice-area feature image (Justice and Investigation Still Life).
$portrait = 'assets/images/Justice and Investigation Still Life.png';
$areas = [
    ['Arbitration - Arbitration Law, ICA, Domestic Arbitrations', 'arbitration', 'people'],
    ['Commercial Litigation - Civil Law', 'commercial-litigation', 'scales'],
    ['Competition Law', 'competition-law', 'people'],
    ['Constitutional Law', 'constitutional-law', 'document'],
    ["Corporate and Insolvency Laws - IBC, Mergers
& Demergers Management Disputes, Winding Up",
        'corporate-insolvency',
        'briefcase'
    ],
    ['Criminal Law - White Collar, PMLA', 'criminal-law', 'scales'],
    ['Environmental Laws', 'environmental-law', 'leaf'],
    ['Mediation', 'mediation', 'people'],
    ["Regulatory Litigation - Teleco, Electricity,
Airports, Mining",
        'regulatory-litigation',
        'document'
    ],
    ['Securities Law', 'securities-law', 'shield'],
    ['Tax - Direct Tax, Indirect Tax', 'tax', 'document'],
];
// Add existing detail-page URLs by slug. Until configured, rows remain plain text,
// rather than introducing broken or invented links.
$practiceUrls = [
    'arbitration' => 'practice-areas/arbitration.php',
    'commercial-litigation' => 'practice-areas/commercial-litigation.php',
    'competition-law' => 'practice-areas/competition-law.php',
    'constitutional-law' => 'practice-areas/constitutional-law.php',
    'corporate-insolvency' => 'practice-areas/corporate-insolvency.php',
    'criminal-law' => 'practice-areas/criminal-law.php',
    'environmental-law' => 'practice-areas/environmental-law.php',
    'mediation' => 'practice-areas/mediation.php',
    'regulatory-litigation' => 'practice-areas/regulatory-litigation.php',
    'securities-law' => 'practice-areas/securities-law.php',
    'tax' => 'practice-areas/tax.php',
];
function h($s)
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
function icon($name)
{
    $paths = [
        'scales' => '<path d="M16 4v24M9 28h14M6 11h20M16 4l-2 3h4zM7 11l-5 10h10zM25 11l-5 10h10zM2 21q5 6 10 0M20 21q5 6 10 0"/>',
        'document' => '<path d="M8 3h12l6 6v20H8zM20 3v7h6M12 14h10M12 18h10M12 22h6M4 7v22h4"/><path d="m24 20 5 2v4q-1 4-5 5-4-1-5-5v-4zM22 25l2 2 3-3"/>',
        'briefcase' => '<rect x="3" y="10" width="26" height="17" rx="2"/><path d="M11 10V5h10v5M3 17q13 6 26 0M14 17h4v5h-4z"/>',
        'leaf' => '<path d="M16 28V13M16 19C3 19 5 5 5 5s14 1 11 14zM16 14C15 3 28 3 28 3s1 12-12 11zM7 27h18M10 24h12M10 9l6 10M23 8l-7 6"/>',
        'shield' => '<path d="m16 3 10 5v9q0 8-10 13C6 25 6 21 6 17V8zM11 16l4 4 7-9M2 14v9l5 6M30 14v9l-5 6"/>',
        'people' => '<circle cx="16" cy="7" r="4"/><circle cx="5" cy="16" r="3"/><circle cx="27" cy="16" r="3"/><path d="M10 18v-3q6-5 12 0v3M1 29v-5q4-5 8 0l5 2M31 29v-5q-4-5-8 0l-5 2M10 30l6-6 6 6M10 20l6 4 6-4"/>',
        'gavel' => '<path d="m10 4 5-2 14 14-2 5zM7 7l4-4 18 18-4 4zM15 17 4 28l-3-3 11-11M17 27h12v4H15v-2z"/>',
    ];
    return '<svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <base href="<?php echo rtrim(BASE_PATH, '/') . '/'; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Our Practice Areas | JD ASSOCIATES LLP</title>
    <link rel="stylesheet" href="assets/css/pages/practice-areas.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="preload" as="image" href="assets/images/practiceareas.jpg" fetchpriority="high">
</head>

<body>
    <?php require __DIR__ . '/includes/nav.php'; ?>
    <section class="hero practice-hero" aria-labelledby="practice-title">
        <div class="hero-inner">
            <div class="hero-copy">
                <!-- <p class="eyebrow">OUR PRACTICE AREAS</p> -->
                <h1 id="practice-title">Our Practice Areas</h1>
                <p class="hero-subtitle">Expert Legal Solutions</p>
                <p class="hero-description">Our experienced team offers expert legal solutions across diverse fields of
                    law.</p>
            </div>
        </div>
    </section>
    <section class="practice-section" aria-labelledby="practice-title">
        <header class="practice-heading">
            <h1>Our Practice Areas</h1>
            <p>Our experienced team offers expert legal solutions across fields.</p>
        </header>
        <div class="practice-grid">
            <div class="portrait-column">
                <div class="portrait-frame">
                    <?php if (is_file(__DIR__ . '/' . $portrait)): ?><img class="portrait"
                            src="<?= h(str_replace(' ', '%20', $portrait)) ?>"
                            alt="Justice and Investigation Still Life — JD ASSOCIATES LLP" width="410"
                            height="612"><?php else: ?>
                        <div class="portrait-placeholder"><span>Add your authorized
                                portrait<br><small>assets/images/portrait.jpg</small></span></div><?php endif; ?>
                    <span class="floating-badge badge-top"><?= icon('scales') ?></span>
                    <span class="floating-badge badge-left"><?= icon('document') ?></span>
                    <span class="floating-badge badge-bottom"><?= icon('gavel') ?></span>
                </div>
            </div>
            <ul class="practice-list">
                <?php foreach ($areas as [$label, $slug, $symbol]):
                    $url = $practiceUrls[$slug] ?? null; ?>
                    <li><?php if ($url): ?><a class="practice-row" href="<?= h($url) ?>"><?php else: ?>
                                <div class="practice-row"><?php endif; ?>
                                <span class="practice-icon"><?= icon($symbol) ?></span>
                                <span class="practice-label"><?= nl2br(h($label)) ?></span>
                                <svg class="row-arrow" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                                    <path d="M5 27 27 5M6 5h21v21" />
                                </svg>
                                <?php if ($url): ?>
                            </a><?php else: ?>
                </div><?php endif; ?></li>
        <?php endforeach; ?>
        </ul>
        </div>
    </section>
    <?php require __DIR__ . '/includes/footer-quote.php'; ?>
</body>

</html>