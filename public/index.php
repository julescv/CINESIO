<?php
session_start();
include __DIR__ . '/../src/includes/header.php';
require __DIR__ . '/../src/lib/function.php';

require __DIR__.'/../src/repositories/filmRepository.php';
require __DIR__.'/../src/repositories/genreRepository.php';
require __DIR__.'/../src/repositories/paysRepository.php';

$films = findAllFilms();
$genres = findAllGenres();
$pays = findAllPays();

$nombreFilms = count($films);

?>


<main>
        <?php if (isset($_SESSION["utilisateur"])) : ?>
            <div class="titre" ><h1>Bonjour <?= $_SESSION["utilisateur"]["pseudo"] ?>, voici notre catalogue des films</h1><p>il y a actuellement <span class="violet"><?= $nombreFilms ?></span> films dans le catalogue.</p></div>
        <?php else : ?>
            <div class="titre" ><h1>Catalogue des films</h1><p>il y a actuellement <span class="violet"><?= $nombreFilms ?></span> films dans le catalogue.</p></div>
        <?php endif ?>
        <?php if ($nombreFilms === 0) : ?>
            <div class="rien"><h1>Aucun film trouvé dans le catalogue.<br>Nous nous excusons pour ce désagrément.</h1></div>
        <?php else : ?>
            <div class="cards">

                
                
                <?php 
                
                foreach ($films as $film) : 
                    // calcul de la durée en format H:m
                    $durée = transfoDuree($film['duree']);
                    $synopsis = strlen($film['synopsis']) > 77 ? substr($film['synopsis'], 0, 77) . '...' : $film['synopsis'];
                    
                    ?>
                    <div class="card up">
                        
                        <div class="imagefilm">
                            <button class="pays"><?= $film['initiale']; ?></button>
                            <img src="<?= $film['image']; ?>" alt="<?= $film['titre']; ?>" class="affichefilm">
                            
                            </div>

                        <div class="information">
                            <h2><?= $film['titre']; ?></h2>
                            <p><?= $film['genre_nom']; ?> . <?= $durée ?></p>
                            <p><?= $synopsis; ?></p>
                            
                        </div>
                        <!-- ?id=<?= $film['id'] ?> -->
                        <button class="details">
                            <a href="detail-film.php?id=<?= $film['id'] ?>">Détails</a>
                        </button>

                    </div>
                <?php endforeach ?>
            </div>
    <?php endif ?>
</main>


<?php 
include __DIR__ . '/../src/includes/footer.php';
?>
<?php
print_r($_SESSION)
?>