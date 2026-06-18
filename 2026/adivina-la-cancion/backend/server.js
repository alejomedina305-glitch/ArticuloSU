const express = require("express");

const cors = require("cors");

const fetch = require("node-fetch");

const app = express();

app.use(cors());


// =========================
// TEST
// =========================

app.get("/", (req, res) => {

    res.send("Backend funcionando");

});


// =========================
// ARTIST TRACKS
// =========================

app.get(
    "/artist-tracks",
    async (req, res) => {

        try {

            const artistName =
                req.query.artist;

            if (!artistName) {

                return res
                    .status(400)
                    .json({
                        error:
                            "Falta artista"
                    });

            }


            // =========================
            // SEARCH ARTIST
            // =========================

            const artistResponse =
                await fetch(
                    `https://deezerdevs-deezer.p.rapidapi.com/search?q=${encodeURIComponent(artistName)}`,
                    {
                        headers: {
                            "X-RapidAPI-Key":
                                "ce3a29eac0msh3ef7c6d218e7229p13d3b1jsnaee3ba097a3c",
                            "X-RapidAPI-Host":
                                "deezerdevs-deezer.p.rapidapi.com"
                        }
                    }
                );

            const artistData =
                await artistResponse.json();

            if (
                !artistData.data ||
                artistData.data.length === 0
            ) {

                return res.json([]);

            }


            // =========================
            // TRACKS
            // =========================

            const tracks =
                artistData.data
                    .filter(
                        track =>
                            track.preview
                    )
                    .map(track => ({

                        title:
                            track.title,

                        preview:
                            track.preview,

                        cover:
                            track.album.cover_xl,

                        artist:
                            track.artist.name

                    }));


            // =========================
            // REMOVE DUPLICATES
            // =========================

            const uniqueTracks =
                tracks.filter(
                    (
                        track,
                        index,
                        self
                    ) => {

                        return (
                            index ===
                            self.findIndex(
                                t =>
                                    t.title
                                        .toLowerCase()
                                        .trim()
                                    ===
                                    track.title
                                        .toLowerCase()
                                        .trim()
                            )
                        );

                    }
                );


            res.json(uniqueTracks);

        } catch (error) {

            console.log(error);

            res
                .status(500)
                .json({
                    error:
                        "Error interno"
                });

        }

    }
);


// =========================
// START
// =========================

app.listen(
    3000,
    () => {

        console.log(
            "Servidor en http://localhost:3000"
        );

    }
);