<?php
session_start();
include __DIR__ . '/../src/includes/header.php';
require __DIR__ . '/../src/config/database.php';
require __DIR__ . '/../src/lib/function.php';

require __DIR__.'/../src/repositories/filmRepository.php';
require __DIR__.'/../src/repositories/genreRepository.php';
require __DIR__.'/../src/repositories/paysRepository.php';

$genres = findAllGenres();
$pays = findAllPays();
$message = '';
$messageType = '';
if (!isset ($_SESSION["utilisateur"])){
    header("Location: index.php");
    exit();
}

// Traitement de la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $dateSortie = trim($_POST['date_sortie'] ?? '');
    $duree = (int)($_POST['duree'] ?? 0);
    $synopsis = trim($_POST['synopsis'] ?? '');
    $image = trim($_POST['image'] ?? '');
    $idGenre = (int)($_POST['genre'] ?? 0);
    $idPays = (int)($_POST['pays'] ?? 0);
    $userAjout = $_SESSION["utilisateur"]["pseudo"];

    // Validation des champs
    $erreurs = [];
    
    if (empty($titre)) $erreurs[] = "Le titre est requis";
    if (empty($dateSortie)) $erreurs[] = "La date de sortie est requise";
    if ($duree <= 0) $erreurs[] = "La durée doit être supérieure à 0";
    if (empty($synopsis)) $erreurs[] = "Le synopsis est requis";
    if (empty($image)) $erreurs[] = "L'URL de l'image est requise";
    if ($idGenre <= 0) $erreurs[] = "Veuillez sélectionner un genre";
    if ($idPays <= 0) $erreurs[] = "Veuillez sélectionner un pays";

    if (empty($erreurs)) {
        try {
            if (insertFilm($titre, $dateSortie, $duree, $synopsis, $image, $idGenre, $idPays)) {
                $message = "Film ajouté avec succès au catalogue!";
                $messageType = "success";
                // Réinitialiser le formulaire
                $_POST = [];
            } else {
                $message = "Une erreur est survenue lors de l'ajout du film";
                $messageType = "error";
            }
        } catch (Exception $e) {
            $message = "Erreur: " . $e->getMessage();
            $messageType = "error";
        }
    } else {
        $message = implode("<br>", $erreurs);
        $messageType = "error";
    }
}
?>

<link rel="stylesheet" href="assets/css/ajout.css">

<main>
    <div class="container-ajout">
        <div class="titre-section">
            <h1>Ajouter une nouveau film</h1>
            <p>Veuillez renseigner les informations ci-dessous pour ajouter un film au catalogue CinéSIO.</p>
        </div>

        <?php if (!empty($message)) : ?>
            <div class="message message-<?= $messageType ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form-ajout" novalidate>
            <div class="form-group full-width">
                <label for="titre">Titre du film <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="titre" 
                    name="titre" 
                    placeholder="Ex: Dune: Deuxième Partie"
                    value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="date_sortie">Date de sortie <span class="required">*</span></label>
                <input 
                    type="date" 
                    id="date_sortie" 
                    name="date_sortie"
                    value="<?= htmlspecialchars($_POST['date_sortie'] ?? '') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="duree">Durée (en minutes) <span class="required">*</span></label>
                <input 
                    type="number" 
                    id="duree" 
                    name="duree" 
                    placeholder="Ex: 166"
                    value="<?= htmlspecialchars($_POST['duree'] ?? '') ?>"
                    min="1"
                    required
                >
            </div>

            <div class="form-group full-width">
                <label for="synopsis">Synopsis <span class="required">*</span></label>
                <textarea 
                    id="synopsis" 
                    name="synopsis" 
                    placeholder="Le héros commence son périple..."
                    required
                ><?= htmlspecialchars($_POST['synopsis'] ?? '') ?></textarea>
            </div>

            <div class="form-group full-width">
                <label for="image">Affiche web (URL de l'image) <span class="required">*</span></label>
                <input 
                    type="url" 
                    id="image" 
                    name="image" 
                    placeholder="https://exemple.com/image.jpg"
                    value="<?= htmlspecialchars($_POST['image'] ?? '') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="genre">Genre <span class="required">*</span></label>
                <select id="genre" name="genre" required>
                    <option value="">Sélectionnez un genre...</option>
                    <?php foreach ($genres as $genre) : ?>
                        <option value="<?= $genre['id'] ?>" <?= (isset($_POST['genre']) && $_POST['genre'] == $genre['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($genre['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="pays">Pays <span class="required">*</span></label>
                <select id="pays" name="pays" required>
                    <option value="">Sélectionnez un pays...</option>
                    <?php foreach ($pays as $p) : ?>
                        <option value="<?= $p['id'] ?>" <?= (isset($_POST['pays']) && $_POST['pays'] == $p['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-submit">
                Ajouter ce film au catalogue
            </button>
        </form>
    </div>
</main>

<?php 
include __DIR__ . '/../src/includes/footer.php';
?>