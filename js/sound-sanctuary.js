
(() => {

    const sanctuary = document.getElementById("sound-sanctuary");

    if (!sanctuary) return;

    // Player elements

    const audio = document.getElementById("sanctuary-audio");
    const vinyl = document.getElementById("vinyl-record");
    const label = document.getElementById("vinyl-label");
    const tonearm = document.getElementById("tonearm");
    const light = document.getElementById("turntable-light");

    const title = document.getElementById("sound-title");
    const description = document.getElementById("sound-description");
    const status = document.getElementById("sound-status");

    const playButton = document.getElementById("sound-play");
    const prevButton = document.getElementById("sound-prev");
    const nextButton = document.getElementById("sound-next");
    const volumeSlider = document.getElementById("sound-volume");

    const trackButtons = sanctuary.querySelectorAll(".sound-track");

    // Our little sound collection

    const tracks = [

        {
            title: "🌧️ Rainy afternoons",
            description: "Gentle rainfall",
            file: "audio/rain.mp3",
            colour: "#eaa5c1"
        },

        {
            title: "🌊 Somewhere by the sea",
            description: "Soft ocean waves",
            file: "audio/ocean.mp3",
            colour: "#9bd9cf"
        },

        {
            title: "🌿 Between the trees",
            description: "Forest ambience",
            file: "audio/forest.mp3",
            colour: "#d5dfad"
        },

        {
            title: "🕯️ A little warmth",
            description: "Crackling fireplace",
            file: "audio/fireplace.mp3",
            colour: "#f7be86"
        },

        {
            title: "🌙 When the world sleeps",
            description: "Night ambience",
            file: "audio/night.mp3",
            colour: "#c7b7e5"
        }

    ];

    let currentTrack = 0;
    let playbackRequest = 0;

    // Set initial volume

    audio.volume = Number(volumeSlider.value) / 100;
    audio.loop = true;

    // Update the appearance of the record player

    function updatePlayer(isPlaying) {

        vinyl.classList.toggle("playing", isPlaying);
        tonearm.classList.toggle("playing", isPlaying);
        light.classList.toggle("playing", isPlaying);

        playButton.textContent = isPlaying ? "❚❚" : "▶";

        playButton.setAttribute(
            "aria-label",
            isPlaying ? "Pause sound" : "Play sound"
        );

        trackButtons.forEach((button, index) => {

            const selected = index === currentTrack;

            button.classList.toggle("active", selected);

            button.setAttribute(
                "aria-pressed",
                String(selected)
            );

            button.querySelector(".track-icon").textContent =
                selected && isPlaying ? "❚❚" : "▶";

        });

    }

    // Load a sound

    function loadTrack(index) {

        playbackRequest++;

        audio.pause();

        currentTrack =
            (index + tracks.length) % tracks.length;

        const track = tracks[currentTrack];

        audio.src = track.file;

        title.textContent = track.title;
        description.textContent = track.description;

        label.style.backgroundColor = track.colour;

        status.textContent = "";

        updatePlayer(false);

    }

    // Play the selected sound

    async function playSound() {

        const request = ++playbackRequest;

        status.textContent = "Loading your little soundtrack...";

        try {

            await audio.play();

            if (request !== playbackRequest) return;

            status.textContent = "Enjoy your little moment. ♡";

        } catch (error) {

            if (request !== playbackRequest) return;

            updatePlayer(false);

            status.textContent =
                "Couldn't play this sound. Please check the audio file.";

            console.error(error);

        }

    }

    // Play or pause

    function togglePlayback() {

        if (audio.paused) {

            playSound();

        } else {

            playbackRequest++;

            audio.pause();

            status.textContent = "Taking a little pause. ♡";

        }

    }

    playButton.addEventListener("click", togglePlayback);

    // Previous and next sounds

    function changeTrack(index) {

        const wasPlaying = !audio.paused;

        loadTrack(index);

        if (wasPlaying) {
            playSound();
        }

    }

    prevButton.addEventListener("click", () => {

        changeTrack(currentTrack - 1);

    });

    nextButton.addEventListener("click", () => {

        changeTrack(currentTrack + 1);

    });

    // Select a sound from the collection

    trackButtons.forEach(button => {

        button.addEventListener("click", () => {

            const index = Number(button.dataset.track);

            if (index === currentTrack) {

                togglePlayback();

            } else {

                loadTrack(index);
                playSound();

            }

        });

    });

    // Volume control

    volumeSlider.addEventListener("input", () => {

        audio.volume = Number(volumeSlider.value) / 100;

    });

    // Synchronise animations with audio playback

    audio.addEventListener("playing", () => {

        updatePlayer(true);

    });

    audio.addEventListener("pause", () => {

        updatePlayer(false);

    });

    audio.addEventListener("waiting", () => {

        updatePlayer(false);

    });

    audio.addEventListener("error", () => {

        updatePlayer(false);

        status.textContent =
            "This sound is unavailable. Check the audio file.";

    });

    // Initialise without autoplay

    loadTrack(0);

})();
