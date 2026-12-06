<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/includes/db.php";

date_default_timezone_set("America/Grenada");

$isLoggedIn = isset($_SESSION["user_id"]);

$todayMood = "";
$displayName = "";
$moodsByDate = [];

// Security token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Date and time
$today = date("Y-m-d");
$hour = (int) date("H");
$formattedDate = date("l, F j, Y");

// Time-based greeting
if ($hour < 12) {
    $greeting = "Good morning";
    $timeTheme = "morning";
    $greetingMessage = "A new day, a fresh page.";
} elseif ($hour < 18) {
    $greeting = "Good afternoon";
    $timeTheme = "afternoon";
    $greetingMessage = "There's still time to make today yours.";
} else {
    $greeting = "Good evening";
    $timeTheme = "evening";
    $greetingMessage = "The day is winding down. Make yourself comfortable.";
}

// Mood information
$moodDetails = [
    "happy" => ["Happy", "☀️", "#f5c574"],
    "good" => ["Good", "🌷", "#efa6c2"],
    "okay" => ["Okay", "☁️", "#a8cdbb"],
    "sad" => ["Sad", "🌧️", "#b8c5e5"],
    "tired" => ["Tired", "🌙", "#c9b4df"]
];

if ($isLoggedIn) {

    // Retrieve personalised display name
    $stmt = $pdo->prepare(
        "SELECT username, display_name
         FROM users
         WHERE user_id = :user_id"
    );

    $stmt->execute([
        ":user_id" => $_SESSION["user_id"]
    ]);

    $user = $stmt->fetch();

    if ($user) {
        $displayName = !empty($user["display_name"])
            ? $user["display_name"]
            : $user["username"];
    }

    // Retrieve moods from the past seven days
    $stmt = $pdo->prepare(
        "SELECT mood, logged_date
         FROM mood_logs
         WHERE user_id = :user_id
         AND logged_date BETWEEN :start_date AND :end_date"
    );

    $stmt->execute([
        ":user_id" => $_SESSION["user_id"],
        ":start_date" => date("Y-m-d", strtotime("-6 days")),
        ":end_date" => $today
    ]);

    foreach ($stmt->fetchAll() as $log) {
        $moodsByDate[$log["logged_date"]] = $log["mood"];
    }

    $todayMood = $moodsByDate[$today] ?? "";
}

$weeklyDays = [];

for ($i = 6; $i >= 0; $i--) {

    $day = date("Y-m-d", strtotime("-$i days"));

    $weeklyDays[] = [
        "date" => $day,
        "label" => date("D", strtotime($day)),
        "number" => date("j", strtotime($day)),
        "mood" => $moodsByDate[$day] ?? ""
    ];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>One Today, One Tomorrow | Home</title>

    <link rel="stylesheet" href="css/style.css?v=53">
</head>

<body>

<?php require __DIR__ . "/includes/header.php"; ?>

<main class="sanctuary-home">

    <!-- =================================
         PERSONALISED SUNSET HERO
    ================================== -->

    <section class="sanctuary-hero <?= $timeTheme ?>">

        <div class="sanctuary-hero-content">

            <div class="sanctuary-edition">
                <span>✿ ONE TODAY, ONE TOMORROW</span>
                <span>YOUR PERSONAL SANCTUARY</span>
            </div>

            <p class="sanctuary-date">
                <?= htmlspecialchars($formattedDate) ?>
            </p>

            <h1>
                <?= htmlspecialchars($greeting) ?><?php if ($displayName !== ""): ?>,
                <em><?= htmlspecialchars($displayName) ?></em><?php endif; ?>.
            </h1>

            <p class="sanctuary-greeting">
                <?= htmlspecialchars($greetingMessage) ?>
            </p>

            <p class="sanctuary-welcome">
                For the messy days, the magical days,
                and everything in between.
            </p>

            <a href="#mood-checkin" class="sanctuary-start">
                Make yourself at home ↘
            </a>

        </div>

        <!-- Decorative landscape -->

        <div class="sanctuary-landscape" aria-hidden="true">

            <div class="sanctuary-celestial"></div>

            <div class="sanctuary-cloud cloud-one"></div>
            <div class="sanctuary-cloud cloud-two"></div>

            <span class="sanctuary-star star-one">✧</span>
            <span class="sanctuary-star star-two">✦</span>
            <span class="sanctuary-star star-three">✧</span>

            <div class="sanctuary-hill hill-back"></div>
            <div class="sanctuary-hill hill-middle"></div>
            <div class="sanctuary-hill hill-front"></div>

            <span class="landscape-flower flower-one">✿</span>
            <span class="landscape-flower flower-two">✿</span>
            <span class="landscape-flower flower-three">✿</span>

            <div class="landscape-caption">
                somewhere between<br>
                today and tomorrow...
            </div>

        </div>

        <a href="<?= $isLoggedIn ? 'settings.php' : 'login.php' ?>"
           class="sanctuary-profile"
           aria-label="<?= $isLoggedIn ? 'Open My Space' : 'Log in' ?>">
            ♡
        </a>

    </section>


    <!-- =================================
         MOOD CHECK-IN AND REMINDER
    ================================== -->

    <div class="sanctuary-daily-grid">

        <section class="sanctuary-checkin" id="mood-checkin">

            <div class="mood-card sanctuary-mood-card"
                 data-logged-in="<?= $isLoggedIn ? 'true' : 'false' ?>"
                 data-today-mood="<?= htmlspecialchars($todayMood, ENT_QUOTES, 'UTF-8') ?>"
                 data-csrf-token="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                <div class="sanctuary-card-top">
                    <span>YOUR DAILY CHECK-IN</span>
                    <span>✿</span>
                </div>

                <h2>How's your heart today?</h2>

                <p>
                    Whatever you're feeling,
                    there's room for it here.
                </p>

                <div class="mood-options"
                     role="group"
                     aria-label="Choose today's mood">

                    <?php foreach ($moodDetails as $key => $details): ?>

                        <button type="button"
                                class="mood-btn"
                                data-mood="<?= $key ?>"
                                aria-pressed="false">

                            <?= $details[1] ?>

                            <span><?= $details[0] ?></span>

                        </button>

                    <?php endforeach; ?>

                </div>

                <p id="mood-response" aria-live="polite">
                    Choose the mood that feels right for you.
                </p>

                <a href="journal.php" class="journal-link">
                    Write about your day ↗
                </a>

            </div>

        </section>


        <!-- Rotating reminder -->

        <section class="sanctuary-reminder">

            <div class="reminder-tape" aria-hidden="true"></div>

            <div class="sanctuary-card-top">
                <span>A GENTLE REMINDER</span>
                <span>♡</span>
            </div>

            <span class="reminder-decoration" aria-hidden="true">
                ❀
            </span>

            <blockquote id="sanctuary-reminder-text">
                You don't have to figure everything out today.
            </blockquote>

            <p>Something to carry with you.</p>

            <button type="button"
                    id="next-reminder"
                    class="reminder-next">
                Another reminder ↻
            </button>

        </section>

    </div>


    <!-- =================================
         ACTIVITY CARDS
    ================================== -->

    <section class="sanctuary-activities">

        <div class="sanctuary-section-heading">

            <p class="sanctuary-label">
                ✧ FIND YOUR MOMENT
            </p>

            <h2>What do you need today?</h2>

            <p>
                Wherever you are, begin there.
            </p>

        </div>

        <div class="sanctuary-activity-grid">

            <!-- Journal -->

            <a href="journal.php"
               class="sanctuary-activity activity-journal">

                <div class="activity-art" aria-hidden="true">
                    <div class="activity-book">
                        <span>My days</span>
                        <strong>♡</strong>
                    </div>
                    <span class="activity-sparkle">✧</span>
                </div>

                <span class="activity-number">01 / JOURNAL</span>

                <h3>To express myself.</h3>

                <p>
                    A page for everything on your mind.
                </p>

                <span class="activity-link">
                    Dear diary ↗
                </span>

            </a>


            <!-- Quiet Corner -->

            <a href="quiet-corner.php"
               class="sanctuary-activity activity-quiet">

                <div class="activity-art" aria-hidden="true">

                    <div class="activity-cup">
                        <span>♡</span>
                    </div>

                    <span class="activity-steam">〰</span>
                    <span class="activity-sparkle">✧</span>

                </div>

                <span class="activity-number">02 / QUIET CORNER</span>

                <h3>To unwind.</h3>

                <p>
                    Take some time to simply enjoy being here.
                </p>

                <span class="activity-link">
                    Find your quiet ↗
                </span>

            </a>


            <!-- Insights -->

            <a href="insights.php"
               class="sanctuary-activity activity-insights">

                <div class="activity-art" aria-hidden="true">

                    <div class="activity-garden">
                        <span>✿</span>
                        <span>❀</span>
                        <span>✿</span>
                    </div>

                    <span class="activity-sparkle">✧</span>

                </div>

                <span class="activity-number">03 / INSIGHTS</span>

                <h3>To reflect.</h3>

                <p>
                    Discover the colours of your days.
                </p>

                <span class="activity-link">
                    Visit your garden ↗
                </span>

            </a>


            <!-- Message in a Bottle -->

            <a href="contact.php"
               class="sanctuary-activity activity-bottle">

                <div class="activity-art" aria-hidden="true">

                    <div class="activity-envelope">
                        <span>♡</span>
                    </div>

                    <span class="activity-sparkle">✧</span>

                </div>

                <span class="activity-number">04 / CONTACT</span>

                <h3>To leave a note.</h3>

                <p>
                    Explore our message in a bottle demonstration.
                </p>

                <span class="activity-link">
                    Send a sample bottle ↗
                </span>

            </a>

        </div>

    </section>


    <!-- =================================
         WEEKLY MOODS AND FUTURE LETTERS
    ================================== -->

    <div class="sanctuary-bottom-grid">

        <section class="sanctuary-week">

            <div class="sanctuary-card-top">
                <span>THE COLOURS OF YOUR WEEK</span>
                <span>✿</span>
            </div>

            <h2>Seven days of you.</h2>

            <p>
                Every feeling belongs in your story.
            </p>

            <div class="sanctuary-week-days">

                <?php foreach ($weeklyDays as $day): ?>

                    <?php
                    $details = $moodDetails[$day["mood"]] ?? null;
                    ?>

                    <div class="sanctuary-week-day <?= $day["date"] === $today ? 'week-today' : '' ?>"
                         data-week-date="<?= $day["date"] ?>">

                        <span class="week-day-label">
                            <?= $day["label"] ?>
                        </span>

                        <div class="week-mood-dot"
                             style="--mood-colour: <?= $details ? $details[2] : '#eee4da' ?>"
                             aria-label="<?= $details ? $details[0] : 'No check-in' ?>"
                             title="<?= $details ? $details[0] : 'No check-in' ?>">

                            <?= $details ? $details[1] : '·' ?>

                        </div>

                        <span class="week-day-number">
                            <?= $day["number"] ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

            <a href="insights.php" class="sanctuary-text-link">
                Explore your Garden of Days ↗
            </a>

        </section>


        <!-- Letters to Tomorrow -->

        <section class="sanctuary-future-letter">

            <div class="sanctuary-card-top">
                <span>FROM TODAY, WITH LOVE</span>
                <span>♡</span>
            </div>

            <div class="future-letter-illustration"
                 aria-hidden="true">

                <div class="future-letter-paper">
                    <span>Dear future me,</span>
                    <span>────────</span>
                    <span>──────</span>
                </div>

                <div class="future-letter-envelope">
                    <span>♡</span>
                </div>

            </div>

            <h2>A letter to tomorrow.</h2>

            <p>
                Leave some words for the person
                you're becoming.
            </p>

            <a href="quiet-corner.php#letters"
               class="sanctuary-text-link">
                Write to your future self ↗
            </a>

        </section>

    </div>


   

</main>

<?php require __DIR__ . "/includes/footer.php"; ?>

<script src="js/script.js"></script>

</body>
</html>