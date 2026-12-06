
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

// Helper function for retrieving text fields

function profileText($key) {
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

// Retrieve submitted information

$displayName = profileText("display_name");
$bio = profileText("bio");
$currentObsession = profileText("current_obsession");
$profileColour = profileText("profile_colour");
$avatarPattern = profileText("avatar_pattern");

$interests = $_POST["interests"] ?? [];

// Allowed customisation options

$availableColours = [
    "#f8c4d9",
    "#f7be86",
    "#f6ce7a",
    "#91cdc3",
    "#ded2ed",
    "#88add8",
    "#9cb884",
    "#e99dbd"
];

$availablePatterns = [
    "gingham",
    "polka-dots",
    "stripes",
    "stars",
    "plain"
];

$availableInterests = [
    "Art",
    "Music",
    "Technology",
    "Motorsport",
    "Gaming",
    "Reading",
    "Nature",
    "Photography",
    "Cooking",
    "Travel"
];

// Validate profile information

$errors = [];

if (
    $displayName === "" ||
    mb_strlen($displayName) > 50
) {
    $errors[] = "Please enter a valid display name.";
}

if (mb_strlen($bio) > 250) {
    $errors[] = "Your biography cannot exceed 250 characters.";
}

if (mb_strlen($currentObsession) > 150) {
    $errors[] = "Your current obsession cannot exceed 150 characters.";
}

if (!in_array($profileColour, $availableColours, true)) {
    $errors[] = "Please select a valid colour.";
}

if (!in_array($avatarPattern, $availablePatterns, true)) {
    $errors[] = "Please select a valid pattern.";
}

// Validate selected interests

if (!is_array($interests)) {
    $errors[] = "Invalid interest selection.";
    $interests = [];
}

foreach ($interests as $interest) {
    if (
        !is_string($interest) ||
        !in_array($interest, $availableInterests, true)
    ) {
        $errors[] = "Invalid interest selection.";
        break;
    }
}

// Return validation errors

if (!empty($errors)) {

    $_SESSION["profile_errors"] = $errors;

    header("Location: settings.php#details", true, 303);
    exit;
}

// Remove duplicate interests

$interests = array_values(array_unique($interests));

// Save profile to the database

try {

    $stmt = $pdo->prepare("
        UPDATE users
        SET display_name = :display_name,
            bio = :bio,
            current_obsession = :current_obsession,
            interests = :interests,
            profile_colour = :profile_colour,
            avatar_pattern = :avatar_pattern
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        "display_name" => $displayName,
        "bio" => $bio,
        "current_obsession" => $currentObsession,
        "interests" => json_encode($interests),
        "profile_colour" => $profileColour,
        "avatar_pattern" => $avatarPattern,
        "user_id" => $_SESSION["user_id"]
    ]);

    $_SESSION["profile_success"] =
        "Your personal archive has been updated! ♡";

    header("Location: settings.php#about", true, 303);
    exit;

} catch (PDOException $e) {

    error_log("Profile update error: " . $e->getMessage());

    $_SESSION["profile_errors"] = [
        "We couldn't save your changes. Please try again."
    ];

    header("Location: settings.php#details", true, 303);
    exit;
}
