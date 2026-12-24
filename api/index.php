<?php
$pages = [
    "/" => "events.php",
    "/events.php" => "events.php",
    "/add.php" => "add.php",
    "/delete.php" => "delete.php",
    "/export.php" => "export.php",
    "/arrays.php" => "arrays.php",
    "/api/events.php" => "api/events.php",
];

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
if (!isset($pages[$path])) {
    http_response_code(404);
    exit("404 Not Found");
}

$_SERVER["SCRIPT_NAME"] = "/" . $pages[$path];
require __DIR__ . "/../" . $pages[$path];