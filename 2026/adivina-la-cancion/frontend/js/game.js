// =========================
// TIEMPOS DE FRAGMENTOS
// =========================

export const snippetTimes = [
    0.5,
    1,
    3,
    5,
    10,
    15
];


// =========================
// ESTADO DEL JUEGO
// =========================

let currentSnippetIndex = 0;

let score = 0;

let lives = 3;


// =========================
// GETTERS
// =========================

export function getCurrentSnippetTime() {

    return snippetTimes[currentSnippetIndex];

}

export function getScore() {

    return score;

}

export function getLives() {

    return lives;

}


// =========================
// SIGUIENTE FRAGMENTO
// =========================

export function nextSnippet() {

    if (currentSnippetIndex < snippetTimes.length - 1) {

        currentSnippetIndex++;

        return snippetTimes[currentSnippetIndex];

    }

    return null;

}


// =========================
// RESET SNIPPETS
// =========================

export function resetSnippets() {

    currentSnippetIndex = 0;

}


// =========================
// SCORE
// =========================

export function addScore(points = 100) {

    score += points;

    return score;

}

export function resetScore() {

    score = 0;

}


// =========================
// VIDAS
// =========================

export function loseLife() {

    if (lives > 0) {

        lives--;

    }

    return lives;

}

export function resetLives() {

    lives = 3;

}


// =========================
// RESET TOTAL
// =========================

export function resetGame() {

    resetSnippets();

    resetScore();

    resetLives();

}


// =========================
// VALIDACIÓN
// =========================

export function normalizeText(text) {

    return text
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .trim();

}


export function isCorrectGuess(
    userGuess,
    correctSong
) {

    const normalize = (text) => {

        return text
            .toLowerCase()

            // sacar feat
            .replace(/\(feat\..*?\)/gi, "")
            .replace(/\(ft\..*?\)/gi, "")

            // sacar remix
            .replace(/\(remix.*?\)/gi, "")

            // sacar remastered
            .replace(/\(remaster.*?\)/gi, "")

            // sacar símbolos
            .replace(/[^\w\s]/g, "")

            .trim();

    };

    const guess =
        normalize(userGuess);

    const song =
        normalize(correctSong);

    return (
        guess === song ||
        song.includes(guess)
    );

}