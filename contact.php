
<?php
session_start();

date_default_timezone_set("America/Grenada");

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$bottleSuccess = $_SESSION["bottle_success"] ?? "";
$bottleErrors = $_SESSION["bottle_errors"] ?? [];

unset($_SESSION["bottle_success"]);
unset($_SESSION["bottle_errors"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>A Message in a Bottle | OTOT</title>

    <link rel="stylesheet" href="css/style.css?v=39">
</head>

<body>

    <?php require __DIR__ . "/includes/header.php"; ?>

    <main>

        
<!-- ========================================
     MESSAGE IN A BOTTLE
========================================= -->

<section class="bottle-section" id="contact">

    <!-- Sunset ocean scene -->

    <div class="bottle-ocean-scene"
     data-sent="<?= !empty($bottleSuccess) ? 'true' : 'false' ?>">

        <div class="ocean-sun"></div>

        <div class="ocean-cloud cloud-one"></div>
        <div class="ocean-cloud cloud-two"></div>

        <span class="ocean-sparkle sparkle-one">✧</span>
        <span class="ocean-sparkle sparkle-two">✦</span>
        <span class="ocean-sparkle sparkle-three">♡</span>

        <div class="bottle-heading">

            <p class="file-label">
                ✳ FROM ONE SHORE TO ANOTHER
            </p>

            <h2>
                For when things<br>
                <em>get too hard.</em>
            </h2>

            <p>
                Some thoughts are easier to write than to say.
            </p>

        </div>

        <div class="ocean-wave wave-back"></div>
        <div class="ocean-wave wave-middle"></div>

        <!-- Floating glass bottle -->

        <div class="floating-bottle"
             id="floating-bottle"
             aria-hidden="true">

            <div class="bottle-cork"></div>
            <div class="bottle-neck"></div>

            <div class="bottle-glass">

                <div class="bottle-reflection"></div>

                <div class="bottle-paper">
                    <span>♡</span>
                </div>

            </div>

        </div>

        <div class="ocean-wave wave-front"></div>

    </div>

    <!-- Letter-writing area -->

    <div class="bottle-letter-area">

        <div class="bottle-introduction">

            <p class="file-label">
                OTOT / OCEAN CORRESPONDENCE
            </p>

            <h2>A message in a bottle.</h2>

            <p>
                For the words you've been carrying around.
                Write at your own pace, without worrying
                about finding the perfect words.
            </p>

        </div>

        <form class="bottle-letter-form"
              id="bottle-letter-form"
              action="send-bottle.php"
              method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION["csrf_token"] ?? "") ?>">

            <div class="bottle-letter-header">

                <span>PERSONAL CORRESPONDENCE</span>

                <span><?= date("d M Y") ?></span>

            </div>

            <h3>Dear someone,</h3>


<?php if (!empty($bottleSuccess)): ?>

    <div class="bottle-success" role="status">
        <?= htmlspecialchars($bottleSuccess) ?>
    </div>

<?php endif; ?>

<?php if (!empty($bottleErrors)): ?>

    <div class="bottle-errors" role="alert">

        <?php foreach ($bottleErrors as $error): ?>

            <p><?= htmlspecialchars($error) ?></p>

        <?php endforeach; ?>

    </div>

<?php endif; ?>


            <label for="bottle-message">
                What's on your mind?
            </label>

            <textarea id="bottle-message"
                      name="message"
                      rows="9"
                      maxlength="3000"
                      placeholder="Today, I wanted to share..."
                      required></textarea>

            <div class="bottle-character-count"
                 id="bottle-character-count">
                0 / 3000
            </div>

            <div class="bottle-signature">

                <label for="bottle-name">
                    From,
                </label>

                <input type="text"
                       id="bottle-name"
                       name="name"
                       maxlength="100"
                       placeholder="A name or nickname (optional)">

            </div>

            <!-- Reply preferences -->

            <fieldset class="bottle-reply-options">

                <legend>
                    What would you like from this letter?
                </legend>

                <label class="bottle-reply-option">

                    <input type="radio"
                           name="reply_preference"
                           value="no_reply"
                           checked>

                    I just wanted to express myself.

                </label>

                <label class="bottle-reply-option">

                    <input type="radio"
                           name="reply_preference"
                           value="request_reply">

                    I'd appreciate a response, if possible.

                </label>

            </fieldset>

            <div class="bottle-email-field"
                 id="bottle-email-field"
                 hidden>

                <label for="bottle-email">
                    Your email address
                </label>

                <input type="email"
                       id="bottle-email"
                       name="email"
                       maxlength="255"
                       placeholder="Somewhere to send a reply"
                       disabled>

            </div>

            <!-- Privacy and support boundaries -->

            <div class="bottle-support-note">

                <p>
                    <strong>Before sending your letter:</strong>
                </p>

                <p>
                    This is not a counselling or emergency
                    support service. Replies are not guaranteed.
                    If you need urgent support, reach out to
                    a trusted adult, qualified professional
                    or local emergency service.
                </p>

            </div>

            <button type="submit"
                    class="send-bottle-btn"
                    id="send-bottle-btn">

                Send across the waves ♡

            </button>

        </form>

        <p class="bottle-signoff">
            May tomorrow bring gentler tides. ♡
        </p>

    </div>

</section>


    </main>

    <?php require __DIR__ . "/includes/footer.php"; ?>

    <script src="js/script.js"></script>
    <script src="js/message-bottle.js?v=2"></script>


</body>

</html>
