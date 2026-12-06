
<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

// Only allow POST requests

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Validate security token

$token = $_POST["csrf_token"] ?? "";

if (
    !is_string($token) ||
    empty($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $token)
) {
    http_response_code(403);
    exit("Invalid security token.");
}

// Retrieve submitted information

$userId = $_SESSION["user_id"];

$username = $_POST["username"] ?? "";
$email = $_POST["email"] ?? "";
$currentPassword = $_POST["current_password"] ?? "";

$errors = [];

if (
    !is_string($username) ||
    !is_string($email) ||
    !is_string($currentPassword)
) {
    $_SESSION["profile_errors"] = ["Invalid form submission."];
    header("Location: settings.php#details", true, 303);
    exit;
}

$username = trim($username);
$email = trim($email);

// Validate username

if (
    mb_strlen($username) < 3 ||
    mb_strlen($username) > 50
) {
    $errors[] = "Your username must contain 3–50 characters.";
}

// Validate email

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 255
) {
    $errors[] = "Please enter a valid email address.";
}

// Retrieve current password hash

try {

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
        $errors[] = "Your current password is incorrect.";
    }

    // Check for duplicate usernames and emails

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            SELECT user_id
            FROM users
            WHERE (username = :username OR email = :email)
            AND user_id != :user_id
        ");

        $stmt->execute([
            "username" => $username,
            "email" => $email,
            "user_id" => $userId
        ]);

        if ($stmt->fetch()) {
            $errors[] = "That username or email is already in use.";
        }

    }

    // Return validation errors

    if (!empty($errors)) {

        $_SESSION["profile_errors"] = $errors;

        header("Location: settings.php#details", true, 303);
        exit;

    }

    // Update account information

    $stmt = $pdo->prepare("
        UPDATE users
        SET username = :username,
            email = :email
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        "username" => $username,
        "email" => $email,
        "user_id" => $userId
    ]);

    // Update session information

    session_regenerate_id(true);

    $_SESSION["username"] = $username;

    $_SESSION["profile_success"] =
        "Your account details have been updated! ♡";

} catch (PDOException $e) {

    error_log("Account update error: " . $e->getMessage());

    $_SESSION["profile_errors"] = [
        $e->getCode() === "23000"
            ? "That username or email is already in use."
            : "Unable to update your account. Please try again."
    ];

}

header("Location: settings.php#details", true, 303);
exit;
