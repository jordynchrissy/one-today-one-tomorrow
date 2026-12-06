<?php
require_once __DIR__ . "/includes/auth.php";

require_once __DIR__ . "/includes/db.php";

date_default_timezone_set("America/Grenada");

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}


// Retrieve letter success message
$letterSuccess = $_SESSION["letter_success"] ?? "";

unset($_SESSION["letter_success"]);

// Get today's date
$today = date("Y-m-d");

// Retrieve the user's letters
$stmt = $pdo->prepare("
    SELECT letter_id, title, unlock_date, created_at
    FROM future_letters
    WHERE user_id = :user_id
    ORDER BY unlock_date ASC, letter_id DESC
");

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$futureLetters = $stmt->fetchAll();


// Retrieve the user's saved bingo card

$stmt = $pdo->prepare("
    SELECT card_tasks, completed_squares
    FROM bingo_progress
    WHERE user_id = :user_id
");

$stmt->execute([
    "user_id" => $_SESSION["user_id"]
]);

$savedBingo = $stmt->fetch();

$savedBingoTasks = [];
$savedBingoSquares = [12];

if ($savedBingo) {

    $savedBingoTasks =
        json_decode($savedBingo["card_tasks"] ?? "[]", true) ?? [];

    $savedBingoSquares =
        json_decode($savedBingo["completed_squares"], true) ?? [12];

}



?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quiet Corner | One Today, One Tomorrow</title>

    <link rel="stylesheet" href="css/style.css?v=21">
</head>

<?php require __DIR__ . "/includes/header.php"; ?>

<main class="quiet-desk">

    <!-- SCRAPBOOK INTRODUCTION -->

    <section class="desk-intro">

        <span class="desk-sparkle sparkle-left">✦</span>
        <span class="desk-sparkle sparkle-right">✧</span>

        <p class="desk-eyebrow">
            A LITTLE ESCAPE FROM THE WORLD
        </p>

        <h1>The quiet <em>corner.</em></h1>

        <p class="desk-subtitle">
            Make yourself at home. ♡
        </p>

        <div class="desk-decoration">
            ─── ♡ ───
        </div>

    </section>

    <!-- SCRAPBOOK WORKSPACE -->

    <div class="scrapbook-desk">

        <!-- Letters to Tomorrow -->


<section class="desk-letter" id="letters">


<?php if (!empty($letterSuccess)): ?>

    <div class="letter-success" role="status">
        <?= htmlspecialchars($letterSuccess) ?>
    </div>

<?php endif; ?>


    <div class="letter-tape" aria-hidden="true"></div>

    <p class="scrapbook-label">
        01 / SPECIAL DELIVERY
    </p>

    <h2>Letters to <em>tomorrow.</em></h2>

    <p class="letter-greeting">
        Dear future me...
    </p>

    <!-- Decorative envelope -->

    <div class="letter-envelope" aria-hidden="true">

        <div class="envelope-back"></div>
        <div class="envelope-pocket"></div>
        <div class="envelope-flap"></div>

        <span class="envelope-heart">♥</span>

    </div>

    <p class="letter-description">
        A little piece of today, waiting for you
        somewhere in tomorrow.
    </p>

    <button type="button" class="letter-open-btn"
    id="open-letter-btn"
    onclick="document.getElementById('letter-modal').showModal()">

    Write something for later ↗

</button>


<!-- LITTLE MAILBOX -->

<div class="little-mailbox">

    <p class="scrapbook-label">
        ✳ SPECIAL DELIVERIES
    </p>

    <h3>Your little mailbox.</h3>

    <p class="mailbox-description">
        Pieces of yesterday, waiting for tomorrow.
    </p>

    <?php if (empty($futureLetters)): ?>

        <div class="mailbox-empty">
            <span>📭</span>
            <p>Your mailbox is waiting for its first letter.</p>
        </div>

    <?php else: ?>

        <div class="mailbox-list">

            <?php foreach ($futureLetters as $letter): ?>

                <?php
                $isUnlocked = $letter["unlock_date"] <= $today;
                ?>

                <article class="mailbox-letter <?= $isUnlocked ? 'unlocked' : 'locked' ?>">

                    <div class="mini-envelope" aria-hidden="true">
                        <span>♥</span>
                    </div>

                    <div class="mailbox-letter-info">

                        <h4>
                            <?= htmlspecialchars($letter["title"]) ?>
                        </h4>

                        <p>
                            <?php if ($isUnlocked): ?>

                                Ready to read! ♡

                            <?php else: ?>

                                Opens on
                                <?= date("F j, Y", strtotime($letter["unlock_date"])) ?>

                            <?php endif; ?>
                        </p>

                    </div>

                    <?php if ($isUnlocked): ?>

                        <a class="read-letter-btn"
                            href="read-letter.php?id=<?= (int) $letter["letter_id"] ?>">
                            Open ↗
                        </a>

                    <?php else: ?>

                        <span class="letter-lock"
                            aria-label="Letter locked">
                            🔒
                        </span>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <p class="mailbox-note">
        Good things take a little time. ♡
    </p>

</div>


</section>


<!-- LETTER WRITING MODAL -->

<dialog class="letter-modal" id="letter-modal">

    <button type="button" class="letter-close-btn"
    id="close-letter-btn"
    aria-label="Close letter"
    onclick="document.getElementById('letter-modal').close()">

    &times;

</button>

    <p class="scrapbook-label">
        ✳ A SPECIAL DELIVERY
    </p>

    <h2>Dear future <em>me...</em></h2>

    <p class="letter-modal-intro">
        A little piece of today, sealed with love
        for tomorrow.
    </p>

    <form class="future-letter-form"
        id="future-letter-form"
        method="POST"
        action="save-letter.php">

        <input type="hidden" name="csrf_token"
    value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

        <label for="letter-title">
            Give your letter a title
        </label>

        <input type="text"
            id="letter-title"
            name="title"
            maxlength="150"
            placeholder="To the person I'm becoming..."
            required>

        <label for="letter-content">
            Your little letter
        </label>

        <textarea
            id="letter-content"
            name="content"
            rows="8"
            maxlength="10000"
            placeholder="Dear future me..."
            required></textarea>

        <label for="unlock-date">
            When should this letter find you?
        </label>

        <input type="date"
    id="unlock-date"
    name="unlock_date"
    min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
    required>

        <button type="submit"
            class="seal-letter-btn">
            Seal with love ♡
        </button>

        <p class="letter-modal-note">
            A little surprise for another day.
        </p>

    </form>

</dialog>



        
<!-- LITTLE JOYS BINGO -->


<section
    class="desk-bingo"
    id="bingo"
    data-saved-tasks="<?= htmlspecialchars(json_encode($savedBingoTasks), ENT_QUOTES, 'UTF-8') ?>"
    data-saved-squares="<?= htmlspecialchars(json_encode($savedBingoSquares), ENT_QUOTES, 'UTF-8') ?>"
    data-csrf-token="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8') ?>"
>


    <div class="bingo-tape" aria-hidden="true"></div>

    <p class="scrapbook-label">
        02 / THE BEAUTY IN THE ORDINARY
    </p>

    <div class="bingo-heading">

        <span class="bingo-sparkle" aria-hidden="true">✦</span>

        <p class="bingo-little-title">little joys</p>

        <h2 class="bingo-title">
            <span>B</span>
            <span>I</span>
            <span>N</span>
            <span>G</span>
            <span>O</span>
        </h2>

        <p class="bingo-edition">
            THE LITTLE THINGS EDITION
        </p>

    </div>

    <p class="bingo-description">
        Life isn't a checklist, but it can be a little game.
    </p>

    <?php
    $bingoTasks = [
        "Listen to a favourite song",
        "Watch the sunset",
        "Drink some water",
        "Doodle something",
        "Enjoy a favourite snack",
        "Notice something pretty",
        "Wear something colourful",
        "Read a few pages",
        "Take a little break",
        "Send a kind message",
        "Enjoy some fresh air",
        "Discover a new song",
        "FREE SPACE ♡",
        "Watch a comfort show",
        "Write a little note",
        "Take a cute photo",
        "Stretch gently",
        "Make something creative",
        "Enjoy a quiet moment",
        "Revisit a happy memory",
        "Notice the clouds",
        "Play a favourite game",
        "Learn something new",
        "Make a little playlist",
        "Do something just for fun"
    ];
    ?>

    <div class="bingo-grid">

        <?php foreach ($bingoTasks as $index => $task): ?>

            <button
                type="button"
                class="bingo-square <?= $index === 12 ? 'free-space completed' : '' ?>"
                data-square="<?= $index ?>"
                aria-pressed="<?= $index === 12 ? 'true' : 'false' ?>"
                <?= $index === 12 ? 'disabled' : '' ?>
            >

                <span class="bingo-stamp" aria-hidden="true">
                    <?= $index === 12 ? '♡' : '✓' ?>
                </span>

                <span class="bingo-task">
                    <?= htmlspecialchars($task) ?>
                </span>

            </button>

        <?php endforeach; ?>

    </div>

    <div class="bingo-progress-info">

        <span id="bingo-count">
            0 of 24 little joys
        </span>

        <span id="bingo-wins">
            0 BINGO!
        </span>

    </div>

    <div class="bingo-progress-track">
        <div class="bingo-progress-fill"
            id="bingo-progress-fill"></div>
    </div>

    <p class="bingo-celebration"
        id="bingo-celebration"
        role="status"
        hidden>
        ✦ BINGO! Here's to the little things! ✦
    </p>

    <button type="button"
        class="bingo-reset-btn"
        id="bingo-reset-btn">
        Start a fresh card ↻
    </button>

    <p class="bingo-note">
        No deadlines. No pressure. Just little moments of joy. ♡
    </p>

</section>


        
<!-- SOUND SANCTUARY -->

<section class="desk-sound" id="sound-sanctuary">

    <p class="scrapbook-label">
        03 / A LITTLE PEACE AND QUIET
    </p>

    <div class="sound-layout">

        <!-- Vintage record player -->

        <div class="record-player">

            <div class="turntable">

                <div class="vinyl-record" id="vinyl-record">

                    <div class="vinyl-label" id="vinyl-label">

                        <span>OTOT</span>

                        <div class="vinyl-hole"></div>

                        <small>VOL. 01</small>

                    </div>

                </div>

                <div class="tonearm" id="tonearm">
                    <div class="tonearm-needle"></div>
                </div>

                <div class="turntable-light" id="turntable-light"></div>

                <p class="turntable-caption">
                    SIDE A — SLOW DOWN
                </p>

            </div>

        </div>

        <!-- Sound controls -->

        <div class="sound-controls">

            <h2>Sound <em>sanctuary.</em></h2>

            <p class="sound-description">
                A little soundtrack for today.
            </p>

            <div class="now-playing">

                <span class="now-playing-label">
                    NOW SELECTED
                </span>

                <h3 id="sound-title">
                    🌧️ Rainy afternoons
                </h3>

                <p id="sound-description">
                    Gentle rainfall
                </p>

            </div>

            <div class="sound-buttons">

                <button type="button"
                        id="sound-prev"
                        aria-label="Previous sound">
                    ⏮
                </button>

                <button type="button"
                        id="sound-play"
                        class="sound-play-btn"
                        aria-label="Play sound">
                    ▶
                </button>

                <button type="button"
                        id="sound-next"
                        aria-label="Next sound">
                    ⏭
                </button>

            </div>

            <div class="sound-volume">

                <label for="sound-volume">
                    ♫ Volume
                </label>

                <input type="range"
                       id="sound-volume"
                       min="0"
                       max="100"
                       value="45">

            </div>

            <p id="sound-status" role="status"></p>

        </div>

    </div>

    <!-- Sound collection -->

    <div class="sound-collection">

        <p class="scrapbook-label">
            THE LITTLE SOUND COLLECTION
        </p>

        <button type="button"
                class="sound-track active"
                data-track="0"
                aria-pressed="true">

            <span class="track-number">01</span>
            <span class="track-emoji">🌧️</span>

            <span class="track-info">
                <strong>Rainy afternoons</strong>
                <small>Gentle rainfall</small>
            </span>

            <span class="track-icon">▶</span>

        </button>

        <button type="button"
                class="sound-track"
                data-track="1"
                aria-pressed="false">

            <span class="track-number">02</span>
            <span class="track-emoji">🌊</span>

            <span class="track-info">
                <strong>Somewhere by the sea</strong>
                <small>Soft ocean waves</small>
            </span>

            <span class="track-icon">▶</span>

        </button>

        <button type="button"
                class="sound-track"
                data-track="2"
                aria-pressed="false">

            <span class="track-number">03</span>
            <span class="track-emoji">🌿</span>

            <span class="track-info">
                <strong>Between the trees</strong>
                <small>Forest ambience</small>
            </span>

            <span class="track-icon">▶</span>

        </button>

        <button type="button"
                class="sound-track"
                data-track="3"
                aria-pressed="false">

            <span class="track-number">04</span>
            <span class="track-emoji">🕯️</span>

            <span class="track-info">
                <strong>A little warmth</strong>
                <small>Crackling fireplace</small>
            </span>

            <span class="track-icon">▶</span>

        </button>

        <button type="button"
                class="sound-track"
                data-track="4"
                aria-pressed="false">

            <span class="track-number">05</span>
            <span class="track-emoji">🌙</span>

            <span class="track-info">
                <strong>When the world sleeps</strong>
                <small>Night ambience</small>
            </span>

            <span class="track-icon">▶</span>

        </button>

    </div>

    <audio id="sanctuary-audio" loop preload="none"></audio>

    <p class="sound-signoff">
        The world can wait a little while. ♡
    </p>

</section>


        
<!-- THE PERMISSION SLIP -->

<section class="desk-permission" id="permission-slip">

    <p class="scrapbook-label">
        04 / A LITTLE KINDNESS FOR YOURSELF
    </p>

    <h2>The permission <em>slip.</em></h2>

    <p class="permission-description">
        For the things you sometimes forget
        you're allowed to do.
    </p>

    <!-- Ticket dispenser -->

    <div class="permission-dispenser">

        <div class="dispenser-slot"></div>

        <!-- The little ticket -->

        <div class="permission-ticket" id="permission-ticket">

            <div class="ticket-header">

                <span>OTOT • ADMIT ONE</span>

                <span id="ticket-number">№ 001</span>

            </div>

            <div class="ticket-body">

                <p class="ticket-intro">
                    YOU HAVE OFFICIAL PERMISSION TO
                </p>

                <h3 id="permission-message" aria-live="polite">
                    Have an ordinary day without
                    feeling guilty about it.
                </h3>

                <p class="ticket-reassurance">
                    No explanation necessary. ♡
                </p>

            </div>

            <div class="ticket-perforation"></div>

            <div class="ticket-footer">

                <span>VALID TODAY, TOMORROW & ALWAYS</span>

                <div class="ticket-barcode"
                     aria-hidden="true"></div>

                <small>ONE TODAY, ONE TOMORROW</small>

            </div>

        </div>

    </div>

    <!-- Dispense a new ticket -->

    <button type="button"
            class="permission-btn"
            id="permission-btn">

        Dispense a little kindness ↻

    </button>

    <p class="permission-signoff">
        A little reminder, just for you. ♡
    </p>

</section>


        
<!-- DOODLE CORNER -->

<section class="desk-doodle" id="doodle-corner">

    <p class="scrapbook-label">
        05 / MAKE A LITTLE MESS
    </p>

    <h2>Doodle <em>corner.</em></h2>

    <p class="doodle-description">
        Not everything you create has to be a masterpiece.
    </p>

    <!-- Little spiral-bound sketchbook -->

    <div class="doodle-sketchbook">

        <div class="sketchbook-binding" aria-hidden="true">

            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>

        </div>

        <div class="sketchbook-paper">

            <canvas
                id="doodle-canvas"
                width="1000"
                height="650"
                aria-label="Freehand drawing canvas">

                Your browser does not support the drawing canvas.

            </canvas>

        </div>

        <p class="sketchbook-caption">
            OTOT SKETCHBOOK — VOL. 01
        </p>

    </div>

    <!-- Colour palette -->

    <div class="doodle-palette">

        <p class="scrapbook-label">
            PICK A LITTLE COLOUR
        </p>

        <div class="doodle-colours">

            <button type="button"
                    class="doodle-colour active"
                    data-colour="#543044"
                    style="--swatch: #543044"
                    aria-label="Plum"
                    aria-pressed="true">
            </button>

            <button type="button"
                    class="doodle-colour"
                    data-colour="#ee3294"
                    style="--swatch: #ee3294"
                    aria-label="Pink"
                    aria-pressed="false">
            </button>

            <button type="button"
                    class="doodle-colour"
                    data-colour="#f58a18"
                    style="--swatch: #f58a18"
                    aria-label="Orange"
                    aria-pressed="false">
            </button>

            <button type="button"
                    class="doodle-colour"
                    data-colour="#50bdb4"
                    style="--swatch: #50bdb4"
                    aria-label="Teal"
                    aria-pressed="false">
            </button>

            <button type="button"
                    class="doodle-colour"
                    data-colour="#f6ce7a"
                    style="--swatch: #f6ce7a"
                    aria-label="Butter yellow"
                    aria-pressed="false">
            </button>

            <button type="button"
                    class="doodle-colour"
                    data-colour="#b3a0d5"
                    style="--swatch: #b3a0d5"
                    aria-label="Lavender"
                    aria-pressed="false">
            </button>

            <button type="button"
                    class="doodle-colour"
                    data-colour="#9cb884"
                    style="--swatch: #9cb884"
                    aria-label="Sage green"
                    aria-pressed="false">
            </button>

            <button type="button"
                    class="doodle-colour"
                    data-colour="#88add8"
                    style="--swatch: #88add8"
                    aria-label="Powder blue"
                    aria-pressed="false">
            </button>

            <button type="button"
                    class="doodle-colour"
                    data-colour="#e99dbd"
                    style="--swatch: #e99dbd"
                    aria-label="Dusty rose"
                    aria-pressed="false">
            </button>

            <!-- Custom colour picker -->

            <label class="custom-colour-label"
                   for="doodle-custom-colour">

                +

                <input type="color"
                       id="doodle-custom-colour"
                       value="#543044"
                       aria-label="Choose a custom colour">

            </label>

        </div>

    </div>

    <!-- Brush size -->

    <div class="doodle-brush">

        <label for="doodle-brush-size">
            Brush size
        </label>

        <input type="range"
               id="doodle-brush-size"
               min="2"
               max="40"
               value="6">

        <span id="brush-size-value">6 px</span>

    </div>

    <!-- Drawing tools -->

    <div class="doodle-tools">

        <button type="button"
                class="doodle-tool active"
                id="doodle-pen"
                aria-pressed="true">

            ✎ Pen

        </button>

        <button type="button"
                class="doodle-tool"
                id="doodle-eraser"
                aria-pressed="false">

            Eraser

        </button>

        <button type="button"
                class="doodle-tool"
                id="doodle-undo">

            ↶ Undo

        </button>

        <button type="button"
                class="doodle-tool"
                id="doodle-clear">

            Clear

        </button>

        <button type="button"
                class="doodle-tool doodle-save"
                id="doodle-save">

            ↓ Save doodle

        </button>

    </div>

    <p id="doodle-status" role="status"></p>

    <p class="doodle-signoff">
        Make something just because you can. ♡
    </p>

</section>


        
<!-- A LITTLE ROOM TO BREATHE -->

<section class="desk-breathe" id="breathing">

    <p class="scrapbook-label">
        06 / A MOMENT OF STILLNESS
    </p>

    <h2>Some room to <em>breathe.</em></h2>

    <p class="breathe-description">
        Nothing to accomplish. Nowhere to rush.
    </p>

    <!-- Dreamy breathing animation -->

    <div class="breathing-scene">

        <!-- Decorative stars -->

        <span class="breathe-star star-one"
              aria-hidden="true">✧</span>

        <span class="breathe-star star-two"
              aria-hidden="true">✦</span>

        <span class="breathe-star star-three"
              aria-hidden="true">✧</span>

        <span class="breathe-star star-four"
              aria-hidden="true">✦</span>

        <span class="breathe-star star-five"
              aria-hidden="true">✧</span>

        <!-- Breathing orb -->

        <div class="breathing-orb"
             id="breathing-orb"
             aria-hidden="true">

            <div class="orb-ring ring-outer"></div>

            <div class="orb-ring ring-inner"></div>

            <div class="orb-core">

                <span class="orb-heart">♡</span>

            </div>

        </div>

    </div>

    <!-- Gentle breathing guidance -->

    <div class="breathing-guidance">

        <h3 id="breathing-prompt" aria-live="polite">
            Simply be here.
        </h3>

        <p>
            Breathe naturally and comfortably.
            There's no need to match the animation exactly.
        </p>

    </div>

    <!-- Start and stop button -->

    <button type="button"
            class="breathing-btn"
            id="breathing-btn"
            aria-pressed="false">

        Begin a quiet moment ♡

    </button>

    <p class="breathing-note">
        You can stop whenever you like.
    </p>

    <div class="breathing-decoration" aria-hidden="true">
        ─── ✧ ───
    </div>

    <p class="breathing-signoff">
        One breath. One moment. One today.
    </p>

</section>


    </div>

    <p class="desk-signoff">
        Made for the beautifully ordinary days. ♡
    </p>

</main>

<script src="js/bingo.js?v=1"></script>
<script src="js/sound-sanctuary.js?v=1"></script>
<script src="js/permission-slip.js?v=1"></script>
<script src="js/doodle-corner.js?v=1"></script>
<script src="js/breathing.js?v=1"></script>