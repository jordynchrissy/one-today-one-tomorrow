
<?php

require __DIR__ . "/includes/admin-auth.php";

// Only accept POST requests

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Verify CSRF token

$token = $_POST["csrf_token"] ?? "";

if (
    !is_string($token) ||
    empty($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $token)
) {
    http_response_code(403);
    exit("Invalid request.");
}

// Validate message ID

$messageId = filter_var(
    $_POST["message_id"] ?? null,
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
);

$action = $_POST["action"] ?? "";

if (!$messageId || $action !== "read") {
    http_response_code(400);
    exit("Invalid request.");
}

// Mark letter as opened

try {

    $stmt = $pdo->prepare("
        UPDATE contact_messages
        SET status = 'read'
        WHERE message_id = :id
        AND status = 'new'
    ");

    $stmt->execute([
        "id" => $messageId
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);
    exit("Unable to update the letter.");

}

header("Location: admin-mailbox.php", true, 303);
exit;
