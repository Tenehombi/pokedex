<?php

$pageTitle = 'Catalogue';

// Connexion à la base de données
require __DIR__ . '/src/db.php';
require __DIR__ . '/src/pokemon.php';

// Récupération des 151 Pokémon
$pokemons = findAllPokemons(getDb());

// En-tête
require __DIR__ . '/partials/header.php';
?>


$pokemons = [
    ['id' => 1, 'name' => 'Bulbizarre', 'type' => 'Plante'],
    ['id' => 4, 'name' => 'Salamèche', 'type' => 'Feu'],
    ['id' => 7, 'name' => 'Carapuce', 'type' => 'Eau'],
    ['id' => 25, 'name' => 'Pikachu', 'type' => 'Électrik'],
];

// TODO 4 : afficher l'en-tête
require __DIR__ . '/partials/header.php';
?>

<!-- TODO 1 : afficher le nombre de Pokémon -->
<p class="status">
    <?= count($pokemons) ?> Pokémon
</p>

<ul class="grid">

    <!-- TODO 2 : afficher une carte par Pokémon -->
    <?php foreach ($pokemons as $pokemon): ?>
        <li>
            <div class="card">

                <!-- TODO 3 : numéro sur trois chiffres -->
                <span class="card-number">
                    #<?= str_pad((string) $pokemon['id'], 3, '0', STR_PAD_LEFT) ?>
                </span>

                <img
                    class="card-image"
                    src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/<?= $pokemon['id'] ?>.png"
                    alt="<?= htmlspecialchars($pokemon['name']) ?>"
                    width="72"
                    height="72"
                >

                <span class="card-name">
                    <?= htmlspecialchars($pokemon['name']) ?>
                </span>

            </div>
        </li>
    <?php endforeach; ?>

</ul>

<?php
// TODO 5 : afficher le pied de page
require __DIR__ . '/partials/footer.php';
?>
```