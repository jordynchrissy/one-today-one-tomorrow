<?php
// ========================================
// OTOT — MEMORY KEEPER
// ========================================

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

date_default_timezone_set("America/Grenada");
header("Cache-Control: no-store");

$errors = [];
$success = $_SESSION["journal_success"] ?? "";

unset($_SESSION["journal_success"]);

$title = "";
$content = "";
$mood = "";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// ========================================
// SAVE JOURNAL ENTRIES
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (
        !is_string($token) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        http_response_code(403);
        exit("Invalid form request. Please refresh the page.");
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
        $errors[] = "Please enter a title and journal entry.";
    }

    if (mb_strlen($title) > 150) {
        $errors[] = "Your title must be 150 characters or fewer.";
    }

    if ($mood !== "" && !in_array($mood, $allowedMoods, true)) {
        $errors[] = "Please select a valid mood.";
    }

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO journal_entries
                 (user_id, title, content, mood)
                 VALUES
                 (:user_id, :title, :content, :mood)"
            );

            $stmt->execute([
                ":user_id" => $_SESSION["user_id"],
                ":title" => $title,
                ":content" => $content,
                ":mood" => $mood !== "" ? $mood : null
            ]);

            $_SESSION["journal_success"] =
                "Your journal entry has been saved! ♡";

            header("Location: journal.php#write-entry", true, 303);
            exit;

        } catch (PDOException $e) {

            error_log("Journal save error: " . $e->getMessage());

            $errors[] = "Couldn't save your entry. Please try again.";

        }
    }
}

// ========================================
// RETRIEVE SAVED MEMORIES
// ========================================

$entries = [];

try {

    $stmt = $pdo->prepare(
        "SELECT entry_id, title, content, mood,
                created_at, updated_at
         FROM journal_entries
         WHERE user_id = :user_id
         ORDER BY created_at DESC, entry_id DESC"
    );

    $stmt->execute([
        ":user_id" => $_SESSION["user_id"]
    ]);

    $entries = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log("Journal retrieval error: " . $e->getMessage());

    $errors[] = "Couldn't load your journal entries.";

}

// Mood labels

$moods = [
    "happy" => "☀️ Happy",
    "good" => "🌷 Good",
    "okay" => "☁️ Okay",
    "sad" => "🌧️ Sad",
    "tired" => "🌙 Tired"
];

// Group journal entries by month

$chapters = [];

foreach ($entries as $entry) {

    $month = date(
        "F Y",
        strtotime($entry["created_at"])
    );

    $chapters[$month][] = $entry;

}

// Safely display user information

function memoryEscape($value) {

    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Between the Pages | OTOT</title>

    <link rel="stylesheet" href="css/style.css?v=58">

</head>

<body>

<?php require __DIR__ . "/includes/header.php"; ?>

<main class="memory-keeper">

    <!-- ========================================
         MEMORY KEEPER HERO
    ======================================== -->

    <section class="keeper-hero">

        <div>

            <p class="keeper-eyebrow">
                ✿ THE MEMORY KEEPER
            </p>

            <h1>Between the pages.</h1>

            <p>
                A collection of days, feelings
                and everything in between.
            </p>

        </div>

        <div class="keeper-cover" aria-hidden="true">

            <span>My days</span>

            <strong>♡</strong>

            <small>TODAY &amp; ALWAYS</small>

        </div>

    </section>

    <!-- ========================================
         JOURNAL TABS
    ======================================== -->

    <nav class="keeper-tabs" aria-label="Journal sections">

        <a href="#write-entry" data-keeper-tab="write">
            ✎ Dear diary
        </a>

        <a href="#saved-entries" data-keeper-tab="archive">
            ❦ Past chapters
        </a>

    </nav>

    <!-- Success message -->

    <?php if ($success): ?>

        <div class="journal-message journal-success"
             role="status">

            <?= memoryEscape($success) ?>

        </div>

    <?php endif; ?>

    <!-- Error messages -->

    <?php if ($errors): ?>

        <div class="journal-message journal-error"
             role="alert">

            <?php foreach ($errors as $error): ?>

                <p><?= memoryEscape($error) ?></p>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <!-- ========================================
         DEAR DIARY — WRITING INTERFACE
    ======================================== -->

    <section id="write-entry"
             class="keeper-writing"
             data-keeper-panel="write">

        <!-- LEFT COLUMN — STATIONERY -->

        <aside class="keeper-tools">

            <div class="keeper-stationery">

                <h2>Stationery</h2>

                <p>Choose your paper.</p>

                <div class="keeper-swatches">

                    <?php

                    $papers = [
                        "vanilla" => "Vanilla",
                        "blush" => "Blush",
                        "sage" => "Sage",
                        "lilac" => "Lilac"
                    ];

                    ?>

                    <?php foreach ($papers as $key => $label): ?>

                        <button
                            type="button"
                            data-paper="<?= $key ?>"
                            aria-pressed="<?= $key === 'vanilla'
                                ? 'true' : 'false' ?>"
                        >

                            <?= $label ?>

                        </button>

                    <?php endforeach; ?>

                </div>

                <h3>Decorate your page</h3>

                <div class="keeper-stickers">

                    <?php foreach (
                        ["♡", "🌷", "🎀", "🌙", "✧", "🦋"]
                        as $sticker
                    ): ?>

                        <button
                            type="button"
                            data-sticker="<?= $sticker ?>"
                            aria-pressed="<?= $sticker === '♡'
                                ? 'true' : 'false' ?>"
                            aria-label="Choose <?= $sticker ?> sticker"
                        >

                            <?= $sticker ?>

                        </button>

                    <?php endforeach; ?>

                </div>

            </div>

            <!-- Writing prompt -->

            <div class="keeper-prompt">

                <p class="keeper-eyebrow">
                    WRITING PROMPT
                </p>

                <p id="keeper-prompt-text">
                    What made today memorable?
                </p>

                <button type="button" id="keeper-shuffle">
                    Shuffle prompt ↻
                </button>

            </div>

        </aside>

        <!-- CENTRE COLUMN — SPIRAL NOTEBOOK -->

        <form
            class="keeper-notebook"
            id="keeper-notebook"
            data-paper="vanilla"
            method="POST"
            action="journal.php#write-entry"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= memoryEscape($_SESSION['csrf_token']) ?>"
            >

            <div class="keeper-notebook-top">

                <div>

                    <p class="keeper-eyebrow">
                        DEAR DIARY...
                    </p>

                    <p><?= date('l, F j, Y') ?></p>

                </div>

                <span id="keeper-page-sticker"
                      aria-hidden="true">
                    ♡
                </span>

            </div>

            <!-- Journal title -->

            <label for="journal-title">
                Give today a title
            </label>

            <input
                type="text"
                id="journal-title"
                name="title"
                maxlength="150"
                required
                placeholder="A chapter of my life..."
                value="<?= memoryEscape($title) ?>"
            >

            <!-- Mood selection -->

            <fieldset class="keeper-moods">

                <legend>How are you feeling?</legend>

                <div>

                    <?php foreach ($moods as $value => $label): ?>

                        <label>

                            <input
                                type="radio"
                                name="mood"
                                value="<?= $value ?>"
                                <?= $mood === $value
                                    ? 'checked' : '' ?>
                            >

                            <span><?= $label ?></span>

                        </label>

                    <?php endforeach; ?>

                </div>

            </fieldset>

            <!-- Journal content -->

            <label for="journal-content">
                What's on your mind?
            </label>

            <textarea
                id="journal-content"
                name="content"
                rows="12"
                required
                placeholder="Dear today..."
            ><?= memoryEscape($content) ?></textarea>

            <!-- Notebook bottom -->

            <div class="keeper-notebook-bottom">

                <span id="keeper-word-count">
                    0 words
                </span>

                <button type="submit">
                    Save this memory ♡
                </button>

            </div>

        </form>

        <!-- RIGHT COLUMN — RECENT MEMORIES -->

        <aside class="keeper-recent">

            <p class="keeper-eyebrow">
                FROM THE ARCHIVE
            </p>

            <h2>Recent memories</h2>

            <?php if (!$entries): ?>

                <p>Your story starts here.</p>

            <?php endif; ?>

            <?php foreach (
                array_slice($entries, 0, 3) as $entry
            ): ?>

                <a href="#memory-<?= (int) $entry['entry_id'] ?>"
                   data-memory-link>

                    <small>

                        <?= date(
                            'M j, Y',
                            strtotime($entry['created_at'])
                        ) ?>

                    </small>

                    <strong>
                        <?= memoryEscape($entry['title']) ?>
                    </strong>

                    <span>
                        <?= $moods[$entry['mood'] ?? ''] ?? '♡' ?>
                    </span>

                </a>

            <?php endforeach; ?>

            <a href="#saved-entries" data-keeper-tab="archive">
                All past chapters ↗
            </a>

        </aside>

    </section>

    <!-- ========================================
         PAST CHAPTERS — JOURNAL ARCHIVE
    ======================================== -->

    <section
        class="keeper-archive"
        id="saved-entries"
        data-keeper-panel="archive"
    >

        <p class="keeper-eyebrow">
            ❦ THE DAYS WE KEEP
        </p>

        <h2>Past chapters.</h2>

        <p><?= count($entries) ?> memories collected</p>

        <!-- Empty archive -->

        <?php if (!$entries): ?>

            <p>Your saved entries will appear here.</p>

            <a href="#write-entry" data-keeper-tab="write">
                Write your first memory ↗
            </a>

        <?php endif; ?>

        <!-- Monthly chapters -->

        <?php foreach ($chapters as $month => $memories): ?>

            <section class="keeper-month">

                <h3><?= memoryEscape($month) ?></h3>

                <div class="keeper-archive-grid">

                    <?php foreach ($memories as $entry): ?>

                        <?php

                        $entryMood = isset(
                            $moods[$entry['mood'] ?? '']
                        ) ? $entry['mood'] : 'neutral';

                        ?>

                        <article
                            id="memory-<?= (int) $entry['entry_id'] ?>"
                            class="keeper-memory mood-<?= $entryMood ?>"
                        >

                            <div class="keeper-memory-top">

                                <span>

                                    <?= date(
                                        'F j, Y',
                                        strtotime($entry['created_at'])
                                    ) ?>

                                </span>

                                <span>

                                    <?= $moods[$entryMood]
                                        ?? '♡ Unlabelled' ?>

                                </span>

                            </div>

                            <h4>
                                <?= memoryEscape($entry['title']) ?>
                            </h4>

                            <!-- Unfold journal entry -->

                            <details>

                                <summary>
                                    Unfold this memory ↗
                                </summary>

                                <p>

                                    <?= nl2br(
                                        memoryEscape($entry['content'])
                                    ) ?>

                                </p>

                            </details>

                            <!-- Edit and delete -->

                            <div class="keeper-memory-actions">

                                <a href="edit-journal.php?id=<?= (int) $entry['entry_id'] ?>">
                                    ✎ Edit
                                </a>

                                <form
                                    action="delete-journal.php"
                                    method="POST"
                                    class="keeper-delete-form"
                                >

                                    <input
                                        type="hidden"
                                        name="entry_id"
                                        value="<?= (int) $entry['entry_id'] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= memoryEscape($_SESSION['csrf_token']) ?>"
                                    >

                                    <button type="submit">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

        <?php endforeach; ?>

    </section>

<!-- DELETE MEMORY CONFIRMATION -->

<dialog id="delete-memory-modal" class="keeper-delete-modal">

    <div class="keeper-delete-decoration">
        ♡
    </div>

    <p class="keeper-eyebrow">
        CLOSING A CHAPTER
    </p>

    <h2>Let this memory go?</h2>

    <p>
        This journal entry will be permanently deleted.
        You won't be able to recover it.
    </p>

    <div class="keeper-delete-actions">

        <button type="button" id="cancel-memory-delete">
            Keep this memory
        </button>

        <button type="button" id="confirm-memory-delete">
            Delete memory
        </button>

    </div>

</dialog>

</main>


<script src="js/script.js?v=54" defer></script>
<script src="js/memory-keeper.js?v=1" defer></script>

</body>

</html>