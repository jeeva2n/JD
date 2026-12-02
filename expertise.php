<?php
$expertiseCards = [
    [
        'title' => 'Litigation Across Courts and Tribunals',
        'image' => 'assets/images/litigation.jpg',
        'alt' => 'Scales of justice and a gavel',
        'url' => '', // Add your existing litigation page URL.
    ],
    [
        'title' => 'Alternate Dispute Resolution',
        'image' => 'assets/images/arbitration.jpg',
        'alt' => 'Conference room for arbitration and mediation',
        'url' => '', // Add your existing dispute-resolution page URL.
    ],
    [
        'title' => 'Corporate and Commercial Practice',
        'image' => 'assets/images/corporate.jpg',
        'alt' => 'Corporate office buildings',
        'url' => '', // Add your existing corporate-practice page URL.
    ],
];

function escapeHtml($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Our Expertise | JD ASSOCIATES LLP</title>

    <link rel="preload" as="image" href="assets/images/expertise-header.jpeg" fetchpriority="high">

    <style>
        @font-face {
            font-family: "Marcellus";
            src: url("assets/fonts/marcellus-latin.woff2") format("woff2");
            font-style: normal;
            font-weight: 400;
            font-display: swap;
        }

        @font-face {
            font-family: "DM Sans";
            src: url("assets/fonts/dm-sans-latin.woff2") format("woff2");
            font-style: normal;
            font-weight: 100 900;
            font-display: swap;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #1d1e20 url('assets/images/our-srv-bg.png') no-repeat center center fixed;
            background-size: cover;
        }

        /* Hero section for expertise page (matches practice areas hero) */
        .hero.expertise-hero {
            --hero-ink: #f4eee3;
            --hero-gold: #b8967e;
            position: relative;
            height: calc(100svh - 98px);
            min-height: 500px;
            overflow: hidden;
            isolation: isolate;
            background: #07090d url('assets/images/expertise-header.jpeg') no-repeat center center;
            background-size: cover;
        }

        .hero.expertise-hero::before {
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

        .hero.expertise-hero .hero-inner {
            position: relative;
            z-index: 1;
            width: min(1320px, calc(100% - 120px));
            height: 100%;
            margin: 0 auto;
            padding: clamp(54px, 7vh, 86px) 0 clamp(44px, 6vh, 72px);
            display: grid;
            grid-template-columns: 1fr;
            align-items: center;
            justify-items: center;
            text-align: center;
        }

        .hero.expertise-hero .hero-copy {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }

        .hero.expertise-hero .eyebrow {
            position: relative;
            margin: 0 0 20px;
            color: var(--hero-gold);
            font-family: "DM Sans", Arial, sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            line-height: 30px;
            text-transform: uppercase;
        }

        .hero.expertise-hero h1 {
            position: relative;
            margin: 0;
            color: var(--hero-ink);
            font-family: "Marcellus", Georgia, "Times New Roman", serif;
            font-size: clamp(48px, 5.55vw, 72px);
            font-weight: 400;
            line-height: 1.175;
        }

        .hero.expertise-hero .hero-subtitle {
            margin: 16px 0 0;
            color: #d3b58a;
            font-family: "Marcellus", Georgia, "Times New Roman", serif;
            font-size: clamp(18px, 1.65vw, 24px);
            font-weight: 400;
            letter-spacing: .17em;
            line-height: 1.45;
        }

        .hero.expertise-hero .hero-description {
            max-width: 600px;
            margin: 24px auto 0;
            color: #c6c4c0;
            font-family: "DM Sans", Arial, sans-serif;
            font-size: 18px;
            font-weight: 400;
            line-height: 32px;
        }

        @media (max-width: 980px) {
            .hero.expertise-hero {
                height: auto;
                min-height: 400px;
                padding: 60px 20px;
            }

            .hero.expertise-hero .hero-inner {
                padding: 40px 0;
            }
        }

        .expertise {
            --background: #1d1e20;
            --hover-panel: #c1b9b0;
            --light-text: #faf9f6;
            --dark-text: #191a1c;
            --accent: #926500;

            position: relative;
            isolation: isolate;
            overflow: hidden;

            padding: 36px 28px 85px;
            background: transparent;
            color: var(--light-text);
        }

        /*
         * Optional original contour artwork:
         * Add assets/contours.svg to reproduce the background decoration.
         */
        .expertise::before {
            content: "";
            position: absolute;
            z-index: -1;
            left: 0;
            bottom: 0;

            width: min(100%, 1100px);
            height: 570px;

            background:
                url("assets/images/contours.svg") left bottom / contain no-repeat;

            opacity: 0.16;
            pointer-events: none;
        }

        .expertise__heading {
            position: relative;
            text-align: center;
            margin-bottom: 68px;
        }

        .expertise__heading h1 {
            margin: 0;

            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(36px, 3vw, 54px);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -1.5px;
        }

        .expertise__heading p {
            margin: 14px 0 0;

            font-family: Arial, Helvetica, sans-serif;
            font-size: 19px;
            font-weight: 400;
            line-height: 1.6;
        }

        .expertise__grid {
            width: min(100%, 1520px);
            margin: 0 auto;

            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: start;
            column-gap: 70px;
        }

        .expertise-card {
            position: relative;
            isolation: isolate;
            min-width: 0;

            padding: 0 39px 38px;
            color: var(--light-text);
        }

        /* The middle card sits lower, as in the reference. */
        .expertise-card:nth-child(2) {
            margin-top: 80px;
        }

        /*
         * Opening panel:
         * It starts 80px above the bottom of the image.
         * Scaling the background does not change the document layout.
         */
        .expertise-card::before {
            content: "";
            position: absolute;
            z-index: -1;

            top: calc(var(--image-height) - 80px);
            right: 0;
            bottom: 0;
            left: 0;

            background: var(--hover-panel);
            border-radius: 4px;

            opacity: 0;
            transform: scaleY(0);
            transform-origin: top center;

            transition:
                transform 350ms cubic-bezier(0.22, 1, 0.36, 1),
                opacity 220ms ease;
        }

        .expertise-card:hover::before,
        .expertise-card:focus-within::before {
            opacity: 1;
            transform: scaleY(1);
        }

        .expertise-card__image-wrap {
            position: relative;
            height: var(--image-height);
            overflow: hidden;
            border-radius: 10px;
            background: #38393b;
        }

        .expertise-card__image {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .expertise-card:nth-child(1) {
            --image-height: 419px;
        }

        .expertise-card:nth-child(2),
        .expertise-card:nth-child(3) {
            --image-height: 518px;
        }

        .expertise-card:nth-child(3) .expertise-card__image {
            filter: grayscale(100%);
        }

        .expertise-card__content {
            padding-top: 0;

            transition:
                padding-top 350ms cubic-bezier(0.22, 1, 0.36, 1),
                color 220ms ease;
        }

        .expertise-card:hover .expertise-card__content,
        .expertise-card:focus-within .expertise-card__content {
            padding-top: 34px;
            color: var(--dark-text);
        }

        .expertise-card__title {
            margin: 0;

            font-family: Georgia, "Times New Roman", serif;
            font-size: 30px;
            font-weight: 700;
            line-height: 1.17;
            letter-spacing: -0.8px;
        }

        .expertise-card__first-word {
            transition: color 220ms ease;
        }

        .expertise-card:hover .expertise-card__first-word,
        .expertise-card:focus-within .expertise-card__first-word {
            color: var(--accent);
        }

        .expertise-card__link {
            display: inline-flex;
            align-items: center;
            gap: 12px;

            margin-top: 30px;

            color: inherit;
            text-decoration: none;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
            line-height: 1.4;
        }

        .expertise-card__link:focus-visible {
            outline: 2px solid currentColor;
            outline-offset: 7px;
            border-radius: 2px;
        }

        /* Allows keyboard users to preview unconfigured cards. */
        .expertise-card:focus-visible {
            outline: 2px solid var(--hover-panel);
            outline-offset: 5px;
        }

        .expertise-card__arrow {
            display: grid;
            place-items: center;
            flex: 0 0 47px;

            width: 47px;
            height: 47px;
            border-radius: 50%;

            background: #303338;
            color: #ffffff;
        }

        .expertise-card__arrow svg {
            width: 20px;
            height: 24px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;

            transition: transform 220ms ease;
        }

        .expertise-card:hover .expertise-card__arrow svg,
        .expertise-card:focus-within .expertise-card__arrow svg {
            transform: translateX(2px);
        }

        @media (max-width: 1300px) {
            .expertise__grid {
                column-gap: 28px;
            }

            .expertise-card {
                padding-right: 24px;
                padding-left: 24px;
            }

            .expertise-card:nth-child(1) {
                --image-height: 360px;
            }

            .expertise-card:nth-child(2),
            .expertise-card:nth-child(3) {
                --image-height: 450px;
            }

            .expertise-card__title {
                font-size: 26px;
            }
        }

        @media (max-width: 950px) {
            .expertise {
                padding: 44px 20px 64px;
            }

            .expertise__grid {
                column-gap: 12px;
            }

            .expertise-card {
                padding-right: 16px;
                padding-left: 16px;
            }

            .expertise-card:nth-child(1) {
                --image-height: 290px;
            }

            .expertise-card:nth-child(2),
            .expertise-card:nth-child(3) {
                --image-height: 370px;
            }

            .expertise-card:nth-child(2) {
                margin-top: 50px;
            }

            .expertise-card__title {
                font-size: 23px;
            }

            .expertise__heading p {
                font-size: 16px;
            }
        }

        @media (max-width: 700px) {
            .expertise {
                padding: 40px 20px 55px;
            }

            .expertise__heading {
                margin-bottom: 40px;
            }

            .expertise__heading h1 {
                letter-spacing: -0.8px;
            }

            .expertise__grid {
                max-width: 450px;
                grid-template-columns: 1fr;
                row-gap: 38px;
            }

            .expertise-card {
                padding: 0 24px 30px;
            }

            .expertise-card:nth-child(2) {
                margin-top: 0;
            }

            .expertise-card:nth-child(n) {
                --image-height: 420px;
            }

            .expertise-card__title {
                font-size: 28px;
            }

            /*
             * Touch devices have no reliable hover.
             * Keep the panel visible and links immediately accessible.
             */
            .expertise-card::before {
                opacity: 1;
                transform: scaleY(1);
            }

            .expertise-card .expertise-card__content {
                padding-top: 28px;
                color: var(--dark-text);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .expertise-card::before,
            .expertise-card__content,
            .expertise-card__first-word,
            .expertise-card__arrow svg {
                transition: none;
            }
        }
    </style>
</head>

<body>

    <?php require __DIR__ . '/includes/nav.php'; ?>

    <section class="hero expertise-hero" aria-labelledby="expertise-hero-title">
        <div class="hero-inner">
            <div class="hero-copy">
                <!-- <p class="eyebrow">OUR EXPERTISE</p> -->
                <h1 id="expertise-hero-title">Our Expertise</h1>
                <p class="hero-subtitle">Complete Legal Solutions</p>
                <p class="hero-description">We offer complete solutions for all your legal needs across courts,
                    tribunals and corporate practice.</p>
            </div>
        </div>
    </section>

    <section class="expertise" aria-labelledby="expertise-title">
        <header class="expertise__heading">
            <h1 id="expertise-title">Our Expertise</h1>

            <p>
                We offer complete solutions for all your legal needs.
            </p>
        </header>

        <div class="expertise__grid">
            <?php foreach ($expertiseCards as $card): ?>
                <?php
                $titleParts = explode(' ', $card['title'], 2);
                $hasUrl = trim($card['url']) !== '';
                ?>

                <article class="expertise-card" <?= !$hasUrl ? 'tabindex="0"' : '' ?>>
                    <div class="expertise-card__image-wrap">
                        <img class="expertise-card__image" src="<?= escapeHtml($card['image']) ?>"
                            alt="<?= escapeHtml($card['alt']) ?>" loading="lazy" decoding="async">
                    </div>

                    <div class="expertise-card__content">
                        <h2 class="expertise-card__title">
                            <span class="expertise-card__first-word"><?= escapeHtml($titleParts[0]) ?></span>
                            <?= escapeHtml($titleParts[1] ?? '') ?>
                        </h2>

                        <?php if ($hasUrl): ?>
                            <a class="expertise-card__link" href="<?= escapeHtml($card['url']) ?>"
                                aria-label="<?= escapeHtml('Learn more about ' . $card['title']) ?>">
                            <?php else: ?>
                                <!-- Add a URL above to turn this into a working link. -->
                                <span class="expertise-card__link">
                                <?php endif; ?>

                                <span class="expertise-card__arrow" aria-hidden="true">
                                    <svg viewBox="0 0 20 24">
                                        <path d="M7 4l8 8-8 8" />
                                    </svg>
                                </span>

                                <span>Learn more</span>

                                <?php if ($hasUrl): ?>
                            </a>
                        <?php else: ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

</body>

</html>