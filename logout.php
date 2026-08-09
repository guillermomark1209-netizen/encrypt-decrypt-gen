<?php
/**
 * logout.php
 * ---------------------------------------------------------
 * CryptoGen - Logout
 * ---------------------------------------------------------
 * Destroys the current session completely and sends the
 * user back to the login page.
 * ---------------------------------------------------------
 */

session_start();

// Clear all session variables
$_SESSION = [];

// Delete the session cookie on the browser, if one was set
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Destroy the session data on the server
session_destroy();

header('Location: login.php');
exit;