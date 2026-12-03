
<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

// Identify the logged-in user

$userId = $_SESSION["user_id"];

// Generate CSRF security token

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Retrieve account and profile information

$stmt = $pdo->prepare("
    SELECT user_id, username, email, created_at,
           display_name, bio, current_obsession,
           interests, profile_colour, avatar_pattern
    FROM users
    WHERE user_id = :user_id
");

$stmt->execute([
    "user_id" => $userId
]);

$user = $stmt->fetch();

// Check that the account exists

if (!$user) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit;
}

// Retrieve journal statistics

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM journal_entries
    WHERE user_id = :user_id
");

$stmt->execute(["user_id" => $userId]);

$totalEntries = $stmt->fetchColumn();

// Retrieve mood statistics

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM mood_logs
    WHERE user_id = :user_id
");

$stmt->execute(["user_id" => $userId]);

$totalCheckins = $stmt->fetchColumn();

// Retrieve future letter statistics

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM future_letters
    WHERE user_id = :user_id
");

$stmt->execute(["user_id" => $userId]);

$totalLetters = $stmt->fetchColumn();

// Format membership date

$memberSince = date(
    "F Y",
    strtotime($user["created_at"])
);

// Prepare profile information

$displayName = $user["display_name"] ?: $user["username"];

$bio = $user["bio"] ?? "";

$currentObsession = $user["current_obsession"] ?? "";

$interests = json_decode($user["interests"] ?? "[]", true);

if (!is_array($interests)) {
    $interests = [];
}

// Available profile colours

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

// Available avatar patterns

$availablePatterns = [
    "gingham",
    "polka-dots",
    "stripes",
    "stars",
    "plain"
];

// Available interests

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

// Validate saved interests

$interests = array_values(
    array_intersect($availableInterests, $interests)
);

// Validate appearance preferences

$profileColour = in_array(
    $user["profile_colour"],
    $availableColours,
    true
) ? $user["profile_colour"] : "#f8c4d9";

$avatarPattern = in_array(
    $user["avatar_pattern"],
    $availablePatterns,
    true
) ? $user["avatar_pattern"] : "gingham";

// Generate personalised avatar initial

$avatarInitial = mb_strtoupper(
    mb_substr($displayName, 0, 1)
);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Space | One Today, One Tomorrow</title>

    <link rel="stylesheet" href="css/style.css?v=24">
</head>

<body>

    <?php require __DIR__ . "/includes/header.php"; ?>

    <main class="my-space">

        <!-- PAGE INTRODUCTION -->

        <section class="space-intro">

            <p class="space-eyebrow">
                ✳ ONE TODAY, ONE TOMORROW / PERSONAL ARCHIVE
            </p>

            <h1>A space of <em>your own.</em></h1>

            <p class="space-subtitle">
                Your story, your details, your way.
            </p>

        </section>

        <!-- STATIONERY FOLDER -->

        <div class="personal-folder" id="personal-folder"
             data-active-tab="about">

            <!-- FOLDER TABS -->

            <div class="folder-tabs">

                <button type="button"
                        class="folder-tab tab-about active"
                        data-tab="about">
                    About me
                </button>

                <button type="button"
                        class="folder-tab tab-details"
                        data-tab="details">
                    My details
                </button>

                <button type="button"
                        class="folder-tab tab-privacy"
                        data-tab="privacy">
                    Privacy
                </button>

                <button type="button"
                        class="folder-tab tab-account"
                        data-tab="account">
                    Account
                </button>

            </div>

            <div class="folder-body">

                <!-- ABOUT ME PAGE -->

                <section class="folder-page active"
                         id="panel-about">

                    <div class="folder-paperclip"
                         aria-hidden="true"></div>

                    <div class="file-heading">

                        <p class="file-label">
                            FILE 001 / THE PERSONAL EDITION
                        </p>

                        <button type="button"
                                class="profile-edit-link"
                                data-tab="details">
                            Edit profile ✎
                        </button>

                    </div>

                    <!-- PERSONALISED PROFILE -->

                    <div class="personal-profile">

                        <div class="profile-polaroid">

                            <div class="profile-avatar pattern-<?= htmlspecialchars($avatarPattern) ?>"
                                 style="--profile-colour: <?= htmlspecialchars($profileColour) ?>;">

                                <span class="avatar-sparkle"
                                      aria-hidden="true">✧</span>

                                <div class="avatar-monogram">
                                    <?= htmlspecialchars($avatarInitial) ?>
                                </div>

                                <span class="avatar-heart"
                                      aria-hidden="true">♡</span>

                            </div>

                            <p>me, myself &amp; I</p>

                        </div>

                        <div class="profile-introduction">

                            <h2>
                                Hello,
                                <em><?= htmlspecialchars($displayName) ?>!</em>
                            </h2>

                            <p class="membership-date">
                                ✳ MEMBER SINCE
                                <?= htmlspecialchars(strtoupper($memberSince)) ?>
                            </p>

                            <p class="profile-bio">
                                <?= nl2br(htmlspecialchars(
                                    $bio ?: "Your story is yours to tell."
                                )) ?>
                            </p>

                        </div>

                    </div>

                    <!-- CURRENT FAVOURITES -->

                    <div class="profile-obsession">

                        <p class="file-label">
                            CURRENTLY OBSESSED WITH...
                        </p>

                        <p>
                            <?= htmlspecialchars(
                                $currentObsession ?: "Nothing added just yet."
                            ) ?>
                        </p>

                    </div>

                    <!-- INTEREST STICKERS -->

                    <div class="profile-interests">

                        <?php if (empty($interests)): ?>

                            <p class="empty-interests">
                                Add your interests to make this page yours.
                            </p>

                        <?php else: ?>

                            <?php foreach ($interests as $interest): ?>

                                <span class="interest-sticker">
                                    <?= htmlspecialchars($interest) ?>
                                </span>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

                    <!-- COLOURFUL STATISTICS -->

                    <div class="profile-statistics">

                        <h3>Life in numbers.</h3>

                        <div class="profile-sticker-grid">

                            <!-- JOURNAL STICKER -->

                            <article class="profile-stat journal-sticker">

                                <span class="sticker-tape"
                                      aria-hidden="true"></span>

                                <span class="stat-illustration">
                                    💌
                                </span>

                                <strong>
                                    <?= (int) $totalEntries ?>
                                </strong>

                                <h4>PAGES WRITTEN</h4>

                                <p>My journal</p>

                            </article>

                            <!-- MOOD STICKER -->

                            <article class="profile-stat sunshine-sticker">

                                <span class="stat-illustration">
                                    ☀️
                                </span>

                                <strong>
                                    <?= (int) $totalCheckins ?>
                                </strong>

                                <h4>DAYS CAPTURED</h4>

                                <p>Mood check-ins</p>

                            </article>

                            <!-- LETTER STICKER -->

                            <article class="profile-stat postage-sticker">

                                <span class="stat-illustration">
                                    ✉️
                                </span>

                                <strong>
                                    <?= (int) $totalLetters ?>
                                </strong>

                                <h4>LETTERS SAVED</h4>

                                <p>For tomorrow</p>

                            </article>

                        </div>

                        <p class="statistics-note">
                            A collection of moments, not a measure of progress.
                        </p>

                    </div>

                </section>

                <!-- MY DETAILS PAGE -->

                <section class="folder-page"
                         id="panel-details" hidden>

                    <p class="file-label">
                        FILE 002 / PERSONAL INFORMATION
                    </p>

                    <h2>Make it <em>yours.</em></h2>

                    
<form class="profile-customisation-form"
      action="save-profile.php"
      method="POST">

    <input type="hidden"
           name="csrf_token"
           value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

    <p class="customisation-intro">
        A splash of colour, a few words and a touch of you.
    </p>

    <div class="profile-editor-layout">

        <!-- AVATAR PREVIEW -->

        <div class="avatar-editor">

            <p class="file-label">YOUR SIGNATURE LOOK</p>

            <div class="profile-polaroid editor-polaroid">

                <div id="avatar-preview"
                     class="profile-avatar pattern-<?= htmlspecialchars($avatarPattern) ?>"
                     style="--profile-colour: <?= htmlspecialchars($profileColour) ?>;">

                    <span class="avatar-sparkle">✧</span>

                    <div class="avatar-monogram"
                         id="preview-initial">
                        <?= htmlspecialchars($avatarInitial) ?>
                    </div>

                    <span class="avatar-heart">♡</span>

                </div>

                <p id="preview-name">
                    <?= htmlspecialchars($displayName) ?> ♡
                </p>

            </div>

            <!-- SIGNATURE COLOUR -->

            <fieldset class="colour-picker">

                <legend>My signature colour</legend>

                <div class="profile-colour-options">

                    <?php foreach ($availableColours as $colour): ?>

                        <label class="colour-option"
                               style="--swatch: <?= htmlspecialchars($colour) ?>;">

                            <input type="radio"
                                   name="profile_colour"
                                   value="<?= htmlspecialchars($colour) ?>"
                                   aria-label="Colour <?= htmlspecialchars($colour) ?>"
                                   <?= $profileColour === $colour ? "checked" : "" ?>>

                            <span class="colour-swatch"></span>

                        </label>

                    <?php endforeach; ?>

                </div>

            </fieldset>

            <!-- AVATAR PATTERN -->

            <fieldset class="pattern-picker">

                <legend>Paper pattern</legend>

                <div class="pattern-options">

                    <?php foreach ($availablePatterns as $pattern): ?>

                        <label class="pattern-option">

                            <input type="radio"
                                   name="avatar_pattern"
                                   value="<?= htmlspecialchars($pattern) ?>"
                                   <?= $avatarPattern === $pattern ? "checked" : "" ?>>

                            <span>
                                <?= htmlspecialchars(
                                    ucwords(str_replace("-", " ", $pattern))
                                ) ?>
                            </span>

                        </label>

                    <?php endforeach; ?>

                </div>

            </fieldset>

        </div>

        <!-- PERSONAL INFORMATION -->

        <div class="profile-editor-fields">

            <div class="profile-field">

                <label for="display-name">Display name</label>

                <input type="text"
                       id="display-name"
                       name="display_name"
                       maxlength="50"
                       value="<?= htmlspecialchars($displayName) ?>"
                       required>

            </div>

            <div class="profile-field">

                <div class="field-label-row">

                    <label for="profile-bio">About me</label>

                    <span id="bio-counter">
                        <?= mb_strlen($bio) ?>/250
                    </span>

                </div>

                <textarea id="profile-bio"
                          name="bio"
                          maxlength="250"
                          rows="4"
                          placeholder="Introduce yourself in your own words..."><?= htmlspecialchars($bio) ?></textarea>

            </div>

            <div class="profile-field">

                <label for="current-obsession">
                    Currently obsessed with...
                </label>

                <input type="text"
                       id="current-obsession"
                       name="current_obsession"
                       maxlength="150"
                       placeholder="Something you're loving lately"
                       value="<?= htmlspecialchars($currentObsession) ?>">

            </div>

            <!-- INTEREST SELECTION -->

            <fieldset class="interest-picker">

                <legend>Things I love</legend>

                <p class="interest-hint">
                    Choose whatever feels like you.
                </p>

                <div class="interest-options">

                    <?php foreach ($availableInterests as $interest): ?>

                        <label class="interest-option">

                            <input type="checkbox"
                                   name="interests[]"
                                   value="<?= htmlspecialchars($interest) ?>"
                                   <?= in_array($interest, $interests, true) ? "checked" : "" ?>>

                            <span>
                                <?= htmlspecialchars($interest) ?>
                            </span>

                        </label>

                    <?php endforeach; ?>

                </div>

            </fieldset>

        </div>

    </div>

    <div class="profile-form-footer">

        <p>Your profile is private to your account.</p>

        <button type="submit"
                class="save-profile-btn"
                disabled>
            Save my changes ♡
        </button>

    </div>

</form>


                </section>

                <!-- PRIVACY PAGE -->

                <section class="folder-page"
                         id="panel-privacy" hidden>

                    <p class="file-label">
                        FILE 003 / CONFIDENTIAL
                    </p>

                    <h2>Under lock &amp; key.</h2>

                    <!-- Password form goes here -->

                </section>

                <!-- ACCOUNT PAGE -->

                <section class="folder-page"
                         id="panel-account" hidden>

                    <p class="file-label">
                        FILE 004 / ACCOUNT MANAGEMENT
                    </p>

                    <h2>Until tomorrow.</h2>

                    <!-- Account management goes here -->

                </section>

                <!-- FOLDER FOOTER -->

                <div class="folder-footer">

                    <span>OTOT / PERSONAL ARCHIVE</span>

                    <span id="folder-page-number">
                        01 — 04
                    </span>

                </div>

            </div>

        </div>

        <p class="space-signoff">
            Every day is a page worth keeping. ♡
        </p>

    </main>

    <script src="js/script.js"></script>
    <script src="js/settings.js?v=2"></script>

</body>

</html>
