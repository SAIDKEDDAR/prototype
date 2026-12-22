<?php
require __DIR__ . "/functions.php";

$siteTitle = "Portfolio";
$nom = "SAID";
$email = "saidkeddar0@gmail.com";
$texts = "Je suis un apprenant curieux et motivé. Je découvre le développement web et je pratique en créant des pages simples. Mon objectif est de progresser projet après projet.";
$date = "2026-11-18";

$navigation = [
    "#a-propos" => "À propos",
    "#projet"   => "Mes projets",
    "#contact"  => "Contact"
];

$projets = lireJson("projets.json");

require __DIR__ . "/index-template.php";