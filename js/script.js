

// ========================================
// OTOT — DAILY MOOD TRACKER
// ========================================

const moodCard = document.querySelector(".mood-card");

if (moodCard) {

    const moodButtons = moodCard.querySelectorAll(".mood-btn");
    const moodResponse = document.getElementById("mood-response");

    const isLoggedIn = moodCard.dataset.loggedIn === "true";
    const todayMood = moodCard.dataset.todayMood;
    const csrfToken = moodCard.dataset.csrfToken;

    const moodMessages = {
        happy: "Keep a little sunshine for tomorrow. ☀️",
        good: "Here's to the little things that make today lovely. 🌷",
        okay: "Not every day has to be extraordinary. ☁️",
        sad: "Give yourself a little kindness today. 🌧️",
        tired: "You deserve a moment to rest. 🌙"
    };

    // Highlight the selected mood
    function selectMood(mood) {

        moodButtons.forEach(button => {

            const selected = button.dataset.mood === mood;

            button.classList.toggle("selected", selected);
            button.setAttribute("aria-pressed", selected);

        });

        moodResponse.textContent = moodMessages[mood] || "";
    }

    // Restore today's saved mood
    if (todayMood) {
        selectMood(todayMood);
    }

    // Handle mood button clicks
    moodButtons.forEach(button => {

        button.addEventListener("click", async () => {

            const mood = button.dataset.mood;

            // Ask guests to log in
            if (!isLoggedIn) {

                moodResponse.textContent =
                    "Log in to save your little check-in. ♡";

                return;
            }

            // Prevent overlapping requests
            moodButtons.forEach(btn => btn.disabled = true);

            moodResponse.textContent =
                "Saving your little check-in...";

            try {

                const formData = new FormData();

                formData.append("mood", mood);
                formData.append("csrf_token", csrfToken);

                const response = await fetch("save-mood.php", {
                    method: "POST",
                    body: formData
                });

                const result = await response.json();

                if (response.ok && result.success) {

    selectMood(mood);

    // Update today's mood in the weekly overview
    const todayDot = document.querySelector(
        ".week-today .week-mood-dot"
    );

    const weeklyMoodDetails = {
        happy: { emoji: "☀️", colour: "#f5c574", label: "Happy" },
        good:  { emoji: "🌷", colour: "#efa6c2", label: "Good" },
        okay:  { emoji: "☁️", colour: "#a8cdbb", label: "Okay" },
        sad:   { emoji: "🌧️", colour: "#b8c5e5", label: "Sad" },
        tired: { emoji: "🌙", colour: "#c9b4df", label: "Tired" }
    };

    const details = weeklyMoodDetails[mood];

    if (todayDot && details) {

        todayDot.textContent = details.emoji;

        todayDot.style.setProperty(
            "--mood-colour", details.colour
        );

        todayDot.setAttribute("aria-label", details.label);
        todayDot.title = details.label;

        todayDot.animate(
            [
                { transform: "scale(0.8)" },
                { transform: "scale(1.15)" },
                { transform: "scale(1)" }
            ],
            {
                duration: window.matchMedia(
                    "(prefers-reduced-motion: reduce)"
                ).matches ? 0 : 350,
                easing: "ease-out"
            }
        );

    }

} else {

    moodResponse.textContent =
        result.message || "Unable to save your mood. Please try again.";

}

} catch (error) {

                moodResponse.textContent =
                    "Something went wrong. Please try again. ♡";

                console.error(error);

            } finally {

                moodButtons.forEach(btn => btn.disabled = false);

            }

        });

    });

}



/* ========================================
   OTOT HEART NAVIGATION
======================================== */

const heartToggle = document.getElementById("heartToggle");
const heartMenu = document.getElementById("heartMenu");
const heartNav = document.querySelector(".heart-nav");

if (heartToggle && heartMenu && heartNav) {

    // Opens or closes the menu
    function setHeartMenu(isOpen) {
        heartNav.classList.toggle("open", isOpen);

        heartToggle.setAttribute(
            "aria-expanded",
            String(isOpen)
        );

        heartToggle.setAttribute(
            "aria-label",
            isOpen ? "Close navigation menu" : "Open navigation menu"
        );

        // Prevent keyboard access while hidden
        heartMenu.inert = !isOpen;
    }

    // Start with the menu closed
    setHeartMenu(false);

    // Click the heart to toggle the menu
    heartToggle.addEventListener("click", () => {
        const isOpen = heartNav.classList.contains("open");
        setHeartMenu(!isOpen);
    });

    // Close when clicking outside the menu
    document.addEventListener("click", (event) => {
        if (!heartNav.contains(event.target)) {
            setHeartMenu(false);
        }
    });

    // Close when Escape is pressed
    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" &&
            heartNav.classList.contains("open")) {

            setHeartMenu(false);
            heartToggle.focus();
        }
    });
}


// ========================================
// QUIET CORNER — LETTER WRITING MODAL
// ========================================

const letterModal = document.getElementById("letter-modal");
const openLetterBtn = document.getElementById("open-letter-btn");
const closeLetterBtn = document.getElementById("close-letter-btn");

if (letterModal && openLetterBtn && closeLetterBtn) {

    // Open the letter-writing interface
    openLetterBtn.addEventListener("click", () => {
        letterModal.showModal();
    });

    // Close the interface
    closeLetterBtn.addEventListener("click", () => {
        letterModal.close();
    });

    // Set the earliest unlock date to tomorrow
    const unlockDate = document.getElementById("unlock-date");

    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);

    const year = tomorrow.getFullYear();
    const month = String(tomorrow.getMonth() + 1).padStart(2, "0");
    const day = String(tomorrow.getDate()).padStart(2, "0");

    unlockDate.min = `${year}-${month}-${day}`;

}

// WASHED ASHORE — FILTER BOTTLES

(() => {
    const filters = document.querySelectorAll(".beach-filter");
    const bottles = document.querySelectorAll(".collected-bottle");
    const emptyMessage = document.getElementById("beach-filter-empty");

    if (!filters.length || !emptyMessage) return;

    filters.forEach(button => {
        button.addEventListener("click", () => {
            const filter = button.dataset.filter;
            let visibleCount = 0;

            filters.forEach(btn => {
                btn.classList.remove("active");
                btn.setAttribute("aria-pressed", "false");
            });

            button.classList.add("active");
            button.setAttribute("aria-pressed", "true");

            bottles.forEach(bottle => {
                const status = bottle.dataset.status;
                const reply = bottle.dataset.reply;

                const matches =
                    filter === "all" ||
                    filter === status ||
                    (
                        filter === "awaiting" &&
                        reply === "request_reply" &&
                        status !== "replied"
                    );

                bottle.hidden = !matches;

                if (matches) visibleCount++;
            });

            emptyMessage.hidden =
                visibleCount > 0 || bottles.length === 0;
        });
    });
})();

// ========================================
// PERSONAL SANCTUARY — GENTLE REMINDERS
// ========================================

(() => {

    const reminderText = document.getElementById(
        "sanctuary-reminder-text"
    );

    const reminderButton = document.getElementById(
        "next-reminder"
    );

    if (!reminderText || !reminderButton) return;

    const reminders = [
        "You don't have to figure everything out today.",
        "There is no deadline for becoming yourself.",
        "You are allowed to begin again.",
        "Rest is a part of the journey, too.",
        "Not every moment needs to be productive.",
        "Some days are simply meant to be lived.",
        "Take today at your own pace.",
        "You can grow without rushing.",
        "Your feelings deserve space, not judgment.",
        "It's okay to ask for help.",
        "Celebrate the things nobody else sees.",
        "You don't need all the answers to move forward.",
        "Make room for the things that bring you joy.",
        "A difficult day doesn't define your entire story.",
        "You are allowed to change your mind.",
        "There is beauty in ordinary moments.",
        "You can be a work in progress and still be proud.",
        "Give yourself the patience you give others.",
        "Tomorrow is another opportunity, not an obligation.",
        "You don't have to earn your rest.",
        "Let yourself enjoy something without a reason.",
        "Your worth isn't measured by your productivity.",
        "You can take things one moment at a time.",
        "There is room for both joy and uncertainty.",
        "Today doesn't have to be perfect to matter.",
        "Growing sometimes means slowing down.",
        "It's okay to need time.",
        "Notice something beautiful about today.",
        "You are allowed to set boundaries.",
        "One today, one tomorrow. That's enough."
    ];

    let currentReminder = -1;

    reminderText.setAttribute("aria-live", "polite");

    function showReminder(animate = true) {

        let nextReminder;

        do {
            nextReminder = Math.floor(
                Math.random() * reminders.length
            );
        } while (nextReminder === currentReminder);

        currentReminder = nextReminder;

        reminderText.textContent = reminders[currentReminder];

        if (
            animate &&
            !window.matchMedia(
                "(prefers-reduced-motion: reduce)"
            ).matches
        ) {

            reminderText.animate(
                [
                    {
                        opacity: 0,
                        transform: "translateY(5px)"
                    },
                    {
                        opacity: 1,
                        transform: "translateY(0)"
                    }
                ],
                {
                    duration: 400,
                    easing: "ease-out"
                }
            );

        }

    }

    // Display a random reminder when the page loads
    showReminder(false);

    // Display another reminder when clicked
    reminderButton.addEventListener("click", () => {
        showReminder();
    });

})();