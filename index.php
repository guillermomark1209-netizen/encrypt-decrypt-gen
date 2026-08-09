<?php
/**
 * index.php
 * ---------------------------------------------------------
 * CryptoGen - Entry Point
 * ---------------------------------------------------------
 * This is the first page a visitor hits.
 * - If they already have a valid session, send them to the dashboard.
 * - Otherwise, send them to the login page.
 * ---------------------------------------------------------
 */

session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
} else {
    header('Location: login.php');
    exit;
}