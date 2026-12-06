<?php
// ========================================
// OTOT JOURNAL — EDIT MEMORIES
// ========================================

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

date_default_timezone_set("America/Grenada");
header("Cache-Control: no-store");

$errors = [];

$entryId = filter_input(
    INPUT_GET,
    "id",
    FILTER_VALIDATE_INT
);

if (!$entryId || $entryId < 1) {
    header("Location: journal.php#saved-entries");
    exit;
}

// Retrieve the user's journal entry

$stmt = $pdo->prepare(
    "SELECT * FROM journal_entries
     WHERE entry_id = :entry_id
     AND user_id = :user_id"
);

$stmt->execute([
    ":entry_id" => $entryId,
    ":user_id" => $_SESSION["user_id"]
]);

$entry = $stmt->fetch();

if (!$entry) {
    http_response_code(404);
    exit("This memory could not be found.");
}

$title = $entry["title"];
$content = $entry["content"];
$mood = $entry["mood"] ?? "";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// ========================================
// UPDATE JOURNAL ENTRY
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (
        !is_string($token) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        http_response_code(403);
        exit("Invalid form request.");
    }

    $title = is_string($_POST["title"] ?? null)
        ? trim($_POST["title"]) : "";

    $content = is_string($_POST["content"] ?? null)
        ? trim($_POST["content"]) : "";

    $mood = is_string($_POST["mood"] ?? null)
        ? trim($_POST["mood"]) : "";

    $allowedMoods = [
        "happy",
        "good",
        "okay",
        "sad",
        "tired"
    ];

    if ($title === "" || $content === "") {
        $errors[] = "Please complete your journal entry.";
    }

    if (mb_strlen($title) > 150) {
        $errors[] = "Your title is too long.";
    }

    if (
        $mood !== "" &&
        !in_array($mood, $allowedMoods, true)
    ) {
        $errors[] = "Please select a valid mood.";
    }

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare(
                "UPDATE journal_entries
                 SET title = :title,
                     content = :content,
                     mood = :mood
                 WHERE entry_id = :entry_id
                 AND user_id = :user_id"
            );

            $stmt->execute([
                ":title" => $title,
                ":content" => $content,
                ":mood" => $mood !== "" ? $mood : null,
                ":entry_id" => $entryId,
                ":user_id" => $_SESSION["user_id"]
            ]);

            $_SESSION["journal_success"] =
                "Your memory has been updated! ♡";

            header(
                "Location: journal.php#memory-" . $entryId,
                true,
                303
            );

            exit;

        } catch (PDOException $e) {

            error_log(
                "Journal update error: " . $e->getMessage()
            );

            $errors[] = "Couldn't update your entry.";

        }
    }
}

$moodOptions = [
    "happy" => "☀️ Happy",
    "good" => "🌷 Good",
    "okay" => "☁️ Okay",
    "sad" => "🌧️ Sad",
    "tired" => "🌙 Tired",
    "" => "♡ Unlabelled"
];

function memoryEscape($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Revisit a Memory | OTOT</title>

    <link rel="stylesheet" href="css/style.css?v=57">

</head>

<body>

<?php require __DIR__ . "/includes/header.php"; ?>

<main class="memory-keeper keeper-edit-page">

    <!-- EDIT JOURNAL HERO -->

    <section class="keeper-hero">

        <div>

            <p class="keeper-eyebrow">
                ✎ REVISITING YESTERDAY
            </p>

            <h1>Between the lines.</h1>

            <p>
                Sometimes we find better words for yesterday.
                That's okay, too. ♡
            </p>

        </div>

        <div class="keeper-cover" aria-hidden="true">

            <span>My days</span>

            <strong>✎</strong>

            <small>REVISITED &amp; REMEMBERED</small>

        </div>

    </section>

    <!-- BACK TO ARCHIVE -->

    <a href="journal.php#saved-entries"
       class="keeper-back-link">

        ← Back to past chapters

    </a>

    <!-- ERROR MESSAGES -->

    <?php if (!empty($errors)): ?>

        <div class="journal-message journal-error"
             role="alert">

            <?php foreach ($errors as $error): ?>

                <p><?= memoryEscape($error) ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <section class="keeper-edit-layout">

        <!-- LEFT COLUMN -->

        <aside class="keeper-edit-aside">

            <div class="keeper-stationery">

                <p class="keeper-eyebrow">
                    FROM THE ARCHIVE
                </p>

                <h2>A page from yesterday.</h2>

                <div class="keeper-edit-date">

                    <span>ORIGINALLY WRITTEN</span>

                    <strong>
                        <?= date(
                            "F j",
                            strtotime($entry["created_at"])
                        ) ?>
                    </strong>

                    <span>
                        <?= date(
                            "Y",
                            strtotime($entry["created_at"])
                        ) ?>
                    </span>

                </div>

                <p>
                    <?= date(
                        "l",
                        strtotime($entry["created_at"])
                    ) ?>
                </p>

            </div>

            <div class="keeper-prompt">

                <p class="keeper-eyebrow">
                    A GENTLE REMINDER
                </p>

                <p class="keeper-edit-reminder">
                    Your story belongs to you.
                    You can revisit it whenever you wish.
                </p>

                <span>With care, OTOT ♡</span>

            </div>

        </aside>

        <!-- EDIT NOTEBOOK -->

        <form
            class="keeper-notebook"
            id="keeper-notebook"
            data-paper="vanilla"
            action="edit-journal.php?id=<?= (int) $entryId ?>"
            method="POST"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= memoryEscape($_SESSION["csrf_token"]) ?>"
            >

            <div class="keeper-notebook-top">

                <div>

                    <p class="keeper-eyebrow">
                        A PAGE REVISITED...
                    </p>

                    <p>
                        <?= date(
                            "l, F j, Y",
                            strtotime($entry["created_at"])
                        ) ?>
                    </p>

                </div>

                <span id="keeper-page-sticker"
                      aria-hidden="true">
                    🎀
                </span>

            </div>

            <!-- TITLE -->

            <label for="journal-title">
                Give this memory a title
            </label>

            <input
                type="text"
                id="journal-title"
                name="title"
                maxlength="150"
                value="<?= memoryEscape($title) ?>"
                required
            >

            <!-- MOOD -->

            <fieldset class="keeper-moods">

                <legend>How did you feel?</legend>

                <div>

                    <?php foreach ($moodOptions as $value => $label): ?>

                        <label>

                            <input
                                type="radio"
                                name="mood"
                                value="<?= memoryEscape($value) ?>"
                                <?= $mood === $value
                                    ? "checked" : "" ?>
                            >

                            <span>
                                <?= memoryEscape($label) ?>
                            </span>

                        </label>

                    <?php endforeach; ?>

                </div>

            </fieldset>

            <!-- CONTENT -->

            <label for="journal-content">
                Revisit your words
            </label>

            <textarea
                id="journal-content"
                name="content"
                rows="12"
                required
            ><?= memoryEscape($content) ?></textarea>

            <!-- FORM ACTIONS -->

            <div class="keeper-notebook-bottom">

                <span id="keeper-word-count">
                    0 words
                </span>

                <div class="keeper-edit-actions">

                    <a href="journal.php#memory-<?= (int) $entryId ?>"
                       class="keeper-cancel-btn">

                        Cancel

                    </a>

                    <button type="submit">

                        Save my changes ♡

                    </button>

                </div>

            </div>

        </form>

    </section>

</main>

<?php require __DIR__ . "/includes/footer.php"; ?>

<script src="js/script.js?v=54" defer></script>

<script src="js/edit-memory.js?v=1" defer></script>

</body>

</html>