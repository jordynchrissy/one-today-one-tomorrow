
<?php

session_start();

header("Content-Type: application/json");
header("Cache-Control: no-store");

// Ensure the user is logged in
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Please log in first."
    ]);
    exit;
}

require_once __DIR__ . "/includes/db.php";

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false]);
    exit;
}

// Verify the security token
$csrfToken = $_POST["csrf_token"] ?? "";

if (
    !is_string($csrfToken) ||
    empty($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $csrfToken)
) {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Invalid security token."
    ]);
    exit;
}

// Receive the bingo card and completed squares
$tasksInput = $_POST["card_tasks"] ?? "";
$squaresInput = $_POST["completed_squares"] ?? "";

$cardTasks = is_string($tasksInput)
    ? json_decode($tasksInput, true)
    : null;

$completedSquares = is_string($squaresInput)
    ? json_decode($squaresInput, true)
    : null;

// Validate the card
if (
    !is_array($cardTasks) ||
    !array_is_list($cardTasks) ||
    count($cardTasks) !== 25 ||
    !is_array($completedSquares) ||
    !array_is_list($completedSquares)
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid bingo card."
    ]);
    exit;
}

// Validate each activity
foreach ($cardTasks as $task) {
    if (
        !is_string($task) ||
        trim($task) === "" ||
        mb_strlen($task) > 150
    ) {
        http_response_code(400);
        echo json_encode(["success" => false]);
        exit;
    }
}

// Preserve the centre free space
$cardTasks[12] = "FREE SPACE ♡";

// Prevent duplicate activities
if (count(array_unique($cardTasks)) !== 25) {
    http_response_code(400);
    echo json_encode(["success" => false]);
    exit;
}

// Validate completed square numbers
foreach ($completedSquares as $square) {
    if (!is_int($square) || $square < 0 || $square > 24) {
        http_response_code(400);
        echo json_encode(["success" => false]);
        exit;
    }
}

// Keep the free space completed
$completedSquares[] = 12;

$completedSquares = array_values(
    array_unique($completedSquares)
);

sort($completedSquares);

// Convert arrays into JSON
$tasksJson = json_encode(
    $cardTasks,
    JSON_UNESCAPED_UNICODE
);

$squaresJson = json_encode($completedSquares);

try {

    // Create or update the user's bingo card
    $stmt = $pdo->prepare("
        INSERT INTO bingo_progress
            (user_id, card_tasks, completed_squares)
        VALUES
            (:user_id, :card_tasks, :completed_squares)
        ON DUPLICATE KEY UPDATE
            card_tasks = :updated_tasks,
            completed_squares = :updated_squares
    ");

    $stmt->execute([
        "user_id" => $_SESSION["user_id"],
        "card_tasks" => $tasksJson,
        "completed_squares" => $squaresJson,
        "updated_tasks" => $tasksJson,
        "updated_squares" => $squaresJson
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Your little joys have been saved!"
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to save your bingo card."
    ]);

}
