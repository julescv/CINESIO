<?php 
require_once __DIR__."/../database/connection.php";

function findAllPays(): array {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT * FROM PAYS";
    $requete = $connexion -> prepare($requeteSQL);
    $requete->execute();

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $pays = $requete->fetchAll();
    return $pays;
};



?>