
(() => {

    const ticket = document.getElementById("permission-ticket");
    const button = document.getElementById("permission-btn");
    const message = document.getElementById("permission-message");
    const ticketNumber = document.getElementById("ticket-number");

    if (!ticket || !button || !message || !ticketNumber) return;

    // Our little collection of permission slips

    const permissions = [

        "Have an ordinary day without feeling guilty about it.",
        "Rest without having to earn it.",
        "Be a beginner at something.",
        "Change your mind.",
        "Ask for a little help.",
        "Celebrate the smallest accomplishments.",
        "Take things one day at a time.",
        "Make something without making it perfect.",
        "Enjoy your own company.",
        "Set a healthy boundary.",
        "Have a slow morning.",
        "Feel more than one emotion at once.",
        "Start over.",
        "Be proud of how far you've come.",
        "Make time for the things you love.",
        "Not have everything figured out.",
        "Say no respectfully.",
        "Make mistakes and learn from them.",
        "Reach out to someone you trust.",
        "Try something new.",
        "Enjoy something just because you like it.",
        "Take a break from your screen.",
        "Leave some things for tomorrow.",
        "Give yourself room to grow.",
        "Be a work in progress.",
        "Celebrate without comparing yourself to others.",
        "Spend time doing something creative.",
        "Let yourself be excited about little things.",
        "Take your time.",
        "Treat yourself with kindness."

    ];

    let currentPermission = 0;
    let serialNumber = 1;

    // Choose a different permission slip

    function generatePermission() {

        let newPermission;

        do {

            newPermission = Math.floor(
                Math.random() * permissions.length
            );

        } while (newPermission === currentPermission);

        currentPermission = newPermission;

        serialNumber++;

        message.textContent =
            permissions[currentPermission];

        ticketNumber.textContent =
            "№ " + String(serialNumber).padStart(3, "0");

    }

    // Dispense a new ticket

    button.addEventListener("click", () => {

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        if (reducedMotion) {

            generatePermission();
            return;

        }

        button.disabled = true;
        button.textContent = "Dispensing a little kindness...";

        // Retract the old ticket

        ticket.classList.add("retracting");

        setTimeout(() => {

            ticket.classList.remove("retracting");

            generatePermission();

            // Dispense the new ticket

            ticket.classList.add("dispensing");

            setTimeout(() => {

                ticket.classList.remove("dispensing");

                button.disabled = false;

                button.textContent =
                    "Dispense a little kindness ↻";

            }, 550);

        }, 350);

    });

})();
