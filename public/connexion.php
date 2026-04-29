<?php
session_start();
include __DIR__ . '/../src/includes/header.php';
require __DIR__ . '/../src/config/database.php';
require __DIR__ . '/../src/lib/function.php';
require __DIR__ . '/../src/repositories/utilisateurRepository.php';

$message = '';
$messageType = '';

// Traitement du formulaire d'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$email = trim($_POST['email'] ?? '');
	$mdp = $_POST['mot_de_passe'] ?? '';

	$erreurs = [];
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$erreurs[] = "L'adresse email n'est pas valide.   Email ou mot de passe invalide";
	}
	if ((!findUtilisateurByEmail($email)) || (!(password_verify($mdp, getMDPFromEmail($email))))) {
		$erreurs[] = "email ou mot de passe invalide";
	}
    

	if (empty($erreurs)) {
		
			$_SESSION["utilisateur"] = [
				'id' => getIDFromEmail($email),
				'pseudo' => getPseudoFromEmail($email),
			];
			$_POST = [];
            header("Location: index.php");
            exit;

		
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
			<h1>Créer un compte</h1>
			<p>Rejoignez la communauté CinéSIO pour accéder à toutes les fonctionnalités.</p>
		</div>

		<?php if (!empty($message)) : ?>
			<div class="message message-<?= $messageType ?>">
				<?= $message ?>
			</div>
		<?php endif; ?>
		
		<form method="POST" class="form-ajout" novalidate>
			<div class="form-group full-width">
				<label for="email">Adresse Email <span class="required">*</span></label>
				<input 
					type="email" 
					id="email" 
					name="email" 
					placeholder="Ex: jean.dupont@email.com"
					value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
					required
				>
			</div>


			<div class="form-group full-width">
				<label for="mot_de_passe">Mot de passe <span class="required">*</span></label>
				<input 
					type="password" 
					id="mot_de_passe" 
					name="mot_de_passe" 
					placeholder="8 caractères minimum."
					required
				>
			</div>

			<button type="submit" class="btn-submit">
				<i class="bi bi-person-plus"></i> Me connecter
			</button>
		</form>
	
		<div style="margin-top: 20px; text-align: center;">
			Pas encore de compte ? <a href="inscription.php">Inscrivez-vous</a>
		</div>
	</div>
</main>

<?php 
include __DIR__ . '/../src/includes/footer.php';
?>