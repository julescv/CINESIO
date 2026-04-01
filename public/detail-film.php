<?php
include __DIR__ . '/../src/includes/header.php';
require __DIR__ . '/../src/config/database.php';
require __DIR__ . '/../src/lib/function.php';

require __DIR__.'/../src/repositories/filmRepository.php';
$films = findAllFilms();
$messageErreur = "";
$produitsRecherche = null;

$id = $_GET['id'] ?? "";

if ($id === "") {
    $messageErreur = "URL invalide : identifiant de produit manquant";
}elseif ($id <= 0 || $id>count($films)) {
    $messageErreur = "URL invalide : identifiant de produit incorrect";
}else {   
    foreach ($films as $film) {
        if ($film['id'] == $id) {
            $filmsRecherche = $film;
            break;
        }
    }

    if ($filmsRecherche === null) {
        $messageErreur = "Film non trouvé pour l'identifiant : $id";
    }
}
?>
<main class="Dmain">
    <h3 class="retour"><- retour au catalogue</h3>
    <div class="Ddetail">
        <?php if ($messageErreur !== "") : ?>
            <p class="Dp"><?= $messageErreur ?>l'id est de <?= $id ?></p>
        <?php else : ?>
            <div class="Dimg">
                <img src="<?= $filmsRecherche['image']; ?>" alt="<?= $filmsRecherche['titre']; ?>">
            </div>
            <div class="Dtexte">
                <div class="Dinformation">
                    <div class="Ddivers">
                        <span class="Dpays"><p class="Dp"><?= $filmsRecherche['pays_nom'] ?></p></span>
                        <p class="Dp">.</p>
                        <p class="Dp"><?= $filmsRecherche['genre_nom'] ?></p>
                        <p class="Dp">.</p>
                        <p class="Dp"><?= $filmsRecherche['date_sortie'] ?></p>
                    </div>
                    <h2 class="Dh2"><?= $filmsRecherche['titre'] ?></h2>
                    <p class="Dp"><?= transfoDuree($filmsRecherche['duree']) ?></p>
                    <h3 class="Dh3">Synopsis</h3>
                    <p class="Dp syno"><?= $filmsRecherche['synopsis'] ?><br>blababalabalbalaablab ababbaabababaalbalbab labablablababablabllabblablaa blablablblabalablabllabablablablbl ablablablabalbla</p>
                </div>
                <div class="plus_tard">
                    <button class="tard">
                        <a href="#">On verra plus tard...</a>
                    </button>
                </div>
            </div>
        <?php endif ?>





    </div>
</main>

<?php 
include __DIR__ . '/../src/includes/footer.php';
?>