document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById("otot-index-nav");
    const toggle = document.getElementById("index-toggle");
    const arrow = document.getElementById("index-arrow");

    if (!sidebar || !toggle || !arrow) return;

    const mobile = window.matchMedia("(max-width: 768px)");

    // Retrieve the saved navigation preference
    let savedState = null;

    try {
        savedState = localStorage.getItem("otot-sidebar");
    } catch (error) {
        console.warn("Sidebar preference unavailable.");
    }

    // Default to collapsed on mobile
    let collapsed = mobile.matches || savedState === "collapsed";

    function updateSidebar() {

        sidebar.classList.toggle("is-collapsed", collapsed);

        arrow.textContent = collapsed ? "›" : "‹";

        toggle.setAttribute("aria-expanded", String(!collapsed));

        toggle.setAttribute(
            "aria-label",
            collapsed ? "Expand navigation" : "Collapse navigation"
        );
    }

    // Apply initial state
    updateSidebar();

    // Toggle sidebar
    toggle.addEventListener("click", function () {

        collapsed = !collapsed;

        updateSidebar();

        try {
            localStorage.setItem(
                "otot-sidebar",
                collapsed ? "collapsed" : "expanded"
            );
        } catch (error) {
            console.warn("Unable to save sidebar preference.");
        }
    });

    // Collapse when Escape is pressed
    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape" && !collapsed) {
            collapsed = true;
            updateSidebar();
        }
    });

    // Adjust when switching to mobile
    mobile.addEventListener("change", function (event) {

        if (event.matches) {
            collapsed = true;
            updateSidebar();
        }
    });

});
