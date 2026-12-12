<?php
// layout.php : small helper functions used by all the process_*.php pages

// Prints the top of the page (Bootstrap + the navigation bar)
function pageTop($title) {
    echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1'>";
    echo "<title>" . htmlspecialchars($title) . " - SAN'AH</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'></head><body>";
    include "navbar.php";
    echo "<div class='container py-4'>";
}

// Prints the bottom of the page
function pageBottom() {
    echo "</div><script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script></body></html>";
}

// Shows the received data in a two-column table (field name | value)
function showTable($heading, $data) {
    echo "<h1 class='h3 mb-3'>" . htmlspecialchars($heading) . "</h1>";
    echo "<table class='table table-striped table-bordered'>";
    echo "<thead class='table-primary'><tr><th>Field</th><th>Value</th></tr></thead><tbody>";
    foreach ($data as $label => $value) {
        echo "<tr><th>" . htmlspecialchars($label) . "</th><td>" . htmlspecialchars($value) . "</td></tr>";
    }
    echo "</tbody></table>";
}

// Shows an error message with a Back link
function showError($message) {
    echo "<div class='alert alert-danger'>" . htmlspecialchars($message) . "</div>";
    echo "<a class='btn btn-outline-primary' href='javascript:history.back()'>Go back</a>";
}

// Reads one POST value safely (trimmed, empty text when missing)
function post($name) {
    return isset($_POST[$name]) ? trim($_POST[$name]) : "";
}
?>
