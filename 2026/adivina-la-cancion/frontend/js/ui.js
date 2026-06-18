// =========================
// ELEMENTOS
// =========================

const homeScreen =
    document.querySelector(".home-screen");

const modesSection =
    document.querySelector(".modes-section");

const gameScreen =
    document.querySelector(".game-screen");

const songCover =
    document.getElementById("songCover");

const snippetText =
    document.getElementById("currentSnippet");

const livesValue =
    document.getElementById("livesValue");

const scoreValue =
    document.getElementById("scoreValue");

const toast =
    document.getElementById("toast");

const toastText =
    document.getElementById("toastText");


// =========================
// START GAME SCREEN
// =========================

export function startGameScreen() {

    homeScreen.classList.add("hidden");

    modesSection.classList.add("hidden");

    gameScreen.classList.remove("hidden");

}


// =========================
// COVER
// =========================

export function updateCover(coverUrl) {

    songCover.src = coverUrl;

}


// =========================
// SNIPPET TEXT
// =========================

export function updateSnippetText(seconds) {

    snippetText.textContent =
        `${seconds} segundos`;

}


// =========================
// LIVES
// =========================

export function updateLives(lives) {

    livesValue.textContent = lives;

}


// =========================
// SCORE
// =========================

export function updateScore(score) {

    scoreValue.textContent = score;

}


// =========================
// TOAST
// =========================

export function showToast(
    message,
    type = "success"
) {

    toastText.textContent =
        message;

    toast.className =
        `toast ${type}`;

    toast.classList.remove("hidden");

    setTimeout(() => {

        toast.classList.add("hidden");

    }, 1200);

}