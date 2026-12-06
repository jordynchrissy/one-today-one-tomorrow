
<?php

require __DIR__ . "/includes/admin-auth.php";

header("Cache-Control: no-store");

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

date_default_timezone_set("America/Grenada");

// Retrieve submitted letters

$stmt = $pdo->query("
    SELECT message_id, name, email, message,
           reply_preference, status, created_at, reply_message, replied_at
    FROM contact_messages
    ORDER BY created_at DESC, message_id DESC
");

$letters = $stmt->fetchAll();

// Mailbox statistics

$totalLetters = count($letters);

$unreadLetters = count(array_filter(
    $letters,
    fn($letter) => $letter["status"] === "new"
));

$replyRequests = count(array_filter(
    $letters,
    fn($letter) =>
        $letter["reply_preference"] === "request_reply"
        && $letter["status"] !== "replied"
));

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Washed Ashore | OTOT</title>

    <link rel="stylesheet" href="css/style.css?v=48">

</head>

<body>

    <?php require __DIR__ . "/includes/header.php"; ?>

    <main class="washed-ashore">

        <!-- BEACH SCENE -->

        <section class="beach-scene">

            <div class="beach-ocean" aria-hidden="true">

                <div class="ocean-ripple ripple-one"></div>
                <div class="ocean-ripple ripple-two"></div>
                <div class="ocean-ripple ripple-three"></div>

            </div>

            <div class="beach-wet-sand" aria-hidden="true"></div>
            <div class="beach-foam foam-one" aria-hidden="true"></div>
            <div class="beach-foam foam-two" aria-hidden="true"></div>

            <!-- Beach decorations -->

            <div class="beach-shell shell-one" aria-hidden="true">🐚</div>
            <div class="beach-shell shell-two" aria-hidden="true">🐚</div>
            <div class="beach-starfish" aria-hidden="true">✶</div>
            <div class="beach-glass glass-one" aria-hidden="true"></div>
            <div class="beach-glass glass-two" aria-hidden="true"></div>

            <!-- Washed-up decorative bottle -->

            <div class="beach-hero-bottle" aria-hidden="true">

                <div class="washed-bottle">

                    <div class="washed-cork"></div>
                    <div class="washed-neck"></div>

                    <div class="washed-glass">

                        <div class="washed-reflection"></div>

                        <div class="washed-paper">
                            <span>♡</span>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Page introduction -->

            <div class="beach-intro">

                <p class="beach-eyebrow">
                    ✳ ONE TODAY, ONE TOMORROW
                </p>

                <h1>Washed <em>ashore.</em></h1>

                <p class="beach-subtitle">
                    Where the ocean leaves its letters.
                </p>

                <span class="beach-admin-label">
                    PRIVATE SHORELINE / ADMINISTRATOR ACCESS
                </span>

            </div>

        </section>

        <!-- SHORELINE STATISTICS -->

        <section class="beach-statistics"
                 aria-label="Correspondence statistics">

            <div class="beach-stat">

                <span class="beach-stat-number">
                    <?= str_pad($totalLetters, 2, "0", STR_PAD_LEFT) ?>
                </span>

                <span>Bottles collected</span>

            </div>

            <div class="beach-stat">

                <span class="beach-stat-number">
                    <?= str_pad($unreadLetters, 2, "0", STR_PAD_LEFT) ?>
                </span>

                <span>Unopened bottles</span>

            </div>

            <div class="beach-stat">

                <span class="beach-stat-number">
                    <?= str_pad($replyRequests, 2, "0", STR_PAD_LEFT) ?>
                </span>

                <span>Awaiting reply</span>

            </div>

        </section>

        <!-- BOTTLE COLLECTION -->

        <section class="beach-collection">

            <div class="collection-intro">

                <p class="beach-eyebrow">
                    THE SHORELINE COLLECTION / 01
                </p>

                <h2>Along the <em>shoreline.</em></h2>

                <p>
                    Correspondence carried here by the tides.
                </p>

            </div>

            <div class="beach-filters">
    <button type="button" class="beach-filter active" data-filter="all" aria-pressed="true">
        All bottles
    </button>

    <button type="button" class="beach-filter" data-filter="new" aria-pressed="false">
        Unopened
    </button>

    <button type="button" class="beach-filter" data-filter="read" aria-pressed="false">
        Opened
    </button>

    <button type="button" class="beach-filter" data-filter="awaiting" aria-pressed="false">
        Awaiting reply
    </button>

    <button type="button" class="beach-filter" data-filter="replied" aria-pressed="false">
        Replied
    </button>
</div>

<p id="beach-filter-empty" hidden>
    No bottles match this filter.
</p>

            <?php if (empty($letters)): ?>

                <div class="beach-empty">

                    <span aria-hidden="true">🐚</span>

                    <h3>The shore is quiet today.</h3>

                    <p>No bottles have washed ashore yet.</p>

                </div>

            <?php else: ?>

                <div class="beach-bottle-grid">

                    <?php foreach ($letters as $letter): ?>

                        <article
                            class="collected-bottle"
                            data-status="<?= htmlspecialchars($letter["status"]) ?>"
                            data-reply="<?= htmlspecialchars($letter["reply_preference"]) ?>">

                            <div class="collected-bottle-illustration"
                                 aria-hidden="true">

                                <div class="washed-bottle">

                                    <div class="washed-cork"></div>
                                    <div class="washed-neck"></div>

                                    <div class="washed-glass">

                                        <div class="washed-reflection"></div>

                                        <div class="washed-paper">
                                            <span>♡</span>
                                        </div>

                                    </div>

                                </div>

                            </div>

                            <span class="bottle-status">

                                <?php

                                $statusLabels = [
                                    "new" => "Unopened",
                                    "read" => "Opened",
                                    "replied" => "Replied"
                                ];

                                echo htmlspecialchars(
                                    $statusLabels[$letter["status"]]
                                    ?? "Unknown"
                                );

                                ?>

                            </span>

                            <h3 class="bottle-sender">

                                <?= htmlspecialchars(
                                    $letter["name"] ?: "Anonymous"
                                ) ?>

                            </h3>

                            <p class="bottle-arrival">

                                Washed ashore on
                                <?= date(
                                    "d M Y",
                                    strtotime($letter["created_at"])
                                ) ?>

                            </p>

                            <p class="bottle-reply-label">

                                <?= $letter["reply_preference"] === "request_reply"
                                    ? "♡ Response requested"
                                    : "No response requested" ?>

                            </p>

                            <!-- OPEN LETTER -->

                            <details class="bottle-letter-details">

                                <summary>Uncork bottle ↗</summary>

                                <div class="beach-letter-paper">

                                    <p class="beach-eyebrow">
                                        FROM ACROSS THE WAVES
                                    </p>

                                    <h3>Dear someone,</h3>

                                    <p class="beach-letter-message"><?= htmlspecialchars(
                                        $letter["message"]
                                    ) ?></p>

                                    <p class="beach-letter-signature">

                                        From,
                                        <?= htmlspecialchars(
                                            $letter["name"] ?: "Anonymous"
                                        ) ?>

                                    </p>

                                    <?php if (
                                        $letter["reply_preference"] === "request_reply"
                                        && !empty($letter["email"])
                                    ): ?>

                                        <div class="beach-reply-address">

                                            <strong>Reply address:</strong>

                                            <?= htmlspecialchars(
                                                $letter["email"]
                                            ) ?>

                                        </div>

                                    <?php endif; ?>

                                <?php if (
    $letter["reply_preference"] === "request_reply" &&
    !empty($letter["email"]) &&
    filter_var($letter["email"], FILTER_VALIDATE_EMAIL)
): ?>

    <a class="beach-email-btn"
       href="mailto:<?= htmlspecialchars(rawurlencode($letter["email"]), ENT_QUOTES, 'UTF-8') ?>?subject=<?= rawurlencode('A reply from One Today, One Tomorrow') ?>">
        ♡ Reply via email
    </a>

<?php endif; ?>

                                    <?php if ($letter["status"] === "new"): ?>

                                        <form action="manage-letter.php"
                                              method="POST"
                                              class="beach-letter-actions">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                                            <input type="hidden"
                                                   name="message_id"
                                                   value="<?= (int) $letter["message_id"] ?>">

                                            <button type="submit"
                                                    name="action"
                                                    value="read"
                                                    class="beach-action-btn">

                                                ✓ Mark as opened

                                            </button>

                                        </form>

                                    <?php endif; ?>

                                </div>

                            </details>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

        <div class="beach-signoff">

            <span aria-hidden="true">🐚</span>

            <p>
                Collected with care,<br>
                from one shore to another. ♡
            </p>

        </div>

    </main>

    <script src="js/script.js"></script>

</body>

</html>
