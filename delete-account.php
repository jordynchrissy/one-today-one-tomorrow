
<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

// Only allow POST requests

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Validate CSRF token

$token = $_POST["csrf_token"] ?? "";

if (
    !is_string($token) ||
    empty($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $token)
) {
    http_response_code(403);
    exit("Invalid security token.");
}

// Retrieve confirmation details

$userId = $_SESSION["user_id"];

$password = $_POST["current_password"] ?? "";
$confirmation = $_POST["confirmation"] ?? "";

// Validate explicit confirmation

if (
    !is_string($password) ||
    $confirmation !== "DELETE"
) {

    $_SESSION["profile_errors"] = [
        "Please confirm your account deletion correctly."
    ];

    header("Location: settings.php#account", true, 303);
    exit;

}

try {

    // Retrieve the user's password hash

    $stmt = $pdo->prepare("
        SELECT password_hash
        FROM users
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        "user_id" => $userId
    ]);

    $account = $stmt->fetch();

    // Verify current password

    if (
        !$account ||
        !password_verify(
            $password,
            $account["password_hash"]
        )
    ) {

        $_SESSION["profile_errors"] = [
            "Your current password is incorrect."
        ];

        header("Location: settings.php#account", true, 303);
        exit;

    }

    // Delete the authenticated user's account

    $stmt = $pdo->prepare("
        DELETE FROM users
        WHERE user_id = :user_id
        AND password_hash = :password_hash
    ");

    $stmt->execute([
        "user_id" => $userId,
        "password_hash" => $account["password_hash"]
    ]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException("Account deletion failed.");
    }

} catch (Exception $e) {

    error_log("Account deletion error: " . $e->getMessage());

    $_SESSION["profile_errors"] = [
        "Unable to delete your account. Please try again."
    ];

    header("Location: settings.php#account", true, 303);
    exit;

}

// Clear session information

$_SESSION = [];

// Remove session cookie

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(session_name(), "", [
        "expires" => time() - 42000,
        "path" => $params["path"],
        "domain" => $params["domain"],
        "secure" => $params["secure"],
        "httponly" => $params["httponly"],
        "samesite" => $params["samesite"] ?? "Lax"
    ]);

}

session_destroy();

// Return to homepage

header("Location: index.php", true, 303);
exit;
