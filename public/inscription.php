
<?php
session_start();
include __DIR__ . '/../src/includes/header.php';
require __DIR__ . '/../src/config/database.php';
require __DIR__ . '/../src/lib/function.php';
require __DIR__ . '/../src/repositories/utilisateurRepository.php';

$message = '';
$messageType = '';
$succesInscription = false;
// Traitement du formulaire d'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$email = trim($_POST['email'] ?? '');
	$pseudo = trim($_POST['pseudo'] ?? '');
	$mdp = $_POST['mot_de_passe'] ?? '';
	$mdp2 = $_POST['confirmation'] ?? '';

	$erreurs = [];
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$erreurs[] = "L'adresse email n'est pas valide.";
	}
	if (strlen($pseudo) < 3) {
		$erreurs[] = "Le pseudonyme doit faire au moins 3 caractères.";
	}
	if (strlen($mdp) < 8) {
		$erreurs[] = "Le mot de passe doit faire au moins 8 caractères.";
	}
	if ($mdp !== $mdp2) {
		$erreurs[] = "Les mots de passe ne correspondent pas.";
	}
	if (findUtilisateurByEmail($email)) {
		$erreurs[] = "Cet email est déjà utilisé.";
	}
	if (findUtilisateurByPseudo($pseudo)) {
		$erreurs[] = "Ce pseudonyme est déjà utilisé.";
	}

	if (empty($erreurs)) {
		try {
			$data = [
				'email' => $email,
				'pseudo' => $pseudo,
				'mot_de_passe' => password_hash($mdp, PASSWORD_DEFAULT)
			];
			createUtilisateur($data);
			$message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
			$messageType = "success";
			$succesInscription = true;
			$_POST = [];

		} catch (Exception $e) {
			$message = "Erreur lors de l'inscription : " . $e->getMessage();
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
			<h1>Créer un compte</h1>
			<p>Rejoignez la communauté CinéSIO pour accéder à toutes les fonctionnalités.</p>
		</div>

		<?php if (!empty($message)) : ?>
			<div class="message message-<?= $messageType ?>">
				<?= $message ?>
			</div>
		<?php endif; ?>
		<?php if (!$succesInscription) : ?>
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
				<label for="pseudo">Pseudonyme <span class="required">*</span></label>
				<input 
					type="text" 
					id="pseudo" 
					name="pseudo" 
					placeholder="Ex: JeanD88"
					value="<?= htmlspecialchars($_POST['pseudo'] ?? '') ?>"
					required
				>
				<small>3 caractères minimum.</small>
			</div>

			<div class="form-group">
				<label for="mot_de_passe">Mot de passe <span class="required">*</span></label>
				<input 
					type="password" 
					id="mot_de_passe" 
					name="mot_de_passe" 
					placeholder="8 caractères minimum."
					required
				>
			</div>

			<div class="form-group">
				<label for="confirmation">Confirmation <span class="required">*</span></label>
				<input 
					type="password" 
					id="confirmation" 
					name="confirmation" 
					placeholder="Confirmez le mot de passe"
					required
				>
			</div>

			<button type="submit" class="btn-submit">
				<i class="bi bi-person-plus"></i> M'inscrire maintenant
			</button>
		</form>
		<?php endif; ?>
		<div style="margin-top: 20px; text-align: center;">
			Déjà un compte ? <a href="connexion.php">Connectez-vous</a>
		</div>
	</div>
</main>

<?php 
include __DIR__ . '/../src/includes/footer.php';
?>