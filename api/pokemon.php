<?php

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/pokemon.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    sendJson(['error' => 'Identifiant invalide.'], 400);
}

$pokemon = findPokemon(getDb(), $id);

if ($pokemon === null) {
    sendJson(['error' => 'Pokémon introuvable.'], 404);
}

sendJson($pokemon);