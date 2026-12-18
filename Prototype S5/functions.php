<?php
function lireJson($fichier){
    $chemin = __DIR__ . "/data" . $fichier;
    if(!file_exists($chemin)){
        return [];
    }
    $contenu = file_get_contents($chemin);
    $porjets = json_decode($contenu, true);

    return is_array($porjets) ? $porjets : [];
}