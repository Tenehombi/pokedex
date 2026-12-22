<?php
// Étape 6 : les règles de l'équipe, vérifiées par le serveur. Ce sont les règles de lundi, en PHP.
// Niveaux : ★ facile, ★★ moyen. Fais les TODO dans l'ordre de leurs numéros (les TODO 1 et 2 sont dans api/team.php).

const TEAM_MAX = 6;

/**
 * Fourni : l'équipe rangée dans la session, les id dans l'ordre où ils ont été ajoutés.
 * Une session vide donne une équipe vide.
 *   [7, 25, 133]
 *
 * @return int[]
 */
function getTeam(): array
{
    return $_SESSION['team'] ?? [];
}

/**
 * ★ findPokemonName : le nom français d'un Pokémon, ou null si cet id n'existe pas.
 *
 * Reçoit : la connexion PDO et l'id d'un Pokémon.
 *   25
 * Renvoie : son nom, ou null.
 *   findPokemonName($db, 25) renvoie "Pikachu", findPokemonName($db, 999) renvoie null.
 * Règles :
 *   - l'id vient de l'utilisateur : une requête préparée, l'id ne va jamais dans le texte du SQL.
 */
function findPokemonName(PDO $db, int $id): ?string
{
    $sql = 'SELECT name FROM pokemon WHERE id = :id';

    $stmt = $db->prepare($sql);
    $stmt->execute(['id' => $id]);

    $name = $stmt->fetchColumn();

    return $name === false ? null : $name;
}

/**
 * ★ et ★★ addToTeam : ajoute un Pokémon à l'équipe de la session, si les règles le permettent.
 *
 * Reçoit : la connexion PDO et l'id d'un Pokémon.
 *   7
 * Renvoie : un résultat ['ok' => …, 'message' => …], avec les messages de lundi.
 *   ★  id inconnu : ['ok' => false, 'message' => "Ce Pokémon n'existe pas."] ;
 *   ★★ déjà dans l'équipe : ['ok' => false, 'message' => "Carapuce est déjà dans votre équipe."] ;
 *   ★★ équipe pleine (TEAM_MAX) : ['ok' => false, 'message' => "Équipe complète (6/6) : retirez un Pokémon depuis Mon équipe."] ;
 *   ★  sinon : ajoute l'id à la fin de l'équipe, dans $_SESSION['team'], et renvoie
 *      ['ok' => true, 'message' => "Carapuce rejoint votre équipe !"].
 * Règles :
 *   - l'équipe de la session ne change que si l'ajout réussit.
 *
 * @return array{ok: bool, message: string}
 */
function addToTeam(PDO $db, int $id): array
{
    // TODO 4 : vérifier que le Pokémon existe
    $name = findPokemonName($db, $id);

    if ($name === null) {
        return ['ok' => false, 'message' => "Ce Pokémon n'existe pas."];
    }

    // TODO 6 : vérifier les règles de l'équipe
    if (in_array($id, getTeam(), true)) {
        return ['ok' => false, 'message' => "$name est déjà dans votre équipe."];
    }

    if (count(getTeam()) >= TEAM_MAX) {
        return ['ok' => false, 'message' => "Équipe complète (6/6) : retirez un Pokémon depuis Mon équipe."];
    }

    $_SESSION['team'][] = $id;

    return ['ok' => true, 'message' => "$name rejoint votre équipe !"];
}
