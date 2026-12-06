
(function () {

    const form = document.getElementById("bottle-letter-form");

    if (!form) return;

    const message = document.getElementById("bottle-message");
    const counter = document.getElementById("bottle-character-count");

    const replyOptions = form.querySelectorAll(
        'input[name="reply_preference"]'
    );

    const emailField = document.getElementById("bottle-email-field");
    const emailInput = document.getElementById("bottle-email");

    // Live character counter

    function updateCounter() {

        const length = message.value.length;

        counter.textContent = `${length} / 3000`;

        counter.classList.toggle(
            "near-limit",
            length >= 2800
        );
    }

    message.addEventListener("input", updateCounter);

    // Show or hide the email field

    function updateReplyPreference() {

        const selected = form.querySelector(
            'input[name="reply_preference"]:checked'
        );

        const wantsReply =
            selected?.value === "request_reply";

        emailField.hidden = !wantsReply;
        emailInput.disabled = !wantsReply;
        emailInput.required = wantsReply;

        if (!wantsReply) {
            emailInput.value = "";
        }
    }

    replyOptions.forEach(option => {

        option.addEventListener(
            "change",
            updateReplyPreference
        );

    });

    // Initialise the form

    updateCounter();
    updateReplyPreference();

})();


(function () {

    const scene = document.querySelector(".bottle-ocean-scene");
    const bottle = document.getElementById("floating-bottle");
    const success = document.querySelector(".bottle-success");

    if (!scene || !bottle || !success) return;

    if (scene.dataset.sent !== "true") return;

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    if (reducedMotion) {
        bottle.classList.add("released");
        success.scrollIntoView({ block: "center" });
        return;
    }

    window.addEventListener("load", () => {

        scene.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });

        setTimeout(() => {

            bottle.classList.add("released");

        }, 1000);

        setTimeout(() => {

            success.scrollIntoView({
                behavior: "smooth",
                block: "center"
            });

        }, 5500);

    });

})();
