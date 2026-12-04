<?php
/* Shared footer quote — appears at the very bottom of every page.
   Self-contained (scoped CSS) so it renders consistently regardless of the
   page's own stylesheet. Include before </body>:
       <?php require __DIR__ . '/includes/footer-quote.php'; ?>
*/
if (!defined('JD_FOOTER_QUOTE_RENDERED')) {
    define('JD_FOOTER_QUOTE_RENDERED', true);
    ?>
    <style>
        .jd-footer-quote {
            --jdq-ink: #332720;
            --jdq-gold: #b08a4f;
            --jdq-gold-deep: #8f6c38;
            --jdq-rule: rgba(176, 138, 79, 0.45);
            box-sizing: border-box;
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: clamp(26px, 3.6vw, 44px) clamp(16px, 3vw, 32px);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(12px, 1.6vw, 22px);
            overflow: hidden;
            font-family: "DM Sans", Arial, sans-serif;
        }

        .jd-footer-quote * {
            box-sizing: border-box;
        }

        /* Thin gold hairlines flanking the quote */
        .jd-footer-quote::before,
        .jd-footer-quote::after {
            content: "";
            flex: 1 1 auto;
            max-width: 140px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--jdq-rule), transparent);
        }

        /* Small antique-gold diamond accent beside the words */
        .jd-footer-quote__mark {
            flex: 0 0 auto;
            width: clamp(8px, 0.9vw, 11px);
            height: clamp(8px, 0.9vw, 11px);
            background: linear-gradient(135deg, var(--jdq-gold), var(--jdq-gold-deep));
            transform: rotate(45deg);
            box-shadow: 0 2px 6px rgba(51, 39, 32, 0.25);
            user-select: none;
        }

        .jd-footer-quote__text {
            flex: 0 1 auto;
            margin: 0;
            color: var(--jdq-ink);
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(13px, 1.5vw, 20px);
            font-style: italic;
            line-height: 1.4;
            letter-spacing: 0.2px;
            white-space: nowrap;
        }

        @media (max-width: 560px) {
            .jd-footer-quote {
                gap: 10px;
                padding: 22px 14px;
            }

            .jd-footer-quote::before,
            .jd-footer-quote::after {
                max-width: 40px;
            }

            .jd-footer-quote__text {
                font-size: clamp(11px, 3.4vw, 15px);
            }
        }
    </style>

    <figure class="jd-footer-quote" aria-label="Our philosophy">
        <span class="jd-footer-quote__mark" aria-hidden="true"></span>
        <blockquote class="jd-footer-quote__text">
            Justice is not just about knowing the law; it is about standing up for what is right.
        </blockquote>
    </figure>
    <?php
}