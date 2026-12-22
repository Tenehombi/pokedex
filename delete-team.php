<?php
// Bonus : POST delete-team.php supprime une équipe, puis redirige.

require __DIR__ . '/src/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my-teams.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id < 1) {
    header('Location: my-teams.php');
    exit;
}

$db = getDb();

// Les membres d'abord, puis l'équipe
$stmt = $db->prepare('DELETE FROM team_member WHERE team_id = :id');
$stmt->execute(['id' => $id]);

$stmt = $db->prepare('DELETE FROM team WHERE id = :id');
$stmt->execute(['id' => $id]);

header('Location: my-teams.php?deleted=1');
exit;
