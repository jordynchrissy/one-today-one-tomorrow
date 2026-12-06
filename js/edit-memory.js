document.addEventListener("DOMContentLoaded", () => {

    const content = document.getElementById(
        "journal-content"
    );

    const counter = document.getElementById(
        "keeper-word-count"
    );

    if (!content || !counter) return;

    function updateWordCount() {

        const text = content.value.trim();

        const count = text === ""
            ? 0
            : text.split(/\s+/).length;

        counter.textContent =
            count + (count === 1 ? " word" : " words");

    }

    content.addEventListener("input", updateWordCount);

    updateWordCount();

});