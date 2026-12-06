<?php

// The bundled framework has implicit nullable parameters deprecated in PHP 8.4.
error_reporting(E_ALL & ~E_DEPRECATED);

// Session cookie hardening (the session is started by the framework): the cookie is not readable from JavaScript,
// is not sent with cross-site POST requests (SameSite) and only a session id created by the server is accepted.
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', '1');

// Require the class loader to enable automatic loading of classes
require __DIR__ . '/../Framework/ClassLoader.php';

use Framework\Core\App;

try {
    // Create an instance of the App class
    $app = new App();

    // Run the application
    $app->run();
} catch (Exception $e) {
    // Handle any exceptions that occur during the application run
    die('An error occurred: ' . $e->getMessage());
}
