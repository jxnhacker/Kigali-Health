<?php
/**
 * Database Connection Configuration
 * Connects PHP to the MySQL database `restaurant_db` using mysqli.
 */

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'restaurant_db';

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    http_response_code(500);
    die(
        '<div style="font-family: system-ui, sans-serif; max-width: 600px; margin: 4rem auto; padding: 2rem; border: 1px solid #e6e4dd; background: #fafaf8; color: #171513;">'
        . '<h2 style="margin-top: 0;">Database Connection Required</h2>'
        . '<p>Could not connect to the MySQL database <strong>restaurant_db</strong>.</p>'
        . '<p>Please ensure Apache and MySQL are running in XAMPP, and import <code>database/restaurant_db.sql</code> via phpMyAdmin.</p>'
        . '</div>'
    );
}

$conn->set_charset('utf8mb4');

/**
 * Safely escape output for HTML rendering to prevent XSS.
 */
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
