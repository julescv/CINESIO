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

function insertFilm(string $titre, string $dateSortie, int $duree, string $synopsis, string $image, int $idGenre, int $idPays): bool {
    
    $connexion = connectDatabase();

    $requeteSQL = "INSERT INTO film (titre, date_sortie, duree, synopsis, image, id_genre, id_pays) 
                    VALUES (:titre, :date_sortie, :duree, :synopsis, :image, :id_genre, :id_pays)";
    $requete = $connexion->prepare($requeteSQL);
    
    $requete->bindParam(':titre', $titre);
    $requete->bindParam(':date_sortie', $dateSortie);
    $requete->bindParam(':duree', $duree, PDO::PARAM_INT);
    $requete->bindParam(':synopsis', $synopsis);
    $requete->bindParam(':image', $image);
    $requete->bindParam(':id_genre', $idGenre, PDO::PARAM_INT);
    $requete->bindParam(':id_pays', $idPays, PDO::PARAM_INT);
    
    return $requete->execute();
};

?>

