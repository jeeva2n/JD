</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4><?= SITE_NAME ?></h4>
                <p>Practical legal counsel for individuals and businesses. Honest advice, clear communication, and
                    results you can rely on.</p>
            </div>
            <div>
                <h4>Contact</h4>
                <p>
                    <?= ADDRESS_LINE1 ?><br>
                    <?= ADDRESS_LINE2 ?><br>
                    <a href="tel:<?= preg_replace('/[^0-9+]/', '', PHONE) ?>"><?= PHONE ?></a><br>
                    <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a>
                </p>
            </div>
            <div>
                <h4>Navigate</h4>
                <p>
                    <a href="index.php">Home</a><br>
                    <a href="practice-areas.php">Practice Areas</a><br>
                    <a href="expertise.php">Our Expertise</a><br>
                    <a href="about.php">About</a><br>
                    <a href="contact.php">Book & Contact</a>
                </p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</span>
            <span>Attorney advertising. Past results do not guarantee future outcomes.</span>
        </div>
    </div>
</footer>

<?php require __DIR__ . '/footer-quote.php'; ?>

</body>

</html>