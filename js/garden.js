document.addEventListener("DOMContentLoaded", () => {

    const garden = document.querySelector(".garden-page");

    if (!garden) return;

    const days = garden.querySelectorAll(".garden-day");
    const flowers = garden.querySelectorAll(".garden-flower");

    const selectedIcon = document.getElementById(
        "garden-selected-icon"
    );

    const selectedDate = document.getElementById(
        "garden-selected-date"
    );

    const selectedMood = document.getElementById(
        "garden-selected-mood"
    );

    const selectedDescription = document.getElementById(
        "garden-selected-description"
    );

    // ========================================
    // SELECT A DAY
    // ========================================

    function selectDay(index) {

        const day = days[index];

        if (!day) return;

        // Update selected day button

        days.forEach((button, i) => {

            button.setAttribute(
                "aria-pressed",
                String(i === index)
            );

        });

        // Highlight the corresponding flower

        flowers.forEach((flower, i) => {

            flower.classList.toggle(
                "is-selected",
                i === index
            );

        });

        // Update the selected day's information

        selectedIcon.textContent = day.dataset.emoji;

        selectedIcon.style.backgroundColor =
            day.dataset.colour;

        selectedDate.textContent = day.dataset.date;

        selectedMood.textContent = day.dataset.mood;

        selectedDescription.textContent =
            day.dataset.mood === "No check-in"
                ? "No mood recorded for this day."
                : "A flower from your daily check-in.";

    }

    // ========================================
    // CLICKABLE DAY BUTTONS
    // ========================================

    days.forEach((day, index) => {

        day.addEventListener("click", () => {

            selectDay(index);

        });

    });

    // ========================================
    // CLICKABLE FLOWERS
    // ========================================

    flowers.forEach(flower => {

        flower.addEventListener("click", () => {

            const index = Number(
                flower.dataset.flowerIndex
            );

            selectDay(index);

        });

    });

    // ========================================
    // KEYBOARD NAVIGATION
    // ========================================

    days.forEach((day, index) => {

        day.addEventListener("keydown", event => {

            let nextIndex = index;

            if (event.key === "ArrowRight") {

                nextIndex = (index + 1) % days.length;

            } else if (event.key === "ArrowLeft") {

                nextIndex =
                    (index - 1 + days.length) % days.length;

            } else {

                return;

            }

            event.preventDefault();

            selectDay(nextIndex);

            days[nextIndex].focus();

        });

    });

    // Select today's flower automatically

    selectDay(days.length - 1);

});