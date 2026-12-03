// ========================================
// MY SPACE — FOLDER NAVIGATION
// ========================================

(function () {

    const folder = document.getElementById("personal-folder");

    if (!folder) return;

    const tabs = folder.querySelectorAll(".folder-tab");
    const pages = folder.querySelectorAll(".folder-page");
    const editLink = folder.querySelector(".profile-edit-link");
    const pageNumber = document.getElementById("folder-page-number");

    const pageNumbers = {
        about: "01",
        details: "02",
        privacy: "03",
        account: "04"
    };

    function switchTab(tabName) {

        if (!Object.hasOwn(pageNumbers, tabName)) return;

        // Change the folder colour
        folder.dataset.activeTab = tabName;

        // Update active tab
        tabs.forEach(tab => {

            const isActive = tab.dataset.tab === tabName;

            tab.classList.toggle("active", isActive);
            tab.setAttribute("aria-pressed", String(isActive));

        });

        // Display the selected page
        pages.forEach(page => {

            const isActive = page.id === `panel-${tabName}`;

            page.hidden = !isActive;
            page.classList.toggle("active", isActive);

        });

        // Update the folder page number
        pageNumber.textContent = `${pageNumbers[tabName]} — 04`;

    }

    // Folder tab buttons
    tabs.forEach(tab => {

        tab.addEventListener("click", () => {
            switchTab(tab.dataset.tab);
        });

    });

    // Edit profile shortcut
    if (editLink) {

        editLink.addEventListener("click", () => {

            switchTab("details");

            folder.querySelector(".tab-details").focus();

        });

    }

    // Default folder page
    switchTab("about");

})();

// ========================================
// MY SPACE — LIVE PROFILE PREVIEW
// ========================================

(function () {

    const form = document.querySelector(".profile-customisation-form");

    if (!form) return;

    const displayName = document.getElementById("display-name");
    const avatarPreview = document.getElementById("avatar-preview");
    const previewInitial = document.getElementById("preview-initial");
    const previewName = document.getElementById("preview-name");

    const bio = document.getElementById("profile-bio");
    const bioCounter = document.getElementById("bio-counter");

    const colours = form.querySelectorAll(
        'input[name="profile_colour"]'
    );

    const patterns = form.querySelectorAll(
        'input[name="avatar_pattern"]'
    );

    const patternClasses = [
        "pattern-gingham",
        "pattern-polka-dots",
        "pattern-stripes",
        "pattern-stars",
        "pattern-plain"
    ];

    // Update display name and monogram

    function updateName() {

        const name = displayName.value.trim();

        const initial = Array.from(name)[0] || "?";

        previewInitial.textContent = initial.toUpperCase();

        previewName.textContent = name
            ? `${name} ♡`
            : "Your name ♡";

    }

    displayName.addEventListener("input", updateName);

    // Update signature colour

    colours.forEach(colour => {

        colour.addEventListener("change", () => {

            if (colour.checked) {

                avatarPreview.style.setProperty(
                    "--profile-colour",
                    colour.value
                );

            }

        });

    });

    // Update paper pattern

    patterns.forEach(pattern => {

        pattern.addEventListener("change", () => {

            if (pattern.checked) {

                avatarPreview.classList.remove(...patternClasses);

                avatarPreview.classList.add(
                    `pattern-${pattern.value}`
                );

            }

        });

    });

    // Biography character counter

    function updateBioCounter() {

        bioCounter.textContent = `${bio.value.length}/250`;

    }

    bio.addEventListener("input", updateBioCounter);

    // Initialise preview

    updateName();
    updateBioCounter();

})();