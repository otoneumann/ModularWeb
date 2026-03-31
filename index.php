<?php

declare(strict_types=1);

ini_set("display_errors",1);
 ;

$page = $_GET["page"] ?? "home";

// Basic security whitelist/validation to prevent directory traversal
$allowed_pages = ["home", "list", "show"];

if (in_array($page, $allowed_pages)) {
    require __DIR__ . "/{$page}.php";
} else {
    http_response_code(404);
    echo "Page not found";
}