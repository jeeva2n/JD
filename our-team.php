<?php
// JD ASSOCIATES LLP - Our Team page
// Replace these image paths with the actual portrait files in your project.
$leaders = [
    ["name" => "MAHESH AGARWAL", "role" => "PARTNER", "image" => "assets/images/mahesh-agarwal.jpg", "linkedin" => true, "email" => true, "position" => "left"],
    ["name" => "E.C. AGRAWALA", "role" => "FOUNDING PARTNER", "image" => "assets/images/ec-agrawala.jpg", "linkedin" => false, "email" => true, "position" => "center"],
    ["name" => "LEADER NAME", "role" => "PARTNER", "image" => "assets/images/leader-3.jpg", "linkedin" => true, "email" => true, "position" => "right"],
];

$pageTitle = 'Our Team | JD ASSOCIATES LLP';
$metaDesc = 'Meet the experienced legal team at JD ASSOCIATES LLP - Partners and founding members.';

function icon($name)
{
    $paths = [
        'scales' => '<path d="M16 4v24M9 28h14M6 11h20M16 4l-2 3h4zM7 11l-5 10h10zM25 11l-5 10h10zM2 21q5 6 10 0M20 21q5 6 10 0"/>',
        'document' => '<path d="M8 3h12l6 6v20H8zM20 3v7h6M12 14h10M12 18h10M12 22h6M4 7v22h4"/><path d="m24 20 5 2v4q-1 4-5 5-4-1-5-5v-4zM22 25l2 2 3-3"/>',
        'briefcase' => '<rect x="3" y="10" width="26" height="17" rx="2"/><path d="M11 10V5h10v5M3 17q13 6 26 0M14 17h4v5h-4z"/>',
        'leaf' => '<path d="M16 28V13M16 19C3 19 5 5 5 5s14 1 11 14zM16 14C15 3 28 3 28 3s1 12-12 11zM7 27h18M10 24h12M10 9l6 10M23 8l-7 6"/>',
        'shield' => '<path d="m16 3 10 5v9q0 8-10 13C6 25 6 21 6 17V8zM11 16l4 4 7-9M2 14v9l5 6M30 14v9l-5 6"/>',
        'people' => '<circle cx="16" cy="7" r="4"/><circle cx="5" cy="16" r="3"/><circle cx="27" cy="16" r="3"/><path d="M10 18v-3q6-5 12 0v3M1 29v-5q4-5 8 0l5 2M31 29v-5q-4-5 8 0l-5 2M10 30l6-6 6 6M10 20l6 4 6-4"/>',
        'gavel' => '<path d="m10 4 5-2 14 14-2 5zM7 7l4-4 18 18-4 4zM15 17 4 28l-3-3 11-11M17 27h12v4H15v-2z"/>',
    ];
    return '<svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
    <link rel="stylesheet" href="assets/css/pages/our-team.css">
    <link rel="stylesheet" href="assets/css/components/legal-motifs.css">
    <link rel="preload" as="image" href="assets/images/our-team.jpg" fetchpriority="high">
</head>

<body>
    <?php require __DIR__ . '/includes/nav.php'; ?>
    <section class="hero practice-hero" aria-labelledby="team-title"
        style="background-image: url('assets/images/our-team.jpg');">
        <div class="hero-inner">
            <div class="hero-copy">
                <!-- <p class="eyebrow">OUR TEAM</p> -->
                <h1 id="team-title">Our Team</h1>
                <p class="hero-subtitle">Leading with Purpose</p>
                <p class="hero-description">Meet the experienced partners and legal professionals driving our firm's
                    success.</p>
            </div>
        </div>
    </section>
    <section class="practice-section" aria-labelledby="team-title">
        <span class="legal-motif legal-motif--gown legal-motif--corner-left" aria-hidden="true">
            <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                <path d="M31 12l9 6 9-6 8 8-5 8-3-1v30l9 11H21l9-11V27l-3 1-5-8z" />
                <path d="M35 17l5 8 5-8" />
                <path d="M36 20h3v11h-3zM42 20h3v11h-3z" />
                <path d="M27 42l-7 15M40 46v22M53 42l7 15" />
                <path d="M32 34l-4 8M48 34l4 8" />
            </svg>
        </span>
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
        <header class="practice-heading">
            <h1>Our Team</h1>
            <p>Leading with Purpose</p>
        </header>
        <div class="leaders-grid">
            <?php foreach ($leaders as $leader): ?>
                <article class="leader-wrap <?= htmlspecialchars($leader['position'], ENT_QUOTES, 'UTF-8') ?>">
                    <div class="leader-card">
                        <img class="leader-photo" src="<?= htmlspecialchars($leader['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="Portrait of <?= htmlspecialchars($leader['name'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="leader-info">
                            <h2><?= htmlspecialchars($leader['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p><?= htmlspecialchars($leader['role'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </div>
                    <nav class="social" aria-label="Contact <?= htmlspecialchars($leader['name'], ENT_QUOTES, 'UTF-8') ?>">
                        <?php if ($leader['linkedin']): ?><a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24"
                                    aria-hidden="true">
                                    <path
                                        d="M20.45 2H3.55C2.69 2 2 2.68 2 3.52v16.96c0 .84.69 1.52 1.55 1.52h16.9c.86 0 1.55-.68 1.55-1.52V3.52c0-.84-.69-1.52-1.55-1.52ZM8 18H5V9h3v9ZM6.5 7.7A1.75 1.75 0 1 1 6.5 4.2a1.75 1.75 0 0 1 0 3.5ZM19 18h-3v-4.4c0-1.05-.02-2.4-1.46-2.4-1.46 0-1.69 1.14-1.69 2.32V18h-3V9h2.88v1.23h.04c.4-.75 1.38-1.54 2.84-1.54 3.04 0 3.6 2 3.6 4.6V18Z" />
                                </svg></a><?php endif; ?>
                        <?php if ($leader['email']): ?><a href="mailto:info@jdassociates.com" aria-label="Email"><svg
                                    viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M2.2 5.1A2.4 2.4 0 0 1 4.5 3.5h15a2.4 2.4 0 0 1 2.3 1.6L12 11.4 2.2 5.1Zm-.2 2.2v11.2a2.5 2.5 0 0 0 2.5 2.5h15a2.5 2.5 0 0 0 2.5-2.5V7.3l-9.5 6.1a1 1 0 0 1-1.1 0L2 7.3Z" />
                                </svg></a><?php endif; ?>
                    </nav>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</body>

</html>