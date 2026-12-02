<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'JD Associates LLP');
define('SITE_URL', 'https://jdlawassociates.com');
define('CONTACT_EMAIL', 'jdlawassociates19@gmail.com');
define('FROM_EMAIL', 'jdlawassociates19@gmail.com');
define('PHONE', '9884728889');
define('PHONE_ALT', '9363028889');
define('ADDRESS_LINE1', 'No 54, 1st Floor, Trunk Road (Opp. Poonamallee Municipality Office)');
define('ADDRESS_LINE2', 'Poonamallee, Chennai 56');
define('ADVOCATE_NAME', 'Advocate D. Christy Doss');