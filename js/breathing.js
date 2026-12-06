
(() => {

    const orb = document.getElementById("breathing-orb");
    const button = document.getElementById("breathing-btn");
    const prompt = document.getElementById("breathing-prompt");
    const scene = document.querySelector(".breathing-scene");

    if (!orb || !button || !prompt || !scene) return;

    let isRunning = false;

    // Begin a little moment

    function startBreathing() {

        isRunning = true;

        orb.classList.add("running");
        scene.classList.add("running");
        button.classList.add("active");

        button.setAttribute("aria-pressed", "true");

        button.textContent = "End this little moment ♡";

        prompt.textContent = "At your own pace.";

    }

    // End the animation

    function stopBreathing() {

        isRunning = false;

        orb.classList.remove("running");
        scene.classList.remove("running");
        button.classList.remove("active");

        button.setAttribute("aria-pressed", "false");

        button.textContent = "Begin a little moment ♡";

        prompt.textContent = "Simply be here.";

    }

    // Toggle the animation

    button.addEventListener("click", () => {

        if (isRunning) {

            stopBreathing();

        } else {

            startBreathing();

        }

    });

    // Stop when the user leaves the browser tab

    document.addEventListener("visibilitychange", () => {

        if (document.hidden && isRunning) {

            stopBreathing();

        }

    });

})();
