<?php
require_once __DIR__."/../database/connection.php";
function findAllGenres(): array {
    
    $connexion = connectDatabase();

    $requeteSQL = "SELECT * FROM GENRE";
    $requete = $connexion -> prepare($requeteSQL);
    $requete->execute();

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $genres = $requete->fetchAll();
    return $genres;
};


?>