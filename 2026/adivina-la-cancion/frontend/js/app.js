// =========================
// IMPORTS
// =========================

import {
    getDeezerArtistTracks
} from "./deezer.js";

import {
    isCorrectGuess
} from "./game.js";

import {
    startGameScreen,
    updateCover,
    updateSnippetText,
    updateLives,
    updateScore,
    showToast
} from "./ui.js";


// =========================
// ELEMENTOS
// =========================

const playButton =
    document.getElementById("playButton");

const artistInput =
    document.getElementById("artistInput");

const guessInput =
    document.getElementById("guessInput");

const snippetButton =
    document.getElementById("snippetButton");

const moreTimeButton =
    document.getElementById("moreTimeButton");

const skipButton =
    document.getElementById("skipButton");

const audioPlayer =
    document.getElementById("audioPlayer");


// =========================
// VARIABLES
// =========================

let tracks = [];

let currentTrack = null;

let currentSnippetIndex = 0;

let score = 0;

let lives = 3;


// tiempos
const snippetTimes = [
    0.1,
    1,
    3,
    5,
    10,
    15
];


// =========================
// START GAME
// =========================

playButton.addEventListener(
    "click",
    async () => {

        const artist =
            artistInput.value.trim();

        if (!artist) {

            alert(
                "Escribí un artista."
            );

            return;

        }

        console.log(
            "Cargando artista..."
        );

        tracks =
            await getDeezerArtistTracks(
                artist
            );

        if (!tracks.length) {

            alert(
                "No se encontraron canciones."
            );

            return;

        }

        startGameScreen();

        loadRandomTrack();

    }
);


// =========================
// RANDOM TRACK
// =========================

function loadRandomTrack() {

    // reset snippet
    currentSnippetIndex = 0;

    updateSnippetText(
        snippetTimes[currentSnippetIndex]
    );

    // limpiar input
    guessInput.value = "";

    // random track
    currentTrack =
        tracks[
            Math.floor(
                Math.random() *
                tracks.length
            )
        ];

    // portada
    updateCover(
        currentTrack.cover
    );

    // reset audio
    audioPlayer.pause();

    audioPlayer.currentTime = 0;

    audioPlayer.src =
        currentTrack.preview;

}


// =========================
// PLAY SNIPPET
// =========================

snippetButton.addEventListener(
    "click",
    () => {

        if (!currentTrack) return;

        playSnippet();

    }
);


function playSnippet() {

    const duration =
        snippetTimes[
            currentSnippetIndex
        ];

    audioPlayer.currentTime = 0;

    audioPlayer.play();

    setTimeout(() => {

        audioPlayer.pause();

    }, duration * 1000);

}


// =========================
// MORE TIME
// =========================

moreTimeButton.addEventListener(
    "click",
    () => {

        if (
            currentSnippetIndex <
            snippetTimes.length - 1
        ) {

            currentSnippetIndex++;

            updateSnippetText(
                snippetTimes[
                    currentSnippetIndex
                ]
            );

        }

    }
);


// =========================
// SKIP
// =========================

skipButton.addEventListener(
    "click",
    () => {

        showToast(
            `Skip — ${currentTrack.title}`,
            "error"
        );

        setTimeout(() => {

            loadRandomTrack();

        }, 1000);

    }
);


// =========================
// GUESS
// =========================

guessInput.addEventListener(
    "keydown",
    (event) => {

        if (
            event.key !== "Enter"
        ) return;

        if (!currentTrack) return;

        const guess =
            guessInput.value.trim();

        const correct =
            isCorrectGuess(
                guess,
                currentTrack.title
            );

        if (correct) {

            score++;

            updateScore(score);

            showToast(
                "¡Correcto!",
                "success"
            );

            setTimeout(() => {

                loadRandomTrack();

            }, 1000);

        } else {

            lives--;

            updateLives(lives);

            showToast(
                `Incorrecto — ${currentTrack.title}`,
                "error"
            );

            if (lives <= 0) {

                setTimeout(() => {

                    alert(
                        `Game Over\nPuntaje: ${score}`
                    );

                    location.reload();

                }, 1200);

                return;

            }

            setTimeout(() => {

                loadRandomTrack();

            }, 1000);

        }

    }
);