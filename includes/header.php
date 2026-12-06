<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION["user_id"]);

if ($isLoggedIn && empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$currentPage = basename($_SERVER["SCRIPT_NAME"]);

$navigation = [
    ["index.php", "Home", "☀", "pink"],
    ["journal.php", "Journal", "✎", "yellow"],
    ["insights.php", "Insights", "✿", "teal"],
    ["quiet-corner.php", "Quiet Corner", "☁︎", "lavender"],
    ["contact.php", "Message in a Bottle", "✉", "coral"],
    ["settings.php", "My Space", "✴︎", "peach"]
];

$relatedPages = [
    "edit-journal.php" => "journal.php",
    "read-letter.php" => "quiet-corner.php",
    "admin-mailbox.php" => "settings.php"
];

$currentPage = $relatedPages[$currentPage] ?? $currentPage;
?>

<aside class="otot-index-nav" id="otot-index-nav">

    <!-- Brand -->
    <a href="index.php" class="index-brand" aria-label="OTOT home">
        otot<span>✿</span>
    </a>

    <!-- Collapse and expand button -->
    <button
        type="button"
        class="index-toggle"
        id="index-toggle"
        aria-label="Collapse navigation"
        aria-expanded="true"
        aria-controls="index-links">
        <span id="index-arrow">‹</span>
    </button>

    <!-- Main navigation -->
    <nav class="index-links" id="index-links"
         aria-label="Main navigation">

        <?php foreach ($navigation as $item): ?>

            <?php $active = $currentPage === $item[0]; ?>

            <a href="<?= $item[0] ?>"
               class="index-tab index-<?= $item[3] ?> <?= $active ? 'index-active' : '' ?>"
               title="<?= htmlspecialchars($item[1]) ?>"
               aria-label="<?= htmlspecialchars($item[1]) ?>"
               <?= $active ? 'aria-current="page"' : '' ?>>

                <span class="index-icon" aria-hidden="true">
                    <?= $item[2] ?>
                </span>

                <span class="index-label">
                    <?= htmlspecialchars($item[1]) ?>
                </span>

            </a>

        <?php endforeach; ?>

    </nav>

    <!-- Account navigation -->
    <div class="index-account">

        <?php if ($isLoggedIn): ?>

            <form action="logout.php" method="POST">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>">

                <button type="submit"
                        class="index-account-link"
                        title="Log out"
                        aria-label="Log out">

                    <span class="index-icon" aria-hidden="true">↪</span>
                    <span class="index-label">Log out</span>

                </button>

            </form>

        <?php else: ?>

            <a href="login.php"
               class="index-account-link"
               title="Log in"
               aria-label="Log in">

                <span class="index-icon" aria-hidden="true">♡</span>
                <span class="index-label">Log in</span>

            </a>

            <a href="register.php"
               class="index-account-link"
               title="Sign up"
               aria-label="Sign up">

                <span class="index-icon" aria-hidden="true">✧</span>
                <span class="index-label">Sign up</span>

            </a>

        <?php endif; ?>

    </div>

    <div class="index-signature">
        <span class="index-label">One today,<br>one tomorrow.</span>
        <span aria-hidden="true">❦</span>
    </div>

</aside>

<script src="js/navigation.js?v=1" defer></script>