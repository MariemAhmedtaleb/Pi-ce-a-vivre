<?php
// Réglages du site (séance 3)
date_default_timezone_set("Africa/Casablanca");

const NOM_SITE = "Pièce à Vivre";
const SLOGAN = "Des idées déco pour chaque pièce de la maison";

// Connexion à la base : valeurs par défaut de XAMPP
const DB_HOST = "localhost";
const DB_NAME = "piece_a_vivre";
const DB_USER = "root";
const DB_PASS = "";

const IDEES_PAR_PAGE = 6;

// Listes utilisées par les formulaires ET par la validation
const STYLES = ["Moderne", "Bohème", "Scandinave", "Rétro", "Nature"];
const NIVEAUX = [1 => "Facile", 2 => "Moyen", 3 => "Avancé"];
const OBJETS = ["Question", "Conseil déco", "Autre"];
