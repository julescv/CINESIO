<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="/assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Accueil</title>
</head>
<body>
    <header>
    <div class="header0">
         <div class="header1">
            <div class="up"><span class="violet icon"><i class="bi bi-film"></i></span></div>
            <div class="up"><span class="violet">Ciné</span><span class="bolder">SIO</span></div>
        </div>
        <input type="checkbox" id="hamburger-toggle" class="hamburger-toggle">
        <label for="hamburger-toggle" class="hamburger">
            <i class="bi bi-list"></i>
        </label>
        <div class="header2" id="navMenu">
            <div class="up">
                <span class="<?php echo (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'violet' : 'bolder gray'; ?>">
                    <a href="index.php">Accueil</a>
                </span>
            </div>
            
            <?php if (!(isset($_SESSION["utilisateur"]))) : ?>
            
            <div class="up">
                <span class="<?php echo (basename($_SERVER['PHP_SELF']) === 'connexion.php') ? 'violet' : 'bolder gray'; ?>">
                    <a href="connexion.php">connexion</a>
                </span>
            </div>
            <div class="up">
                <span class="<?php echo (basename($_SERVER['PHP_SELF']) === 'inscription.php') ? 'violet' : 'bolder gray'; ?>">
                    <a href="inscription.php">Inscription</a>
                </span>
            </div>
            
            <?php else : ?>
            <div class="up">
                <span class="<?php echo (basename($_SERVER['PHP_SELF']) === 'ajout.php') ? 'violet' : 'bolder gray'; ?>">
                    <a href="ajout.php">Ajouter un film</a>
                </span>
            </div>
            <div class="up logo">
                <p class="bolder gray"><i class="bi bi-person"></i> <?= $_SESSION["utilisateur"]["pseudo"] ?></p>
            </div>
            <div class="up">
                <span class="<?php echo (basename($_SERVER['PHP_SELF']) === 'deconnexion.php') ? 'violet' : 'bolder gray'; ?>">
                    <a href="deconnexion.php"><i class="bi bi-upload logo2"></i></a>
                </span>
            </div>
            <?php endif ?>
            
            <div class="up">
                <span class="<?php echo (basename($_SERVER['PHP_SELF']) === 'contact.php') ? 'violet' : 'bolder gray'; ?>">
                    <a href="contact.php">Contact</a>
                </span>
            </div>
        </div>
    </div>
    
       
        
    </header>