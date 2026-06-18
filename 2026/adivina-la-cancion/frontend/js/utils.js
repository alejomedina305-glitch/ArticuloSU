// =========================
// SHUFFLE ARRAY
// =========================

export function shuffleArray(array) {

    const newArray = [...array];

    for (let i = newArray.length - 1; i > 0; i--) {

        const j = Math.floor(Math.random() * (i + 1));

        [newArray[i], newArray[j]] = [newArray[j], newArray[i]];

    }

    return newArray;

}


// =========================
// RANDOM ITEM
// =========================

export function getRandomItem(array) {

    if (!array.length) return null;

    return array[Math.floor(Math.random() * array.length)];

}


// =========================
// SLEEP / DELAY
// =========================

export function sleep(ms) {

    return new Promise(resolve => setTimeout(resolve, ms));

}


// =========================
// DEBOUNCE
// =========================

export function debounce(callback, delay = 300) {

    let timeout;

    return (...args) => {

        clearTimeout(timeout);

        timeout = setTimeout(() => {

            callback(...args);

        }, delay);

    };

}


// =========================
// NORMALIZAR TEXTO
// =========================

export function normalizeText(text) {

    return text
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .trim();

}


// =========================
// EXTRAER ID SPOTIFY
// =========================

export function extractSpotifyId(url) {

    if (!url) return null;

    const patterns = [

        /playlist\/([a-zA-Z0-9]+)/,
        /album\/([a-zA-Z0-9]+)/,
        /track\/([a-zA-Z0-9]+)/,
        /artist\/([a-zA-Z0-9]+)/

    ];

    for (const pattern of patterns) {

        const match = url.match(pattern);

        if (match && match[1]) {

            return match[1];

        }

    }

    return null;

}


// =========================
// DETECTAR TIPO SPOTIFY
// =========================

export function detectSpotifyType(url) {

    if (!url) return null;

    if (url.includes("/playlist/")) {

        return "playlist";

    }

    if (url.includes("/album/")) {

        return "album";

    }

    if (url.includes("/track/")) {

        return "track";

    }

    if (url.includes("/artist/")) {

        return "artist";

    }

    return null;

}


// =========================
// FORMATEAR SEGUNDOS
// =========================

export function formatSeconds(seconds) {

    if (seconds < 1) {

        return `${seconds}s`;

    }

    return `${Math.floor(seconds)}s`;

}


// =========================
// VALIDAR URL
// =========================

export function isValidSpotifyUrl(url) {

    return (
        url.includes("spotify.com") ||
        url.includes("open.spotify")
    );

}


// =========================
// GENERAR NÚMERO RANDOM
// =========================

export function randomNumber(min, max) {

    return Math.floor(
        Math.random() * (max - min + 1)
    ) + min;

}