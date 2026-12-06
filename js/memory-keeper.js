document.addEventListener("DOMContentLoaded", () => {

    const keeper = document.querySelector(".memory-keeper");

    if (!keeper) return;

    // ========================================
    // JOURNAL TABS
    // ========================================

    const tabs = keeper.querySelectorAll(".keeper-tabs a");
    const panels = keeper.querySelectorAll("[data-keeper-panel]");

    function showPanel(panelName) {

        panels.forEach(panel => {
            panel.hidden =
                panel.dataset.keeperPanel !== panelName;
        });

        tabs.forEach(tab => {

            const active =
                tab.dataset.keeperTab === panelName;

            tab.classList.toggle("active", active);

            if (active) {
                tab.setAttribute("aria-current", "true");
            } else {
                tab.removeAttribute("aria-current");
            }

        });
    }

    function handleHash() {

        const hash = window.location.hash;

        if (hash.startsWith("#memory-")) {

            showPanel("archive");

            const memory = document.getElementById(
                hash.substring(1)
            );

            if (memory) {

                const details = memory.querySelector("details");

                if (details) {
                    details.open = true;
                }

                memory.scrollIntoView({
                    block: "start"
                });

            }

        } else if (hash === "#saved-entries") {

            showPanel("archive");

        } else {

            showPanel("write");

        }
    }

    keeper.querySelectorAll("[data-keeper-tab]").forEach(link => {

        link.addEventListener("click", () => {
            showPanel(link.dataset.keeperTab);
        });

    });

    keeper.querySelectorAll("[data-memory-link]").forEach(link => {

        link.addEventListener("click", () => {
            showPanel("archive");
        });

    });

    window.addEventListener("hashchange", handleHash);

    handleHash();

    // ========================================
    // STATIONERY COLOURS
    // ========================================

    const notebook = document.getElementById("keeper-notebook");

    const paperButtons = keeper.querySelectorAll(
        ".keeper-swatches button"
    );

    paperButtons.forEach(button => {

        button.addEventListener("click", () => {

            notebook.dataset.paper = button.dataset.paper;

            paperButtons.forEach(item => {
                item.setAttribute(
                    "aria-pressed",
                    String(item === button)
                );
            });

        });

    });

    // ========================================
    // DECORATIVE STICKERS
    // ========================================

    const pageSticker = document.getElementById(
        "keeper-page-sticker"
    );

    const stickerButtons = keeper.querySelectorAll(
        ".keeper-stickers button"
    );

    stickerButtons.forEach(button => {

        button.addEventListener("click", () => {

            pageSticker.textContent = button.dataset.sticker;

            stickerButtons.forEach(item => {
                item.setAttribute(
                    "aria-pressed",
                    String(item === button)
                );
            });

        });

    });

    // ========================================
    // WRITING PROMPTS
    // ========================================

    const prompts = [
        "What made today memorable?",
        "What is something you appreciated today?",
        "What song would describe your day?",
        "What would you like to remember about today?",
        "What are you looking forward to?",
        "What made you laugh recently?",
        "Describe today in three words.",
        "What is something you learned today?",
        "What colour would you give today, and why?",
        "What made you feel comfortable today?",
        "What is something you are proud of?",
        "What would your future self enjoy reading?",
        "Describe your ideal peaceful afternoon.",
        "What is a memory that makes you happy?",
        "What is something you want to try?",
        "What inspired you recently?",
        "What would you name this chapter of your life?",
        "What is something you enjoy about yourself?",
        "What would make tomorrow more enjoyable?",
        "If today were a movie, what would its title be?",
        "What is something kind someone did for you?",
        "Where does your imagination take you?",
        "What is a moment you wish you could photograph?",
        "What is something you would like to celebrate?",
        "What is on your mind right now?"
    ];

    const promptText = document.getElementById(
        "keeper-prompt-text"
    );

    const shuffleButton = document.getElementById(
        "keeper-shuffle"
    );

    let currentPrompt = 0;

    promptText.setAttribute("aria-live", "polite");

    shuffleButton.addEventListener("click", () => {

        let nextPrompt;

        do {

            nextPrompt = Math.floor(
                Math.random() * prompts.length
            );

        } while (nextPrompt === currentPrompt);

        currentPrompt = nextPrompt;

        promptText.textContent = prompts[currentPrompt];

    });

    // ========================================
    // LIVE WORD COUNTER
    // ========================================

    const journalContent = document.getElementById(
        "journal-content"
    );

    const wordCounter = document.getElementById(
        "keeper-word-count"
    );

    function updateWordCount() {

        const content = journalContent.value.trim();

        const count = content === ""
            ? 0
            : content.split(/\s+/).length;

        wordCounter.textContent =
            count + (count === 1 ? " word" : " words");

    }

    journalContent.addEventListener(
        "input",
        updateWordCount
    );

    updateWordCount();

});

// ========================================
// DELETE MEMORY CONFIRMATION
// ========================================

document.addEventListener("DOMContentLoaded", () => {

    const modal = document.getElementById(
        "delete-memory-modal"
    );

    const cancelButton = document.getElementById(
        "cancel-memory-delete"
    );

    const confirmButton = document.getElementById(
        "confirm-memory-delete"
    );

    const deleteForms = document.querySelectorAll(
        ".keeper-delete-form"
    );

    if (!modal || !cancelButton || !confirmButton) return;

    let selectedForm = null;

    deleteForms.forEach(form => {

        form.addEventListener("submit", event => {

            event.preventDefault();

            selectedForm = form;

            modal.showModal();

            cancelButton.focus();

        });

    });

    cancelButton.addEventListener("click", () => {

        modal.close();

    });

    confirmButton.addEventListener("click", () => {

        if (selectedForm) {

            HTMLFormElement.prototype.submit.call(
                selectedForm
            );

        }

    });

    modal.addEventListener("close", () => {

        selectedForm = null;

    });

});