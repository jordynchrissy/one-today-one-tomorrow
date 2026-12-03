
(() => {

    const canvas = document.getElementById("doodle-canvas");

    if (!canvas) return;

    const ctx = canvas.getContext("2d");

    if (!ctx) return;

    // Drawing controls

    const colours = document.querySelectorAll(".doodle-colour");
    const customColour = document.getElementById("doodle-custom-colour");
    const brushSlider = document.getElementById("doodle-brush-size");
    const brushValue = document.getElementById("brush-size-value");

    const penButton = document.getElementById("doodle-pen");
    const eraserButton = document.getElementById("doodle-eraser");
    const undoButton = document.getElementById("doodle-undo");
    const clearButton = document.getElementById("doodle-clear");
    const saveButton = document.getElementById("doodle-save");

    const status = document.getElementById("doodle-status");

    // Default drawing settings

    let currentColour = "#543044";
    let brushSize = 6;
    let isErasing = false;
    let activePointer = null;
    let lastPoint = null;

    const history = [];
    const maxHistory = 20;

    // Save the canvas before each new stroke

    function saveHistory() {

        history.push(
            ctx.getImageData(
                0, 0, canvas.width, canvas.height
            )
        );

        if (history.length > maxHistory) {
            history.shift();
        }

        undoButton.disabled = false;

    }

    // Switch between pen and eraser

    function setTool(eraser) {

        isErasing = eraser;

        penButton.classList.toggle("active", !eraser);
        eraserButton.classList.toggle("active", eraser);

        penButton.setAttribute(
            "aria-pressed", String(!eraser)
        );

        eraserButton.setAttribute(
            "aria-pressed", String(eraser)
        );

        canvas.classList.toggle("erasing", eraser);

    }

    // Select a palette colour

    colours.forEach(button => {

        button.addEventListener("click", () => {

            currentColour = button.dataset.colour;

            colours.forEach(colour => {

                colour.classList.remove("active");
                colour.setAttribute("aria-pressed", "false");

            });

            button.classList.add("active");
            button.setAttribute("aria-pressed", "true");

            customColour.parentElement.classList.remove("active");

            setTool(false);

        });

    });

    // Custom colour picker

    customColour.addEventListener("input", () => {

        currentColour = customColour.value;

        colours.forEach(button => {

            button.classList.remove("active");
            button.setAttribute("aria-pressed", "false");

        });

        customColour.parentElement.classList.add("active");

        setTool(false);

    });

    // Adjust brush size

    brushSlider.addEventListener("input", () => {

        brushSize = Number(brushSlider.value);

        brushValue.textContent = brushSize + " px";

    });

    // Calculate accurate drawing coordinates

    function getPosition(event) {

        const rect = canvas.getBoundingClientRect();

        return {

            x: (event.clientX - rect.left) *
                (canvas.width / rect.width),

            y: (event.clientY - rect.top) *
                (canvas.height / rect.height)

        };

    }

    // Apply current brush settings

    function applyBrush() {

        ctx.globalCompositeOperation = isErasing
            ? "destination-out"
            : "source-over";

        ctx.strokeStyle = currentColour;
        ctx.fillStyle = currentColour;

        ctx.lineWidth = brushSize;
        ctx.lineCap = "round";
        ctx.lineJoin = "round";

    }

    // Begin drawing

    canvas.addEventListener("pointerdown", event => {

        if (activePointer !== null || event.button !== 0) {
            return;
        }

        event.preventDefault();

        saveHistory();

        activePointer = event.pointerId;

        canvas.setPointerCapture(event.pointerId);

        lastPoint = getPosition(event);

        applyBrush();

        // Allow single dots as well as lines

        ctx.beginPath();

        ctx.arc(
            lastPoint.x,
            lastPoint.y,
            brushSize / 2,
            0,
            Math.PI * 2
        );

        ctx.fill();

        status.textContent = "";

    });

    // Continue drawing

    canvas.addEventListener("pointermove", event => {

        if (event.pointerId !== activePointer) return;

        const point = getPosition(event);

        applyBrush();

        ctx.beginPath();

        ctx.moveTo(lastPoint.x, lastPoint.y);
        ctx.lineTo(point.x, point.y);

        ctx.stroke();

        lastPoint = point;

    });

    // Finish drawing

    function stopDrawing(event) {

        if (event.pointerId !== activePointer) return;

        activePointer = null;
        lastPoint = null;

        ctx.beginPath();

        if (canvas.hasPointerCapture(event.pointerId)) {

            canvas.releasePointerCapture(event.pointerId);

        }

    }

    canvas.addEventListener("pointerup", stopDrawing);
    canvas.addEventListener("pointercancel", stopDrawing);
    canvas.addEventListener("lostpointercapture", stopDrawing);

    // Pen and eraser buttons

    penButton.addEventListener("click", () => {

        setTool(false);

    });

    eraserButton.addEventListener("click", () => {

        setTool(true);

    });

    // Undo the previous stroke

    undoButton.addEventListener("click", () => {

        if (activePointer !== null || history.length === 0) {
            return;
        }

        const previousDrawing = history.pop();

        ctx.putImageData(previousDrawing, 0, 0);

        undoButton.disabled = history.length === 0;

        status.textContent = "One little step backwards. ♡";

    });

    // Clear the sketchbook

    clearButton.addEventListener("click", () => {

        if (activePointer !== null) return;

        const confirmed = confirm(
            "Ready for a fresh little canvas?"
        );

        if (!confirmed) return;

        saveHistory();

        ctx.clearRect(
            0, 0, canvas.width, canvas.height
        );

        status.textContent = "A fresh little beginning. ♡";

    });

    // Download the artwork as a PNG

    saveButton.addEventListener("click", () => {

        const exportCanvas = document.createElement("canvas");

        exportCanvas.width = canvas.width;
        exportCanvas.height = canvas.height;

        const exportCtx = exportCanvas.getContext("2d");

        if (!exportCtx) return;

        // Preserve the cream paper background

        exportCtx.fillStyle = "#fffaf0";

        exportCtx.fillRect(
            0, 0,
            exportCanvas.width,
            exportCanvas.height
        );

        // Add the user's artwork

        exportCtx.drawImage(canvas, 0, 0);

        exportCanvas.toBlob(blob => {

            if (!blob) {

                status.textContent =
                    "Couldn't prepare your doodle. Please try again.";

                return;

            }

            const url = URL.createObjectURL(blob);

            const link = document.createElement("a");

            link.download = "my-little-otot-doodle.png";
            link.href = url;

            document.body.appendChild(link);

            link.click();
            link.remove();

            setTimeout(() => {

                URL.revokeObjectURL(url);

            }, 1000);

            status.textContent =
                "Your little masterpiece is ready! ♡";

        }, "image/png");

    });

    // Initialise the sketchbook

    undoButton.disabled = true;

    setTool(false);

})();
