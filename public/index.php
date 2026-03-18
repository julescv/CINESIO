<?php
include __DIR__ . '/../src/includes/header.php';
require __DIR__ . '/../src/data/data.php';
require __DIR__ . '/../src/lib/function.php';
$nombreFilms = count($films);

?>


<main>
    <div class="titre" ><h1>Catalogue des films</h1><p>il y a actuellement <span class="violet"><?= $nombreFilms ?></span> films dans le catalogue.</p></div>
    <div class="cards">
        <?php foreach ($films as $film) : 
            // calcul de la durée en format H:m
            $durée = transfoDuree($film['duree']);
            $synopsis = strlen($film['synopsis']) > 77 ? substr($film['synopsis'], 0, 77) . '...' : $film['synopsis'];
            $pays = strtoupper(substr($film['pays'], 0, 3));
            ?>
            <div class="card up">
                
                <div class="image">
                    <button class="pays"><?= $pays; ?></button>
                    <img src="<?= $film['image']; ?>" alt="<?= $film['titre']; ?>">
                    
                </div>

                <div class="information">
                    <h2><?= $film['titre']; ?></h2>
                    <p><?= $film['genre']; ?> . <?= $durée ?></p>
                    <p><?= $synopsis; ?></p>
                    
                </div>
                <button class="details">
                    <a href="#"?>Détails</a>
                </button>

            </div>
        <?php endforeach ?>
    </div>
</main>


<?php 
include __DIR__ . '/../src/includes/footer.php';
?>
