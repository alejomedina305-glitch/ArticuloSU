// =========================
// CONFIG
// =========================

// MÁS ADELANTE:
// esto debería venir del backend

const CLIENT_ID = "TU_CLIENT_ID";


// =========================
// TOKEN
// =========================

let accessToken = null;

let tokenExpiration = null;


// =========================
// OBTENER TOKEN
// =========================

export async function getAccessToken() {

    // reutilizar token si sigue válido
    if (
        accessToken &&
        tokenExpiration &&
        Date.now() < tokenExpiration
    ) {

        return accessToken;

    }

    try {

        const response = await fetch(
            "https://accounts.spotify.com/api/token",
            {
                method: "POST",

                headers: {
                    "Content-Type":
                        "application/x-www-form-urlencoded"
                },

                body: new URLSearchParams({
                    grant_type: "client_credentials",
                    client_id: CLIENT_ID
                })
            }
        );

        const data = await response.json();

        accessToken = data.access_token;

        tokenExpiration =
            Date.now() + (data.expires_in * 1000);

        return accessToken;

    } catch (error) {

        console.error(
            "Error obteniendo token Spotify:",
            error
        );

        return null;

    }

}


// =========================
// REQUEST BASE
// =========================

async function spotifyFetch(endpoint) {

    const token = await getAccessToken();

    if (!token) {

        throw new Error(
            "No se pudo obtener token Spotify"
        );

    }

    const response = await fetch(
        `https://api.spotify.com/v1/${endpoint}`,
        {
            headers: {
                Authorization: `Bearer ${token}`
            }
        }
    );

    if (!response.ok) {

        throw new Error(
            `Spotify API Error: ${response.status}`
        );

    }

    return response.json();

}


// =========================
// BUSCAR ARTISTA
// =========================

export async function searchArtist(artistName) {

    try {

        const data = await spotifyFetch(
            `search?q=${encodeURIComponent(artistName)}&type=artist&limit=1`
        );

        return data.artists.items[0] || null;

    } catch (error) {

        console.error(
            "Error buscando artista:",
            error
        );

        return null;

    }

}


// =========================
// TOP TRACKS ARTISTA
// =========================

export async function getArtistTopTracks(artistId) {

    try {

        const data = await spotifyFetch(
            `artists/${artistId}/top-tracks?market=US`
        );

        return data.tracks || [];

    } catch (error) {

        console.error(
            "Error obteniendo top tracks:",
            error
        );

        return [];

    }

}


// =========================
// PLAYLIST TRACKS
// =========================

export async function getPlaylistTracks(playlistId) {

    try {

        const data = await spotifyFetch(
            `playlists/${playlistId}/tracks?limit=50`
        );

        return data.items.map(item => item.track);

    } catch (error) {

        console.error(
            "Error obteniendo playlist:",
            error
        );

        return [];

    }

}


// =========================
// ALBUM TRACKS
// =========================

export async function getAlbumTracks(albumId) {

    try {

        const data = await spotifyFetch(
            `albums/${albumId}/tracks?limit=50`
        );

        return data.items || [];

    } catch (error) {

        console.error(
            "Error obteniendo álbum:",
            error
        );

        return [];

    }

}


// =========================
// BUSCAR TRACK
// =========================

export async function searchTrack(trackName) {

    try {

        const data = await spotifyFetch(
            `search?q=${encodeURIComponent(trackName)}&type=track&limit=1`
        );

        return data.tracks.items[0] || null;

    } catch (error) {

        console.error(
            "Error buscando canción:",
            error
        );

        return null;

    }

}


// =========================
// GÉNEROS DISPONIBLES
// =========================

export async function getAvailableGenres() {

    try {

        const data = await spotifyFetch(
            "recommendations/available-genre-seeds"
        );

        return data.genres || [];

    } catch (error) {

        console.error(
            "Error obteniendo géneros:",
            error
        );

        return [];

    }

}


// =========================
// TRACKS POR GÉNERO
// =========================

export async function getTracksByGenre(genre) {

    try {

        const data = await spotifyFetch(
            `recommendations?seed_genres=${genre}&limit=50`
        );

        return data.tracks || [];

    } catch (error) {

        console.error(
            "Error obteniendo tracks por género:",
            error
        );

        return [];

    }

}


// =========================
// FORMATEAR TRACK
// =========================

export function formatTrack(track) {

    if (!track) return null;

    return {

        id: track.id,

        name: track.name,

        artist:
            track.artists?.map(a => a.name).join(", ") || "",

        image:
            track.album?.images?.[0]?.url ||

            "https://placehold.co/300x300",

        preview:
            track.preview_url || null,

        spotifyUrl:
            track.external_urls?.spotify || "",

        duration:
            track.duration_ms || 0

    };

}