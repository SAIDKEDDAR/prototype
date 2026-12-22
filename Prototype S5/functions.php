<?php

function lireJson($fichier){

    $chemin = __DIR__ . "/data/" . $fichier;

    if(!file_exists($chemin)){
        return [];
    }

    $contenu = file_get_contents($chemin);
    $donnees = json_decode($contenu, true);

    return is_array($donnees) ? $donnees : [];
    
}