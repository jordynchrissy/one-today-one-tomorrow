
<?php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/db.php";

// Check the current user's role

$stmt = $pdo->prepare("
    SELECT role
    FROM users
    WHERE user_id = :user_id
");

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$role = $stmt->fetchColumn();

// Deny access to non-administrators

if ($role !== "admin") {

    http_response_code(403);

    exit("Access denied. Administrator privileges required.");

}
