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

    // Open the requested folder page

const requestedTab = window.location.hash.substring(1);

switchTab(
    Object.hasOwn(pageNumbers, requestedTab)
        ? requestedTab
        : "about"
);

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

// ========================================
// MY SPACE — PASSWORD VISIBILITY
// ========================================

(function () {

    const toggle = document.getElementById(
        "show-privacy-passwords"
    );

    if (!toggle) return;

    const passwordFields = [
        document.getElementById("current-password"),
        document.getElementById("new-password"),
        document.getElementById("confirm-new-password")
    ];

    toggle.addEventListener("change", () => {

        passwordFields.forEach(field => {

            field.type = toggle.checked
                ? "text"
                : "password";

        });

    });

})();

// ========================================
// MY SPACE — ACCOUNT DELETION CONFIRMATION
// ========================================

(function () {

    const modal = document.getElementById(
        "delete-account-modal"
    );

    if (!modal) return;

    const openButton = document.getElementById(
        "open-delete-account"
    );

    const closeButton = document.getElementById(
        "close-delete-account"
    );

    const cancelButton = document.getElementById(
        "cancel-delete-account"
    );

    const form = modal.querySelector("form");

    openButton.addEventListener("click", () => {
        form.reset();
        modal.showModal();
    });

    closeButton.addEventListener("click", () => {
        modal.close();
    });

    cancelButton.addEventListener("click", () => {
        modal.close();
    });

    modal.addEventListener("close", () => {
        form.reset();
    });

})();

// Enable account deletion only after confirmation

(function () {

    const modal = document.getElementById(
        "delete-account-modal"
    );

    if (!modal) return;

    const password = document.getElementById(
        "delete-password"
    );

    const confirmation = document.getElementById(
        "delete-confirmation"
    );

    const deleteButton = document.getElementById(
        "confirm-delete-account"
    );

    function validateConfirmation() {

        deleteButton.disabled = !(
            password.value.length > 0 &&
            confirmation.value === "DELETE"
        );

    }

    password.addEventListener(
        "input",
        validateConfirmation
    );

    confirmation.addEventListener(
        "input",
        validateConfirmation
    );

    modal.addEventListener("close", () => {
        deleteButton.disabled = true;
    });

    validateConfirmation();

})();