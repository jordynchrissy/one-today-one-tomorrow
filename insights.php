<?php
// ========================================
// OTOT — GARDEN OF DAYS
// ========================================

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

date_default_timezone_set("America/Grenada");
header("Cache-Control: no-store");

$userId = $_SESSION["user_id"];

// ========================================
// MOOD COLOURS
// ========================================

$moodDetails = [
    "happy" => [
        "label" => "Happy",
        "emoji" => "☀️",
        "colour" => "#f5c574"
    ],
    "good" => [
        "label" => "Good",
        "emoji" => "🌷",
        "colour" => "#efa6c2"
    ],
    "okay" => [
        "label" => "Okay",
        "emoji" => "☁️",
        "colour" => "#a8cdbb"
    ],
    "sad" => [
        "label" => "Sad",
        "emoji" => "🌧️",
        "colour" => "#b8c5e5"
    ],
    "tired" => [
        "label" => "Tired",
        "emoji" => "🌙",
        "colour" => "#c9b4df"
    ]
];

// ========================================
// JOURNAL STATISTICS
// ========================================

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM journal_entries
     WHERE user_id = :user_id"
);

$stmt->execute(["user_id" => $userId]);

$totalEntries = (int) $stmt->fetchColumn();

// ========================================
// TOTAL MOOD CHECK-INS
// ========================================

$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM mood_logs
     WHERE user_id = :user_id"
);

$stmt->execute(["user_id" => $userId]);

$totalCheckins = (int) $stmt->fetchColumn();

// ========================================
// MOOD DISTRIBUTION
// ========================================

$stmt = $pdo->prepare(
    "SELECT mood, COUNT(*) AS total
     FROM mood_logs
     WHERE user_id = :user_id
     GROUP BY mood"
);

$stmt->execute(["user_id" => $userId]);

$moodResults = $stmt->fetchAll();

$moodCounts = [
    "happy" => 0,
    "good" => 0,
    "okay" => 0,
    "sad" => 0,
    "tired" => 0
];

foreach ($moodResults as $row) {

    if (isset($moodCounts[$row["mood"]])) {

        $moodCounts[$row["mood"]] =
            (int) $row["total"];

    }

}

$moodPercentages = [];

foreach ($moodCounts as $mood => $count) {

    $moodPercentages[$mood] = $totalCheckins > 0
        ? round(($count / $totalCheckins) * 100)
        : 0;

}

// ========================================
// SEVEN-DAY GARDEN
// ========================================

$today = date("Y-m-d");

$startDate = date(
    "Y-m-d",
    strtotime("-6 days")
);

$stmt = $pdo->prepare(
    "SELECT mood, logged_date
     FROM mood_logs
     WHERE user_id = :user_id
     AND logged_date BETWEEN :start_date AND :end_date
     ORDER BY logged_date ASC"
);

$stmt->execute([
    "user_id" => $userId,
    "start_date" => $startDate,
    "end_date" => $today
]);

$weeklyResults = $stmt->fetchAll();

$moodsByDate = [];

foreach ($weeklyResults as $row) {

    if (isset($moodDetails[$row["mood"]])) {

        $moodsByDate[$row["logged_date"]] =
            $row["mood"];

    }

}

// Decorative flower heights

$flowerHeights = [
    110, 145, 100, 160, 125, 140, 115
];

$weeklyMoods = [];

for ($i = 6; $i >= 0; $i--) {

    $date = date(
        "Y-m-d",
        strtotime("-$i days")
    );

    $mood = $moodsByDate[$date] ?? null;

    $details = $moodDetails[$mood ?? ""] ?? null;

    $weeklyMoods[] = [
        "day" => date("D", strtotime($date)),
        "date" => date("j", strtotime($date)),
        "fullDate" => date("l, F j, Y", strtotime($date)),
        "mood" => $mood,
        "label" => $details["label"] ?? "No check-in",
        "emoji" => $details["emoji"] ?? "—",
        "colour" => $details["colour"] ?? "#e6dfc8",
        "height" => $flowerHeights[6 - $i],
        "today" => $date === $today
    ];

}

function gardenEscape($value) {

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

    <title>Garden of Days | OTOT</title>

    <link rel="stylesheet" href="css/style.css?v=59">

</head>

<body>

<?php require __DIR__ . "/includes/header.php"; ?>

<main class="garden-page">

    <!-- ========================================
         GARDEN INTRODUCTION
    ======================================== -->

    <section class="garden-intro">

        <div>

            <p class="garden-eyebrow">
                ✿ GARDEN OF DAYS
            </p>

            <h1>Look how you've grown.</h1>

            <p>
                Every day brings something different
                to your garden.
            </p>

        </div>

        <div class="garden-intro-decoration"
             aria-hidden="true">

            ✿

        </div>

    </section>

    <!-- ========================================
         INTERACTIVE WEEKLY GARDEN
    ======================================== -->

    <section class="garden-card">

        <div class="garden-card-heading">

            <div>

                <p class="garden-eyebrow">
                    THE PAST SEVEN DAYS
                </p>

                <h2>A garden of feelings.</h2>

            </div>

            <span class="garden-date-range">

                <?= date("M j", strtotime($startDate)) ?>

                —

                <?= date("M j", strtotime($today)) ?>

            </span>

        </div>

        <p class="garden-description">

            Each flower represents a day you checked in.
            Select a day to revisit how you felt.

        </p>

        <!-- ILLUSTRATED GARDEN -->

        <div class="garden-landscape">

            <svg
                viewBox="0 0 700 340"
                xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true"
            >

                <defs>

                    <linearGradient
                        id="garden-sunset"
                        x1="0%"
                        y1="0%"
                        x2="0%"
                        y2="100%"
                    >

                        <stop offset="0%"
                              stop-color="#efb5d1"/>

                        <stop offset="55%"
                              stop-color="#ffd1bd"/>

                        <stop offset="100%"
                              stop-color="#ffe9b8"/>

                    </linearGradient>

                </defs>

                <!-- Sunset sky -->

                <rect
                    width="700"
                    height="340"
                    fill="url(#garden-sunset)"
                />

                <!-- Sun -->

                <circle
                    cx="550"
                    cy="95"
                    r="60"
                    fill="#fff0bd"
                />

                <!-- Clouds -->

                <g fill="#fffaf0" opacity=".8">

                    <ellipse cx="105" cy="65"
                             rx="52" ry="16"/>

                    <ellipse cx="90" cy="54"
                             rx="27" ry="24"/>

                    <ellipse cx="126" cy="54"
                             rx="24" ry="19"/>

                    <ellipse cx="340" cy="40"
                             rx="43" ry="12"/>

                    <ellipse cx="328" cy="31"
                             rx="21" ry="17"/>

                    <ellipse cx="620" cy="52"
                             rx="35" ry="11"/>

                </g>

                <!-- Distant hills -->

                <path
                    d="M0 205
                       Q120 85 280 195
                       T700 145
                       V340 H0 Z"
                    fill="#c3d5b0"
                />

                <!-- Middle hills -->

                <path
                    d="M0 245
                       Q160 150 350 225
                       T700 205
                       V340 H0 Z"
                    fill="#a9c6a4"
                />

                <!-- Foreground grass -->

                <path
                    d="M0 280
                       Q180 245 350 280
                       T700 265
                       V340 H0 Z"
                    fill="#8fad8c"
                />

                <!-- Flowers -->

                <?php foreach ($weeklyMoods as $index => $day): ?>

                    <?php

                    $x = 65 + ($index * 95);

                    $height = (int) $day["height"];

                    $colour = gardenEscape($day["colour"]);

                    ?>

                    <g
                        class="garden-flower"
                        data-flower-index="<?= $index ?>"
                        transform="translate(<?= $x ?> 295)"
                    >

                        <?php if ($day["mood"]): ?>

                            <!-- Flower stem -->

                            <path
                                d="M0 0
                                   Q-10 -<?= $height / 2 ?>
                                   0 -<?= $height ?>"
                                stroke="#547e59"
                                stroke-width="5"
                                fill="none"
                                stroke-linecap="round"
                            />

                            <!-- Leaves -->

                            <path
                                d="M-3 -35
                                   Q-45 -70 -38 -34
                                   Q-20 -20 -3 -35"
                                fill="#6e9a6e"
                            />

                            <path
                                d="M-3 -65
                                   Q38 -100 35 -65
                                   Q15 -48 -3 -65"
                                fill="#6e9a6e"
                            />

                            <!-- Flower head -->

                            <g transform="translate(0 -<?= $height ?>)">

                                <circle
                                    class="garden-flower-halo"
                                    r="42"
                                    fill="#fffaf0"
                                    opacity="0"
                                />

                                <g class="garden-petals">

                                    <?php for ($petal = 0; $petal < 6; $petal++): ?>

                                        <ellipse
                                            cy="-19"
                                            rx="14"
                                            ry="22"
                                            transform="rotate(<?= $petal * 60 ?>)"
                                            fill="<?= $colour ?>"
                                            stroke="#543044"
                                            stroke-opacity=".12"
                                        />

                                    <?php endfor; ?>

                                    <circle
                                        r="12"
                                        fill="#fff0c6"
                                        stroke="#d4b57e"
                                    />

                                </g>

                            </g>

                        <?php else: ?>

                            <!-- Grass for days without a check-in -->

                            <path
                                d="M-12 0 Q-25 -20 -26 -30
                                   M0 0 V-24
                                   M12 0 Q25 -20 26 -30"
                                stroke="#547e59"
                                stroke-width="3"
                                stroke-linecap="round"
                                fill="none"
                            />

                        <?php endif; ?>

                    </g>

                <?php endforeach; ?>

                <!-- Decorative grass details -->

                <?php for ($i = 0; $i < 14; $i++): ?>

                    <path
                        d="M<?= 20 + $i * 50 ?> 325
                           l-5 -10
                           m5 10
                           l5 -13"
                        stroke="#719671"
                        stroke-width="2"
                        fill="none"
                    />

                <?php endfor; ?>

            </svg>

        </div>

        <!-- DAY SELECTORS -->

        <div class="garden-days">

            <?php foreach ($weeklyMoods as $index => $day): ?>

                <button
                    type="button"
                    class="garden-day <?= $day["today"] ? "garden-today" : "" ?>"
                    data-day-index="<?= $index ?>"
                    data-date="<?= gardenEscape($day["fullDate"]) ?>"
                    data-mood="<?= gardenEscape($day["label"]) ?>"
                    data-colour="<?= gardenEscape($day["colour"]) ?>"
                    data-emoji="<?= gardenEscape($day["emoji"]) ?>"
                    aria-pressed="<?= $day["today"] ? "true" : "false" ?>"
                    aria-label="<?= gardenEscape(
                        $day["fullDate"] . ": " . $day["label"]
                    ) ?>"
                >

                    <span class="garden-day-name">

                        <?= gardenEscape($day["day"]) ?>

                    </span>

                    <strong>

                        <?= gardenEscape($day["date"]) ?>

                    </strong>

                    <span
                        class="garden-day-dot"
                        style="--day-colour: <?= gardenEscape($day["colour"]) ?>"
                    ></span>

                </button>

            <?php endforeach; ?>

        </div>

        <!-- SELECTED FLOWER DETAILS -->

        <div class="garden-selected-day"
             aria-live="polite">

            <div
                id="garden-selected-icon"
                class="garden-selected-icon"
                style="background: <?= gardenEscape($weeklyMoods[6]["colour"]) ?>"
            >

                <?= gardenEscape($weeklyMoods[6]["emoji"]) ?>

            </div>

            <div>

                <p id="garden-selected-date">

                    <?= gardenEscape($weeklyMoods[6]["fullDate"]) ?>

                </p>

                <h3 id="garden-selected-mood">

                    <?= gardenEscape($weeklyMoods[6]["label"]) ?>

                </h3>

                <p id="garden-selected-description">

                    <?= $weeklyMoods[6]["mood"]
                        ? "A flower from your daily check-in."
                        : "No mood recorded for this day." ?>

                </p>

            </div>

        </div>

        <p class="garden-note">

            Your garden grows at its own pace.
            There's no need to fill every space. ♡

        </p>

    </section>

    <!-- ========================================
         GARDEN STATISTICS
    ======================================== -->

    <section class="garden-statistics">

        <article class="garden-stat garden-stat-pink">

            <span class="garden-stat-icon"
                  aria-hidden="true">✎</span>

            <strong><?= $totalEntries ?></strong>

            <h3>Memories written</h3>

            <p>Pages from your story.</p>

        </article>

        <article class="garden-stat garden-stat-yellow">

            <span class="garden-stat-icon"
                  aria-hidden="true">☀</span>

            <strong><?= $totalCheckins ?></strong>

            <h3>Daily check-ins</h3>

            <p>Moments of reflection.</p>

        </article>

        <article class="garden-stat garden-stat-green">

            <span class="garden-stat-icon"
                  aria-hidden="true">✿</span>

            <strong><?= count($moodsByDate) ?></strong>

            <h3>Flowers this week</h3>

            <p>From the past seven days.</p>

        </article>

    </section>

    <!-- ========================================
         EMOTIONAL COLOUR PALETTE
    ======================================== -->

    <section class="garden-palette">

        <div class="garden-palette-heading">

            <div>

                <p class="garden-eyebrow">
                    IN EVERY SHADE
                </p>

                <h2>The colours of your days.</h2>

                <p>
                    A collection of your recorded feelings
                    since your first check-in.
                </p>

            </div>

            <span class="garden-palette-decoration"
                  aria-hidden="true">

                ❀

            </span>

        </div>

        <?php if ($totalCheckins === 0): ?>

            <div class="garden-empty">

                <span aria-hidden="true">🌱</span>

                <h3>Your garden is waiting.</h3>

                <p>
                    Your recorded moods will bring
                    colour to this space.
                </p>

                <a href="index.php">

                    Record a mood ♡

                </a>

            </div>

        <?php else: ?>

            <!-- Combined colour ribbon -->

            <div class="garden-colour-ribbon"
                 aria-hidden="true">

                <?php foreach ($moodCounts as $mood => $count): ?>

                    <?php if ($count > 0): ?>

                        <div
                            style="
                                flex: <?= (int) $count ?>;
                                background: <?= gardenEscape(
                                    $moodDetails[$mood]["colour"]
                                ) ?>;
                            "
                        ></div>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

            <!-- Individual mood distribution -->

            <div class="garden-palette-chart">

                <?php foreach ($moodDetails as $mood => $details): ?>

                    <div class="garden-palette-row">

                        <div class="garden-palette-label">

                            <span
                                class="garden-palette-flower"
                                style="color: <?= gardenEscape($details["colour"]) ?>"
                                aria-hidden="true"
                            >

                                ✿

                            </span>

                            <span>

                                <?= gardenEscape($details["label"]) ?>

                            </span>

                        </div>

                        <div class="garden-palette-track"
                             aria-hidden="true">

                            <div
                                class="garden-palette-fill"
                                style="
                                    width: <?= (int) $moodPercentages[$mood] ?>%;
                                    background: <?= gardenEscape($details["colour"]) ?>;
                                "
                            ></div>

                        </div>

                        <div class="garden-palette-value">

                            <strong>

                                <?= (int) $moodPercentages[$mood] ?>%

                            </strong>

                            <small>

                                <?= (int) $moodCounts[$mood] ?>

                                <?= $moodCounts[$mood] === 1
                                    ? "day" : "days" ?>

                            </small>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <p class="garden-note">

            Every feeling has a place in your garden. ♡

        </p>

    </section>

</main>


<script src="js/script.js?v=54" defer></script>
<script src="js/garden.js?v=1" defer></script>

</body>

</html>