<?php
require_once __DIR__."/../database/connection.php";
function findAllFilms(): array {
    
    $connexion = connectDatabase();

    $requeteSQL = "Select film.id, titre, date_sortie, duree, synopsis, image, genre.nom as genre_nom, pays.nom as pays_nom, initiale
                    From film
                    INNER JOIN genre ON film.id_genre = genre.id
                    INNER JOIN pays ON film.id_pays = pays.id";
    $requete = $connexion -> prepare($requeteSQL);
    $requete->execute();

    $requete->setFetchMode(PDO::FETCH_ASSOC);
    $films = $requete->fetchAll();
    return $films;
};

?>

