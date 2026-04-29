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
            break;
        }
        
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
            break;
        }
        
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

    $requeteSQL = "SELECT * FROM utilisateur";
    $requete = $connexion -> prepare($requeteSQL);
    $requete->execute();

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $users = $requete->fetchAll();
    $trouvePseudo = null;
    foreach ($users as $user ) {
        if ($user["email"] == $email) {
            $trouvePseudo = $user["pseudo"];
            break;
        }
        
    }
    return $trouvePseudo;
};

function getMDPFromEmail(string $email) : ?string {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT * FROM utilisateur";
    $requete = $connexion -> prepare($requeteSQL);
    $requete->execute();

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $users = $requete->fetchAll();
    $trouveMDP = null;
    foreach ($users as $user ) {
        echo "1\n";
        if ($user["email"] == $email) {
            $trouveMDP = $user["mot_de_passe"];
            break;
        }
        
    }
    return $trouveMDP;
};


function getIDFromEmail(string $id) : ?string {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT * FROM utilisateur";
    $requete = $connexion -> prepare($requeteSQL);
    $requete->execute();

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $users = $requete->fetchAll();
    $trouveID = null;
    foreach ($users as $user ) {
        echo "1\n";
        if ($user["id"] == $id) {
            $trouveID = $user["id"];
            break;
        }
        
    }
    return $trouveID;
};


?>