<?php
// Shared, self-contained top navigation for JD ASSOCIATES LLP.
// Include with: require __DIR__ . '/includes/nav.php'; (from a root-level page)
// The partial carries its own scoped CSS + JS so it looks identical on every
// page regardless of that page's stylesheet.

if (!defined('JD_NAV_RENDERED')) {
    define('JD_NAV_RENDERED', true);

    $jdNavCurrent = basename($_SERVER['PHP_SELF'] ?? '');
    $jdNavItems = [
        ['index.php', 'Home'],
        ['about.php', 'About Us'],
        ['practice-areas.php', 'Practice Areas'],
        ['expertise.php', 'Our Expertise'],
        ['our-team.php', 'Our Team'],
        ['contact.php', 'Book & Contact'],
    ];
    $jdNavActive = function (string $page) use ($jdNavCurrent): string {
        return $page === $jdNavCurrent ? ' is-active' : '';
    };
    $jdNavLogo = file_exists(__DIR__ . '/../assets/logo.svg')
        ? 'assets/logo.svg'
        : (file_exists(__DIR__ . '/../assets/logo.png') ? 'assets/logo.png' : '');
    ?>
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

        .jdnav {
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 88px;
            padding: 0 clamp(16px, 4vw, 56px);
            background: linear-gradient(110deg, #0e121b, #171a20 65%, #28292a);
            border-bottom: 1px solid rgba(185, 150, 126, 0.35);
            font-family: "DM Sans", Arial, sans-serif;
            box-sizing: border-box;
        }

        .jdnav *,
        .jdnav *::before,
        .jdnav *::after {
            box-sizing: border-box;
        }

        .jdnav__brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #e3c65e;
            font-family: "Marcellus", Georgia, "Times New Roman", serif;
            font-size: 22px;
            line-height: 1.05;
            text-decoration: none;
            white-space: nowrap;
        }

        .jdnav__brand img {
            width: 46px;
            max-height: 52px;
            object-fit: contain;
        }

        .jdnav__brand small {
            display: block;
            font-family: "DM Sans", Arial, sans-serif;
            font-size: 11px;
            letter-spacing: 2px;
            color: #b9967e;
        }

        .jdnav__emblem {
            font-size: 30px;
            line-height: 1;
        }

        .jdnav__menu {
            display: flex;
            align-items: center;
            gap: clamp(14px, 2vw, 30px);
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .jdnav__link {
            position: relative;
            color: #f4eee3;
            font-family: "Marcellus", Georgia, "Times New Roman", serif;
            font-size: 16px;
            font-weight: 400;
            letter-spacing: .3px;
            text-decoration: none;
            padding: 6px 0;
            transition: color 0.25s ease;
        }

        .jdnav__link::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2px;
            background: #e3c65e;
            transition: width 0.25s ease;
        }

        .jdnav__link:hover {
            color: #e3c65e;
        }

        .jdnav__link:hover::after,
        .jdnav__link.is-active::after {
            width: 100%;
        }

        .jdnav__link.is-active {
            color: #e3c65e;
        }

        .jdnav__cta {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            height: 46px;
            padding: 0 24px;
            border-radius: 12px 0 12px 0;
            background: linear-gradient(120deg, #b9967e, #a37f66);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            text-decoration: none;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .jdnav__cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(185, 150, 126, 0.35);
            background: linear-gradient(120deg, #c8a78f, #b9967e);
        }

        .jdnav__cta .jdnav__plus {
            display: grid;
            place-items: center;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #fff;
            color: #112137;
            font-size: 16px;
            font-weight: 400;
            line-height: 1;
        }

        .jdnav__toggle {
            display: none;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            width: 46px;
            height: 46px;
            padding: 0;
            border: 1px solid rgba(185, 150, 126, 0.4);
            border-radius: 10px;
            background: transparent;
            cursor: pointer;
        }

        .jdnav__toggle span {
            display: block;
            width: 22px;
            height: 2px;
            margin: 0 auto;
            background: #f4eee3;
            transition: transform 0.25s ease, opacity 0.25s ease;
        }

        .jdnav__toggle[aria-expanded="true"] span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .jdnav__toggle[aria-expanded="true"] span:nth-child(2) {
            opacity: 0;
        }

        .jdnav__toggle[aria-expanded="true"] span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        @media (max-width: 860px) {
            .jdnav {
                height: 72px;
            }

            .jdnav__toggle {
                display: flex;
            }

            .jdnav__menu {
                position: fixed;
                inset: 72px 0 auto 0;
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                padding: 8px clamp(16px, 4vw, 56px) 22px;
                background: linear-gradient(110deg, #0e121b, #171a20 65%, #28292a);
                border-bottom: 1px solid rgba(185, 150, 126, 0.35);
                transform: translateY(-12px);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: transform 0.28s ease, opacity 0.28s ease, visibility 0.28s;
            }

            .jdnav__menu.is-open {
                transform: translateY(0);
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }

            .jdnav__link {
                display: block;
                padding: 15px 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                font-size: 16px;
            }

            .jdnav__link::after {
                display: none;
            }

            .jdnav__cta {
                margin-top: 16px;
                justify-content: center;
            }
        }
    </style>
    <header class="jdnav">
        <a class="jdnav__brand" href="index.php" aria-label="JD Associates LLP home">
            <?php if ($jdNavLogo): ?>
                <img src="<?= htmlspecialchars($jdNavLogo, ENT_QUOTES, 'UTF-8') ?>" alt="">
            <?php else: ?>
                <span class="jdnav__emblem" aria-hidden="true">&#9878;</span>
            <?php endif; ?>
            <span>JD ASSOCIATES<small>LLP</small></span>
        </a>

        <button class="jdnav__toggle" type="button" aria-label="Toggle navigation menu" aria-expanded="false"
            aria-controls="jdnav-menu">
            <span></span><span></span><span></span>
        </button>

        <nav aria-label="Primary">
            <ul class="jdnav__menu" id="jdnav-menu">
                <?php foreach ($jdNavItems as [$page, $label]): ?>
                    <li>
                        <a class="jdnav__link<?= $jdNavActive($page) ?>"
                            href="<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>" <?= $page === $jdNavCurrent ? 'aria-current="page"' : '' ?>><?= $label ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>
    <script>
        (function () {
            var toggle = document.querySelector('.jdnav__toggle');
            var menu = document.getElementById('jdnav-menu');
            if (!toggle || !menu) return;

            function closeMenu() {
                toggle.setAttribute('aria-expanded', 'false');
                menu.classList.remove('is-open');
            }

            toggle.addEventListener('click', function () {
                var open = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!open));
                menu.classList.toggle('is-open', !open);
            });

            menu.addEventListener('click', function (e) {
                if (e.target.closest('a')) closeMenu();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeMenu();
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth > 860) closeMenu();
            });
        })();
    </script>

    <!-- ── Premium adaptive ambient cursor glow ── -->
    <style>
        .jd-ambient-glow {
            position: fixed;
            top: 0;
            left: 0;
            width: 460px;
            height: 460px;
            margin: -230px 0 0 -230px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 9999;
            opacity: 0;
            transform: translate3d(-1000px, -1000px, 0);
            transition: opacity 0.5s ease;
            will-change: transform, opacity, background;
            mix-blend-mode: screen;
            background: radial-gradient(circle at center,
                    rgba(255, 255, 255, 0.22) 0%,
                    rgba(255, 255, 255, 0.10) 28%,
                    rgba(255, 255, 255, 0.03) 52%,
                    rgba(255, 255, 255, 0) 70%);
            filter: blur(4px);
        }

        .jd-ambient-glow.is-visible {
            opacity: 1;
        }

        .jd-ambient-glow.is-light {
            mix-blend-mode: multiply;
            background: radial-gradient(circle at center,
                    rgba(18, 20, 26, 0.30) 0%,
                    rgba(18, 20, 26, 0.14) 30%,
                    rgba(18, 20, 26, 0.04) 54%,
                    rgba(18, 20, 26, 0) 72%);
        }

        @media (prefers-reduced-motion: reduce) {
            .jd-ambient-glow {
                display: none;
            }
        }
    </style>
    <script>
        (function () {
            if (!window.matchMedia('(pointer: fine)').matches) return;

            var glow = document.createElement('div');
            glow.className = 'jd-ambient-glow';
            glow.setAttribute('aria-hidden', 'true');
            document.body.appendChild(glow);

            var targetX = window.innerWidth / 2;
            var targetY = window.innerHeight / 2;
            var curX = targetX;
            var curY = targetY;
            var rafId = null;
            var lastCheck = 0;
            var isLight = false;

            function relativeLuminance(r, g, b) {
                var a = [r, g, b].map(function (v) {
                    v /= 255;
                    return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
                });
                return 0.2126 * a[0] + 0.7152 * a[1] + 0.0722 * a[2];
            }

            // Walk up from the element under the cursor to find the first
            // opaque background colour and judge whether it is light or dark.
            function detectLight(x, y) {
                var el = document.elementFromPoint(x, y);
                while (el) {
                    var bg = window.getComputedStyle(el).backgroundColor;
                    var m = bg && bg.match(/rgba?\(([^)]+)\)/);
                    if (m) {
                        var p = m[1].split(',').map(function (s) { return parseFloat(s); });
                        var alpha = p.length > 3 ? p[3] : 1;
                        if (alpha > 0.6) {
                            return relativeLuminance(p[0], p[1], p[2]) > 0.5;
                        }
                    }
                    el = el.parentElement;
                }
                return false; // default: treat unknown as dark
            }

            function render() {
                curX += (targetX - curX) * 0.18;
                curY += (targetY - curY) * 0.18;
                glow.style.transform = 'translate3d(' + curX + 'px,' + curY + 'px,0)';

                var now = Date.now();
                if (now - lastCheck > 80) {
                    lastCheck = now;
                    isLight = detectLight(targetX, targetY);
                    glow.classList.toggle('is-light', isLight);
                }
                rafId = requestAnimationFrame(render);
            }

            document.addEventListener('mousemove', function (e) {
                targetX = e.clientX;
                targetY = e.clientY;
                glow.classList.add('is-visible');
                if (rafId === null) render();
            }, { passive: true });

            document.addEventListener('mouseleave', function () {
                glow.classList.remove('is-visible');
            });
            document.addEventListener('mouseenter', function () {
                glow.classList.add('is-visible');
            });
        })();
    </script>
    <?php
}