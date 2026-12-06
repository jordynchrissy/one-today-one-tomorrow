
<?php

session_start();

require __DIR__ . "/includes/db.php";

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

// Retrieve form values

$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$message = $_POST["message"] ?? "";
$replyPreference = $_POST["reply_preference"] ?? "no_reply";

$errors = [];

// Validate input types

foreach ([$name, $email, $message, $replyPreference] as $value) {
    if (!is_string($value)) {
        http_response_code(400);
        exit("Invalid input.");
    }
}

$name = trim($name);
$email = trim($email);
$message = trim($message);

// Validate the letter

if (empty($message)) {
    $errors[] = "Please write a message before sending.";
}

if (mb_strlen($message) > 3000) {
    $errors[] = "Your message cannot exceed 3000 characters.";
}

if (mb_strlen($name) > 100) {
    $errors[] = "Your name is too long.";
}

// Validate reply preference

if (!in_array(
    $replyPreference,
    ["no_reply", "request_reply"],
    true
)) {
    $errors[] = "Invalid reply preference.";
}

// Validate email if a reply is requested

if ($replyPreference === "request_reply") {

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 255
    ) {
        $errors[] = "Please provide a valid email address.";
    }

} else {
    $email = "";
}

// Return validation errors

if (!empty($errors)) {

    $_SESSION["bottle_errors"] = $errors;

    header("Location: contact.php#bottle-letter-form", true, 303);
    exit;
}

// Basic submission cooldown

if (
    isset($_SESSION["last_bottle_submission"]) &&
    time() - $_SESSION["last_bottle_submission"] < 60
) {
    $_SESSION["bottle_errors"] = [
        "Please wait a minute before sending another letter."
    ];

    header("Location: contact.php#bottle-letter-form", true, 303);
    exit;
}

// Save letter to database

try {

    $stmt = $pdo->prepare("
        INSERT INTO contact_messages
        (name, email, subject, message, reply_preference)
        VALUES
        (:name, :email, :subject, :message, :reply_preference)
    ");

    $stmt->execute([
        "name" => $name !== "" ? $name : null,
        "email" => $email !== "" ? $email : null,
        "subject" => "Message in a Bottle",
        "message" => $message,
        "reply_preference" => $replyPreference
    ]);

    $_SESSION["last_bottle_submission"] = time();

    $_SESSION["bottle_success"] =
        "Your bottle has been sent across the waves. "
        . "Thank you for sharing your words. "
        . "May tomorrow bring gentler tides. ♡";

} catch (PDOException $e) {

    error_log($e->getMessage());

    $_SESSION["bottle_errors"] = [
        "Your letter could not be sent. Please try again."
    ];
}

header("Location: contact.php#bottle-letter-form", true, 303);
exit;
