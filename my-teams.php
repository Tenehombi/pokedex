<?php
// Étape 7 : GET my-teams.php affiche les équipes enregistrées, la plus récente en premier.

require __DIR__ . '/src/db.php';

$pageTitle = 'Mes équipes';

// TODO 3 : une ligne par membre d'équipe
$sql = 'SELECT team.id, team.name, team.created_at,
               team_member.pokemon_id, pokemon.name AS pokemon_name
        FROM team
        JOIN team_member ON team_member.team_id = team.id
        JOIN pokemon ON pokemon.id = team_member.pokemon_id
        ORDER BY team.created_at DESC, team.id DESC, team_member.position';

// Fourni : une ligne par membre, regroupées par équipe.
$teams = [];
foreach (getDb()->query($sql) as $row) {
    $teams[$row['id']]['name'] = $row['name'];
    $teams[$row['id']]['created_at'] = $row['created_at'];
    $teams[$row['id']]['members'][] = ['id' => $row['pokemon_id'], 'name' => $row['pokemon_name']];
}

require __DIR__ . '/partials/header.php';
?>
<?php if (isset($_GET['error'])): ?>
  <p class="toast">Équipe non enregistrée : donnez-lui un nom (40 caractères au plus) et ajoutez au moins un Pokémon.</p>
<?php elseif (isset($_GET['saved'])): ?>
  <p class="toast">Équipe enregistrée !</p>
<?php elseif (isset($_GET['deleted'])): ?>
  <p class="toast">Équipe supprimée.</p>
<?php endif; ?>

<?php if (count($teams) === 0): ?>
  <p class="status">Aucune équipe enregistrée pour l'instant.</p>
<?php endif; ?>

<ul class="saved-teams">
  <?php foreach ($teams as $teamId => $team): ?>
    <li class="saved-team">
      <h2 class="saved-team-name"><?= htmlspecialchars($team['name']) ?></h2>
      <p class="saved-team-date">Enregistrée le <?= date('d/m/Y à H:i', strtotime($team['created_at'])) ?></p>
      <ul class="saved-team-members">
        <?php foreach ($team['members'] as $member): ?>
          <li>
            <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/<?= (int) $member['id'] ?>.png" alt="" width="48" height="48">
            <?= htmlspecialchars($member['name']) ?>
          </li>
        <?php endforeach; ?>
      </ul>
      <form class="saved-team-delete" method="post" action="delete-team.php">
        <input type="hidden" name="id" value="<?= (int) $teamId ?>">
        <button type="submit" class="chip">Supprimer</button>
      </form>
    </li>
  <?php endforeach; ?>
</ul>
<?php require __DIR__ . '/partials/footer.php'; ?>