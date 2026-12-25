<?php
require_once __DIR__ . "/includes/init.php";

exigerPost();
$_SESSION = [];
session_regenerate_id(true);
flash("succes", "Vous êtes déconnecté.");
rediriger("index.php");
