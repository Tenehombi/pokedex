<?php
// Étape 6 : l'équipe, gardée dans la session.
//   GET  api/team.php                     donne {"team": [1, 4, 7]}
//   POST api/team.php  action=add&id=25   donne {"ok": true, "team": [...], "message": "Pikachu rejoint votre équipe !"}
//   POST api/team.php  action=remove&id=25 donne {"team": [...]}
// Le JavaScript de l'équipe (js/team.js) appelle déjà ce fichier : fourni.

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/team.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    sendJson(['team' => getTeam()]);
}

$action = $_POST['action'] ?? '';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    sendJson(['error' => 'Identifiant invalide.'], 400);
}

// TODO 1 : ajouter un Pokémon
if ($action === 'add') {
    $result = addToTeam(getDb(), $id);

    sendJson([
        'ok' => $result['ok'],
        'team' => getTeam(),
        'message' => $result['message'],
    ], $result['ok'] ? 200 : 400);
}

// TODO 2 : retirer un Pokémon
if ($action === 'remove') {
    $_SESSION['team'] = array_values(array_diff(getTeam(), [$id]));

    sendJson(['team' => getTeam()]);
}

sendJson(['error' => 'Action inconnue.'], 400);
