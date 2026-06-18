// =========================
// SEARCH TRACK DEEZER
// =========================

export async function searchDeezerTrack(
    songName,
    artistName = ""
) {

    try {

        const query = `${songName} ${artistName}`;

        const response = await fetch(
            `http://localhost:3000/deezer/search?q=${encodeURIComponent(query)}`
        );

        const data = await response.json();

        if (!data.data || !data.data.length) {

            return null;

        }

        const track = data.data[0];

        return formatDeezerTrack(track);

    } catch (error) {

        console.error(
            "Error buscando track en Deezer:",
            error
        );

        return null;

    }

}


// =========================
// TRACKS POR ARTISTA
// =========================

export async function getDeezerArtistTracks(
    artistName
) {

    try {

        const query = `artist:"${artistName}"`;

        const response = await fetch(
            `http://localhost:3000/deezer/search?q=${encodeURIComponent(query)}`
        );

        const data = await response.json();

        if (!data.data) {

            return [];

        }

        return data.data.map(formatDeezerTrack);

    } catch (error) {

        console.error(
            "Error Deezer artista:",
            error
        );

        return [];

    }

}


// =========================
// TRACKS POR GÉNERO
// =========================

export async function getDeezerTracksByGenre(
    genre
) {

    try {

        const response = await fetch(
            `http://localhost:3000/deezer/search?q=${encodeURIComponent(genre)}`
        );

        const data = await response.json();

        if (!data.data) {

            return [];

        }

        return data.data.map(formatDeezerTrack);

    } catch (error) {

        console.error(
            "Error Deezer género:",
            error
        );

        return [];

    }

}


// =========================
// TRACK RANDOM
// =========================

export function getRandomTrack(trackList) {

    if (!trackList.length) {

        return null;

    }

    const randomIndex = Math.floor(
        Math.random() * trackList.length
    );

    return trackList[randomIndex];

}


// =========================
// FORMATEAR TRACK
// =========================

export function formatDeezerTrack(track) {

    return {

        id: track.id,

        title: track.title,

        artist: track.artist?.name || "",

        album: track.album?.title || "",

        cover:
            track.album?.cover_big ||

            track.album?.cover_medium ||

            "https://placehold.co/300x300",

        preview: track.preview || "",

        deezerUrl: track.link || "",

        duration: track.duration || 30

    };

}


// =========================
// AUDIO
// =========================

export function createAudio(previewUrl) {

    if (!previewUrl) return null;

    const audio = new Audio(previewUrl);

    audio.volume = 1;

    return audio;

}


// =========================
// PLAY SNIPPET
// =========================

export async function playSnippet(
    audio,
    seconds
) {

    if (!audio) return;

    try {

        audio.currentTime = 0;

        await audio.play();

        setTimeout(() => {

            audio.pause();

            audio.currentTime = 0;

        }, seconds * 1000);

    } catch (error) {

        console.error(
            "Error reproduciendo snippet:",
            error
        );

    }

}


// =========================
// STOP AUDIO
// =========================

export function stopAudio(audio) {

    if (!audio) return;

    audio.pause();

    audio.currentTime = 0;

}