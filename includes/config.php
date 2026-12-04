<?php
declare(strict_types=1);

// ── Secure session configuration ──
ini_set('session.cookie_httponly', '1');      // Prevent JS access to session cookie
ini_set('session.cookie_secure', '0');        // Set to '1' when served over HTTPS
ini_set('session.cookie_samesite', 'Lax');    // Restrict cross-site cookie sending
ini_set('session.use_strict_mode', '1');      // Reject uninitialized session IDs
ini_set('session.use_only_cookies', '1');     // Prevent session ID in URLs
ini_set('session.name', 'JD_SESS');           // Non-descriptive session cookie name

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'JD Associates LLP');
define('SITE_URL', 'https://jdlawassociates.com');

// ── Deployment-safe base path ─────────────────────────────────────────────
// Computes the URL path prefix (e.g. "/", "/jd", "/legal/jd") that the app is
// served from, so relative asset/link paths keep working whether the site is at
// a domain root or inside a subfolder. Used in <base href> on every page.
$jdDocRoot = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/'));
$jdAppRoot = str_replace('\\', '/', dirname(__DIR__)); // the project root (parent of /includes)
$jdBasePath = '';
if ($jdDocRoot !== '' && stripos($jdAppRoot, $jdDocRoot) === 0) {
    $jdBasePath = substr($jdAppRoot, strlen($jdDocRoot));
}
$jdBasePath = '/' . trim($jdBasePath, '/');
define('BASE_PATH', $jdBasePath);
define('ASSET_URL', BASE_PATH);
unset($jdDocRoot, $jdAppRoot, $jdBasePath);

define('CONTACT_EMAIL', 'jdlawassociates19@gmail.com');
define('FROM_EMAIL', 'jdlawassociates19@gmail.com');
define('PHONE', '9884728889');
define('PHONE_ALT', '9363028889');
define('ADDRESS_LINE1', 'No 54, 1st Floor, Trunk Road (Opp. Poonamallee Municipality Office)');
define('ADDRESS_LINE2', 'Poonamallee, Chennai 56');
define('ADVOCATE_NAME', 'Advocate D. Christy Doss');