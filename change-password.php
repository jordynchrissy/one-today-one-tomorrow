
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

// Retrieve submitted passwords

$currentPassword = $_POST["current_password"] ?? "";
$newPassword = $_POST["new_password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

$userId = $_SESSION["user_id"];

$errors = [];

// Validate submitted information

if (
    !is_string($currentPassword) ||
    !is_string($newPassword) ||
    !is_string($confirmPassword)
) {
    $_SESSION["profile_errors"] = ["Invalid form submission."];
    header("Location: settings.php#privacy", true, 303);
    exit;
}

// Validate new password

if (mb_strlen($newPassword) < 8) {
    $errors[] = "Your new password must contain at least 8 characters.";
}

if (strlen($newPassword) > 72 || strpos($newPassword, "\0") !== false) {
    $errors[] = "Your new password contains unsupported characters or is too long.";
}

if ($newPassword !== $confirmPassword) {
    $errors[] = "Your new passwords do not match.";
}

if ($currentPassword === $newPassword) {
    $errors[] = "Please choose a different password.";
}

// Return validation errors

if (!empty($errors)) {
    $_SESSION["profile_errors"] = $errors;
    header("Location: settings.php#privacy", true, 303);
    exit;
}

try {

    // Retrieve existing password hash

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
            $currentPassword,
            $account["password_hash"]
        )
    ) {

        $_SESSION["profile_errors"] = [
            "Your current password is incorrect."
        ];

        header("Location: settings.php#privacy", true, 303);
        exit;

    }

    // Hash the new password

    $newPasswordHash = password_hash(
        $newPassword,
        PASSWORD_DEFAULT
    );

    // Update the user's password

    $stmt = $pdo->prepare("
        UPDATE users
        SET password_hash = :password_hash
        WHERE user_id = :user_id
        AND password_hash = :old_hash
    ");

    $stmt->execute([
        "password_hash" => $newPasswordHash,
        "user_id" => $userId,
        "old_hash" => $account["password_hash"]
    ]);

    if ($stmt->rowCount() !== 1) {

        $_SESSION["profile_errors"] = [
            "Your password could not be updated. Please try again."
        ];

        header("Location: settings.php#privacy", true, 303);
        exit;

    }

    // Refresh session security

    session_regenerate_id(true);

    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    $_SESSION["profile_success"] =
        "Your password has been successfully updated! ♡";

} catch (PDOException $e) {

    error_log("Password update error: " . $e->getMessage());

    $_SESSION["profile_errors"] = [
        "Unable to update your password. Please try again."
    ];

}

header("Location: settings.php#privacy", true, 303);
exit;
