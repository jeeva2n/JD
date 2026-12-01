<?php
require_once 'includes/config.php';

$pageTitle = 'Contact | JD Law Associates';
$metaDesc  = 'Request a free consultation with JD Law Associates.';

$errors  = [];
$success = false;

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF check
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'], $token)) {
        $errors[] = 'Your session has expired. Please submit the form again.';
    }

    // Honeypot: bots fill hidden fields. Pretend success, send nothing.
    if (!empty($_POST['website'])) {
        $success = true;
    }

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $area    = trim($_POST['area'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $allowedAreas = ['Business Law', 'Real Estate', 'Estate Planning', 'Other / Not Sure'];

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Please enter your name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($area !== '' && !in_array($area, $allowedAreas, true)) {
        $errors[] = 'Please select a valid practice area.';
    }
    if (mb_strlen($message) < 10) {
        $errors[] = 'Please describe your situation in at least a few sentences.';
    }

    if (!$errors && !$success) {
        $safeName = str_replace(["\r", "\n"], '', $name);
        $subject  = 'New consultation request from ' . $safeName;

        $body  = "New consultation request\n";
        $body .= "--------------------------\n";
        $body .= "Name: $name\n";
        $body .= "Email: $email\n";
        $body .= "Phone: " . ($phone ?: 'Not provided') . "\n";
        $body .= "Practice Area: " . ($area ?: 'Not specified') . "\n\n";
        $body .= "Message:\n$message\n";

        $headers  = 'From: ' . SITE_NAME . ' <' . FROM_EMAIL . ">\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (mail(CONTACT_EMAIL, $subject, $body, $headers)) {
            $success = true;
            $_SESSION['csrf'] = bin2hex(random_bytes(32)); // rotate token
            $_POST = [];
        } else {
            $errors[] = 'We could not send your message right now. Please call us at ' . PHONE . '.';
        }
    }
}

$v = fn(string $key): string => htmlspecialchars($_POST[$key] ?? '', ENT_QUOTES, 'UTF-8');

require 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow">Contact</span>
        <h1>Request a free consultation.</h1>
        <p class="lead">Tell us briefly about your situation. A member of our team will respond within one business day.</p>
    </div>
</section>

<section>
    <div class="container contact-grid">

        <div class="card form-card">
            <?php if ($success): ?>
                <div class="alert alert-success" role="status">
                    Thank you. Your request has been received and we will be in touch within one business day.
                </div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="alert alert-error" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!$success): ?>
            <form method="post" action="contact.php" novalidate>
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Full name *</label>
                        <input type="text" id="name" name="name" value="<?= $v('name') ?>" required>
                    </div>
                    <div class="field">
                        <label for="email">Email address *</label>
                        <input type="email" id="email" name="email" value="<?= $v('email') ?>" required>
                    </div>
                    <div class="field">
                        <label for="phone">Phone (optional)</label>
                        <input type="tel" id="phone" name="phone" value="<?= $v('phone') ?>">
                    </div>
                    <div class="field">
                        <label for="area">Practice area</label>
                        <select id="area" name="area">
                            <option value="">Select one</option>
                            <?php foreach (['Business Law', 'Real Estate', 'Estate Planning', 'Other / Not Sure'] as $opt): ?>
                                <option value="<?= $opt ?>" <?= ($_POST['area'] ?? '') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field full">
                        <label for="message">How can we help? *</label>
                        <textarea id="message" name="message" required><?= $v('message') ?></textarea>
                    </div>
                    <div class="field full">
                        <button type="submit" class="btn">Send Request</button>
                    </div>
                </div>
            </form>
            <?php endif; ?>
        </div>

        <aside class="contact-info">
            <div class="info-block">
                <h3>Office</h3>
                <p><?= ADDRESS_LINE1 ?><br><?= ADDRESS_LINE2 ?></p>
            </div>
            <div class="info-block">
                <h3>Phone</h3>
                <p><a href="tel:<?= preg_replace('/[^0-9+]/', '', PHONE) ?>"><?= PHONE ?></a></p>
            </div>
            <div class="info-block">
                <h3>Email</h3>
                <p><a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a></p>
            </div>
            <div class="info-block">
                <h3>Office hours</h3>
                <p>Monday to Friday, 9:00 AM to 5:00 PM<br>Closed on weekends and public holidays</p>
            </div>
            <p class="disclaimer">Submitting this form does not create an attorney-client relationship. Please do not include confidential or sensitive information until we have confirmed representation.</p>
        </aside>

    </div>
</section>

<?php require 'includes/footer.php'; ?>