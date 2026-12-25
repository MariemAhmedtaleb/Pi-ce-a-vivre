<?php
require_once __DIR__ . "/includes/init.php";

exigerConnexion();
exigerPost();
supprimerAvis($pdo, entier(champ("avis_id")), monId(), estAdmin());
rediriger("idee.php?id=" . entier(champ("idee_id")));
