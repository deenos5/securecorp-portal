
<?php
session_start();
require 'header.php';

/**
 * SECURE FIX: Allowlist + fixed directory + safe path handling
 * Only files listed here can be loaded.
 */
$routes = [
    'home'   => __DIR__ . '/pages/home.php',
    'about'  => __DIR__ . '/pages/about.php',
    'contact'=> __DIR__ . '/pages/contact.php',
];

// default page
$key = $_GET['page'] ?? 'home';

// normalize (avoid weird spacing / encoding tricks)
$key = strtolower(trim($key));

// If someone tries traversal like ../../etc/passwd or private/secret.txt, it won't match allowlist
if (!array_key_exists($key, $routes)) {
    http_response_code(400);
    echo "<div class='card'><h2>Invalid page request</h2><p>That page is not allowed.</p></div>";
    require 'footer.php';
    exit;
}

// include the allowed page only
require $routes[$key];

require 'footer.php';
