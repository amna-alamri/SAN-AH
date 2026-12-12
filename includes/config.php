<?php
/*
 * includes/config.php
 * Database settings + two helper functions used by every PHP page.
 *
 * XAMPP defaults are used below (user root, empty password).
 * On the web host, change these 4 values to the ones the host gives you.
 */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sanah_db');

/*
 * getConnection()
 * Opens a connection to MySQL and returns the mysqli object.
 * If the connection fails, it shows a friendly message and stops the page.
 */
function getConnection(){
   // Make mysqli throw exceptions, so we can catch errors in one place
   mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
   try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
    return $conn;
   } catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo '<div style="font-family:sans-serif;padding:2rem">'
       . '<h2>Database connection failed</h2>'
       . '<p>Check includes/config.php and make sure MySQL is running and sanah_db exists.</p></div>';
    exit;
   }
}
/*
 * e()  -  escape text before printing it inside HTML.
 * It turns characters like < and > into safe codes, so a user cannot
 * inject HTML or JavaScript into our pages (this protects against XSS).
 */
function e($text){
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}
?>
