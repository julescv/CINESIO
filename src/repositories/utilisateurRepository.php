<?php
require_once __DIR__."/../database/connection.php";

function findUtilisateurByEmail(string $email) : bool {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT * FROM utilisateur";
    $requete = $connexion -> prepare($requeteSQL);
    $requete->execute();

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $users = $requete->fetchAll();
    $trouve = false;
    foreach ($users as $user ) {
        if ($user["email"] == $email) {
            $trouve = true;
        }
        break;
    }
    return $trouve;
};



function findUtilisateurByPseudo(string $pseudo) : bool {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT * FROM utilisateur";
    $requete = $connexion -> prepare($requeteSQL);
    $requete->execute();

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $users = $requete->fetchAll();
    $trouve = false;
    foreach ($users as $user ) {
        if ($user["pseudo"] == $pseudo) {
            $trouve = true;
        }
        break;
    }
    return $trouve;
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


?>