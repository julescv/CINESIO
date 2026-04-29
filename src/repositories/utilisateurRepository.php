<?php
require_once __DIR__."/../database/connection.php";

function findUtilisateurByEmail(string $email) : bool {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT * FROM utilisateur WHERE email = :email";
    $requete = $connexion->prepare($requeteSQL);
    $requete->execute([":email" => $email]);

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $user = $requete->fetch();
    return $user !== false;
};



function findUtilisateurByPseudo(string $pseudo) : bool {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT * FROM utilisateur WHERE pseudo = :pseudo";
    $requete = $connexion->prepare($requeteSQL);
    $requete->execute([":pseudo" => $pseudo]);

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $user = $requete->fetch();
    return $user !== false;
};


function createUtilisateur(array $data) : void {
    
    $connexion = connectDatabase();
    $requeteSQL = "INSERT INTO utilisateur (email, pseudo, mot_de_passe)
    VALUES (:email, :pseudo, :mot_de_passe)";
    $requete = $connexion->prepare($requeteSQL);
    $requete->execute([
        ":email" => $data["email"],
        ":pseudo" => $data["pseudo"],
        ":mot_de_passe" => $data["mot_de_passe"]
    ]);
}

function getAllUsers() : array {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT * FROM utilisateur";
    $requete = $connexion -> prepare($requeteSQL);
    $requete->execute();

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $users = $requete->fetchAll();
    return $users;
};

function getPseudoFromEmail(string $email) : ?string {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT pseudo FROM utilisateur WHERE email = :email";
    $requete = $connexion->prepare($requeteSQL);
    $requete->execute([":email" => $email]);

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $user = $requete->fetch();
    return $user ? $user["pseudo"] : null;
};

function getMDPFromEmail(string $email) : ?string {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT mot_de_passe FROM utilisateur WHERE email = :email";
    $requete = $connexion->prepare($requeteSQL);
    $requete->execute([":email" => $email]);

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $user = $requete->fetch();
    return $user ? $user["mot_de_passe"] : null;
};


function getIDFromEmail(string $email) : ?string {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT id FROM utilisateur WHERE email = :email";
    $requete = $connexion->prepare($requeteSQL);
    $requete->execute([":email" => $email]);

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $user = $requete->fetch();
    return $user ? $user["id"] : null;
};


?>