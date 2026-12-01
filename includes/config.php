<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'JD Law Associates');
define('SITE_URL', 'https://jdlawassociates.com');
define('CONTACT_EMAIL', 'info@jdlawassociates.com');
define('FROM_EMAIL', 'no-reply@jdlawassociates.com');
define('PHONE', '(555) 123-4567');
define('ADDRESS_LINE1', '100 Main Street, Suite 400');
define('ADDRESS_LINE2', 'Your City, State 00000');