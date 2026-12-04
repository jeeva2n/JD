<?php
require __DIR__ . '/includes/config.php';

$pageTitle = 'JD Associates LLP | Our Expertise';
$metaDesc = 'Discover the expertise of JD ASSOCIATES LLP across litigation, alternate dispute resolution and corporate and commercial practice.';

if (!function_exists('h')) {
    function h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

/* Resolve the requested card image, falling back to an existing asset if absent. */
function expertiseImage(string $preferred, string $fallback): string
{
    return is_file(__DIR__ . '/' . $preferred) ? $preferred : $fallback;
}

$expertiseSections = [
    [
        'title' => 'Litigation Across Courts and Tribunals',
        'image' => expertiseImage('assets/images/litigation.jpg', 'assets/images/expertise-header.jpeg'),
        'alt' => 'Courtroom and litigation setting',
        'desc' => 'Representation before courts and tribunals across a range of civil, criminal and constitutional matters, approached with careful preparation and a clear understanding of procedure.',
        'includes' => [
            'Civil and commercial litigation',
            'Constitutional and writ matters',
            'Criminal proceedings',
            'Service and property disputes',
            'Representation before various courts and tribunals',
        ],
    ],
    [
        'title' => 'Alternate Dispute Resolution',
        'image' => expertiseImage('assets/images/arbitration.jpg', 'assets/images/practiceareas.jpg'),
        'alt' => 'Mediation and arbitration discussion',
        'desc' => 'A considered approach to resolving disputes through arbitration, mediation and negotiation, with an emphasis on efficiency, confidentiality and amicable outcomes where appropriate.',
        'includes' => [
            'Arbitration proceedings',
            'Mediation and conciliation',
            'Negotiated settlements',
            'Enforcement of arbitral awards',
            'Dispute resolution strategy',
        ],
    ],
    [
        'title' => 'Corporate and Commercial Practice',
        'image' => expertiseImage('assets/images/corporate.jpg', 'assets/images/law-office-legacy.png'),
        'alt' => 'Corporate and commercial legal practice',
        'desc' => 'Legal guidance for businesses and individuals on commercial transactions, regulatory requirements and risk, with a focus on practical and responsible advice.',
        'includes' => [
            'Contract drafting and review',
            'Commercial agreements',
            'Regulatory and compliance guidance',
            'Corporate advisory',
            'Risk assessment and documentation',
        ],
    ],
];

$workingPrinciples = [
    ['title' => 'Preparation', 'desc' => 'Detailed understanding of facts, documents and applicable law before advising or acting.'],
    ['title' => 'Clarity', 'desc' => 'Explaining legal options and procedures in a clear and understandable manner.'],
    ['title' => 'Responsibility', 'desc' => 'Maintaining professional, ethical and confidential standards in every engagement.'],
    ['title' => 'Client Focus', 'desc' => 'Understanding each client’s concerns and tailoring guidance to their needs.'],
];
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <base href="<?php echo rtrim(BASE_PATH, '/') . '/'; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="preload" as="image" href="assets/images/expertise-header.jpeg" fetchpriority="high">
    <style>
        body {
            margin: 0;
            background: #f4eee5 url('assets/images/people-bg.png') no-repeat center center fixed;
            background-size: cover;
            font-family: "DM Sans", Arial, sans-serif;
            color: #332720;
        }

        /* ── Hero (unchanged large banner) ── */
        .hero.practice-hero {
            --hero-ink: #f4eee3;
            --hero-gold: #d3b58a;
            position: relative;
            height: calc(100svh - 126px);
            min-height: 500px;
            overflow: hidden;
            isolation: isolate;
            background: #07090d url('assets/images/expertise-header.jpeg') no-repeat center center;
            background-size: cover;
        }

        .hero.practice-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background:
                linear-gradient(90deg,
                    rgba(7, 9, 13, .7) 0%,
                    rgba(7, 9, 13, .5) 36%,
                    rgba(7, 9, 13, .1) 68%,
                    rgba(7, 9, 13, .3) 100%),
                linear-gradient(180deg,
                    rgba(255, 255, 255, .025) 0%,
                    transparent 22%,
                    rgba(0, 0, 0, .2) 100%);
        }

        .hero.practice-hero .hero-inner {
            position: relative;
            z-index: 1;
            width: min(1320px, calc(100% - 120px));
            height: 100%;
            margin: 0 auto;
            display: grid;
            place-items: center;
            text-align: center;
        }

        .hero.practice-hero .hero-copy {
            max-width: 820px;
        }

        .hero.practice-hero h1 {
            margin: 0;
            color: var(--hero-ink);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(44px, 5.4vw, 68px);
            font-weight: 400;
            line-height: 1.15;
        }

        .hero.practice-hero .hero-subtitle {
            margin: 16px 0 0;
            color: #d3b58a;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(18px, 1.65vw, 24px);
            letter-spacing: .12em;
        }

        .hero.practice-hero .hero-description {
            max-width: 640px;
            margin: 22px auto 0;
            color: #c6c4c0;
            font-size: 18px;
            line-height: 1.7;
        }

        /* ── Content sections ── */
        .expertise-section {
            padding: 40px 24px 80px;
        }

        .expertise-block {
            width: min(1320px, 100%);
            margin: 0 auto 70px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 56px;
            align-items: center;
        }

        .expertise-block:nth-child(even) .expertise-block__media {
            order: 2;
        }

        .expertise-block__media img {
            display: block;
            width: 100%;
            height: 420px;
            object-fit: cover;
            box-shadow: 0 20px 46px rgba(37, 37, 37, 0.16);
        }

        .expertise-block__body h2 {
            margin: 0 0 18px;
            color: #332720;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(26px, 2.6vw, 36px);
            line-height: 1.25;
        }

        .expertise-block__body>p {
            margin: 0 0 22px;
            color: #4a443c;
            font-size: 16.5px;
            line-height: 1.8;
        }

        .expertise-block__list {
            list-style: none;
            margin: 0 0 26px;
            padding: 0;
            display: grid;
            gap: 10px;
        }

        .expertise-block__list li {
            position: relative;
            padding-left: 22px;
            color: #5a5248;
            font-size: 15px;
            line-height: 1.55;
        }

        .expertise-block__list li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0.6em;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #b08a4f;
            transform: translateY(-50%);
        }

        .button-link {
            display: inline-block;
            padding: 13px 32px;
            background: #b08a4f;
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.4px;
            text-decoration: none;
            transition: background 220ms ease, transform 220ms ease;
        }

        .button-link:hover {
            background: #8f6c38;
            transform: translateY(-2px);
        }

        /* ── Working principles ── */
        .principles {
            width: min(1320px, 100%);
            margin: 0 auto;
        }

        .principles h2 {
            margin: 0 0 12px;
            text-align: center;
            color: #332720;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(28px, 3vw, 40px);
        }

        .principles>p {
            margin: 0 auto 46px;
            max-width: 720px;
            text-align: center;
            color: #5a5248;
            font-size: 16px;
            line-height: 1.75;
        }

        .principles__grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 26px;
        }

        .principle-card {
            background: rgba(255, 255, 255, 0.74);
            border: 1px solid rgba(176, 138, 79, 0.28);
            border-top: 3px solid #b08a4f;
            padding: 30px 26px;
            text-align: center;
            box-shadow: 0 14px 34px rgba(37, 37, 37, 0.08);
            transition: transform 240ms ease, box-shadow 240ms ease;
        }

        .principle-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 44px rgba(37, 37, 37, 0.14);
        }

        .principle-card h3 {
            margin: 0 0 10px;
            color: #332720;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 21px;
        }

        .principle-card p {
            margin: 0;
            color: #6b6258;
            font-size: 14.5px;
            line-height: 1.7;
        }

        /* ── Closing CTA ── */
        .expertise-cta {
            width: min(1320px, 100%);
            margin: 20px auto 0;
            text-align: center;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(176, 138, 79, 0.32);
            padding: 52px 46px;
            box-shadow: 0 16px 40px rgba(37, 37, 37, 0.1);
        }

        .expertise-cta h2 {
            margin: 0 0 16px;
            color: #332720;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(26px, 2.8vw, 36px);
        }

        .expertise-cta p {
            margin: 0 auto 26px;
            max-width: 680px;
            color: #4a443c;
            font-size: 16.5px;
            line-height: 1.8;
        }

        @media (max-width: 980px) {
            .hero.practice-hero {
                height: auto;
                min-height: 400px;
                padding: 60px 20px;
            }

            .expertise-block {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .expertise-block:nth-child(even) .expertise-block__media {
                order: 0;
            }

            .expertise-block__media img {
                height: 300px;
            }

            .principles__grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 560px) {
            .hero.practice-hero h1 {
                font-size: clamp(32px, 8vw, 44px);
            }

            .principles__grid {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .button-link,
            .principle-card {
                transition: none;
            }
        }
    </style>
</head>

<body>
    <?php require __DIR__ . '/includes/nav.php'; ?>

    <section class="hero practice-hero" aria-labelledby="expertise-title">
        <div class="hero-inner">
            <div class="hero-copy">
                <h1 id="expertise-title">Our Expertise</h1>
                <p class="hero-subtitle">Depth of Practice. Clarity of Purpose.</p>
                <p class="hero-description">A considered legal practice spanning litigation, alternate dispute
                    resolution
                    and corporate advisory — built on preparation, integrity and responsibility.</p>
            </div>
        </div>
    </section>

    <div class="expertise-section">
        <?php foreach ($expertiseSections as $section): ?>
            <section class="expertise-block" aria-label="<?= h($section['title']) ?>">
                <div class="expertise-block__media">
                    <img src="<?= h($section['image']) ?>" alt="<?= h($section['alt']) ?>" loading="lazy" decoding="async">
                </div>
                <div class="expertise-block__body">
                    <h2><?= h($section['title']) ?></h2>
                    <p><?= h($section['desc']) ?></p>
                    <ul class="expertise-block__list">
                        <?php foreach ($section['includes'] as $item): ?>
                            <li><?= h($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="button-link" href="contact.php">Discuss Your Matter</a>
                </div>
            </section>
        <?php endforeach; ?>

        <section class="principles" aria-labelledby="principles-title">
            <h2 id="principles-title">Our Working Principles</h2>
            <p>How we approach every matter — with preparation, clarity and a commitment to professional standards.</p>
            <div class="principles__grid">
                <?php foreach ($workingPrinciples as $principle): ?>
                    <article class="principle-card">
                        <h3><?= h($principle['title']) ?></h3>
                        <p><?= h($principle['desc']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="expertise-cta" aria-labelledby="expertise-cta-title">
            <h2 id="expertise-cta-title">Looking for Legal Guidance?</h2>
            <p>If you are seeking thoughtful and responsible legal support, we welcome the opportunity to understand
                your
                requirements and assist you.</p>
            <a class="button-link" href="contact.php">Book & Contact</a>
        </section>
    </div>
    <?php require __DIR__ . '/includes/footer-quote.php'; ?>
</body>

</html>