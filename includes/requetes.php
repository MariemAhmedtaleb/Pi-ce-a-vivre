<?php
// Toutes les requêtes SQL (séances 5, 6 et 7).
// Les valeurs ne sont jamais collées dans le SQL : elles remplacent les « ? ».

/** Prépare et exécute une requête. Toutes les fonctions ci-dessous passent par elle. */
function requete($pdo, $sql, $valeurs = [])
{
    $requete = $pdo->prepare($sql);
    foreach ($valeurs as $i => $valeur) {
        // LIMIT et OFFSET exigent de vrais entiers
        $requete->bindValue($i + 1, $valeur, is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $requete->execute();
    return $requete;
}

// ----- Pièces -----
/** Toutes les pièces, avec leur nombre d'idées (0 si la pièce est vide) et une photo. */
function pieces($pdo)
{
    return requete($pdo,
        "SELECT pieces.id, pieces.nom, COUNT(idees.id) AS nb, MIN(idees.image) AS image
         FROM pieces
         LEFT JOIN idees ON idees.piece_id = pieces.id
         GROUP BY pieces.id, pieces.nom
         ORDER BY pieces.id"
    )->fetchAll();
}

// ----- Idées : recherche -----
// Un filtre vide (0 ou "") est ignoré grâce au « ? = 0 OR … ».
const FILTRES = "(? = 0 OR idees.piece_id = ?)
             AND (? = '' OR idees.style = ?)
             AND (? = 0 OR idees.budget <= ?)
             AND (idees.titre LIKE ? OR idees.description LIKE ?)";

// Tris autorisés : une colonne ne peut pas être un « ? », on choisit donc dans cette liste
const TRIS = [
    "recent" => "idees.date_ajout DESC",
    "budget" => "idees.budget ASC",
    "titre"  => "idees.titre ASC",
];

/** Valeurs des « ? » de FILTRES, dans le même ordre. */
function valeursFiltres($f)
{
    $mot = "%" . addcslashes($f["mot"], "%_\\") . "%";
    return [$f["piece"], $f["piece"], $f["style"], $f["style"], $f["budget"], $f["budget"], $mot, $mot];
}

/** Nombre d'idées qui correspondent aux filtres, pour la pagination. */
function compterIdees($pdo, $f)
{
    return (int) requete($pdo, "SELECT COUNT(*) FROM idees WHERE " . FILTRES, valeursFiltres($f))->fetchColumn();
}

/** Une page d'idées filtrées et triées. */
function chercherIdees($pdo, $f, $limite, $debut)
{
    $tri = TRIS[$f["tri"]] ?? TRIS["recent"];
    return requete($pdo,
        "SELECT idees.*, pieces.nom AS piece
         FROM idees
         INNER JOIN pieces ON pieces.id = idees.piece_id
         WHERE " . FILTRES . "
         ORDER BY $tri, idees.id DESC
         LIMIT ? OFFSET ?",
        [...valeursFiltres($f), $limite, $debut]
    )->fetchAll();
}

// ----- Idées : lire, ajouter, modifier, supprimer (CRUD) -----
/** Une idée, ou false si elle n'existe pas. */
function trouverIdee($pdo, $id)
{
    return requete($pdo,
        "SELECT idees.*, pieces.nom AS piece
         FROM idees
         INNER JOIN pieces ON pieces.id = idees.piece_id
         WHERE idees.id = ?",
        [$id]
    )->fetch();
}

/** Une idée, ou une page 404 si l'identifiant n'est pas valide ou n'existe pas. */
function ideeOu404($pdo, $id)
{
    $idee = trouverIdee($pdo, entier($id));
    if (!$idee) {
        arreter(404, "Cette idée n'existe pas.");
    }
    return $idee;
}

/** Ajoute une idée déjà validée. */
function ajouterIdee($pdo, $i)
{
    requete($pdo,
        "INSERT INTO idees (titre, description, etapes, piece_id, style, budget, niveau, image, couleur1, couleur2, couleur3, coup_de_coeur)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
        [$i["titre"], $i["description"], $i["etapes"], $i["piece_id"], $i["style"], $i["budget"], $i["niveau"],
         $i["image"], $i["couleur1"], $i["couleur2"], $i["couleur3"], $i["coup_de_coeur"]]
    );
}

/** Remplace les valeurs d'une idée. */
function modifierIdee($pdo, $id, $i)
{
    requete($pdo,
        "UPDATE idees
         SET titre = ?, description = ?, etapes = ?, piece_id = ?, style = ?, budget = ?, niveau = ?,
             image = ?, couleur1 = ?, couleur2 = ?, couleur3 = ?, coup_de_coeur = ?
         WHERE id = ?",
        [$i["titre"], $i["description"], $i["etapes"], $i["piece_id"], $i["style"], $i["budget"], $i["niveau"],
         $i["image"], $i["couleur1"], $i["couleur2"], $i["couleur3"], $i["coup_de_coeur"], $id]
    );
}

/** Supprime une idée ; ses avis et favoris partent avec elle (ON DELETE CASCADE). */
function supprimerIdee($pdo, $id)
{
    requete($pdo, "DELETE FROM idees WHERE id = ?", [$id]);
}

// ----- Utilisateurs -----
/** Un utilisateur à partir de son email, ou false. */
function trouverUtilisateur($pdo, $email)
{
    return requete($pdo, "SELECT * FROM utilisateurs WHERE email = ?", [$email])->fetch();
}

/** Le rôle n'est pas demandé : un nouvel inscrit est toujours « membre ». */
function ajouterUtilisateur($pdo, $nom, $email, $motDePasse)
{
    requete($pdo,
        "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)",
        [$nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT)]
    );
}

/** Un utilisateur à partir de son identifiant, ou false. */
function trouverUtilisateurParId($pdo, $id)
{
    return requete($pdo, "SELECT * FROM utilisateurs WHERE id = ?", [$id])->fetch();
}

// ----- Carnet (favoris) -----
/** Les idées gardées par un membre, de la plus récente à la plus ancienne. */
function carnet($pdo, $utilisateurId)
{
    return requete($pdo,
        "SELECT idees.*, pieces.nom AS piece
         FROM favoris
         INNER JOIN idees ON idees.id = favoris.idee_id
         INNER JOIN pieces ON pieces.id = idees.piece_id
         WHERE favoris.utilisateur_id = ?
         ORDER BY favoris.date_ajout DESC, idees.id DESC",
        [$utilisateurId]
    )->fetchAll();
}

/** Vrai si l'idée est déjà dans le carnet du membre. */
function estFavori($pdo, $utilisateurId, $ideeId)
{
    return (bool) requete($pdo, "SELECT 1 FROM favoris WHERE utilisateur_id = ? AND idee_id = ?", [$utilisateurId, $ideeId])->fetch();
}

/** IGNORE : ajouter deux fois la même idée ne crée ni erreur ni doublon. */
function ajouterFavori($pdo, $utilisateurId, $ideeId)
{
    requete($pdo, "INSERT IGNORE INTO favoris (utilisateur_id, idee_id) VALUES (?, ?)", [$utilisateurId, $ideeId]);
}

/** Retire une idée du carnet du membre. */
function retirerFavori($pdo, $utilisateurId, $ideeId)
{
    requete($pdo, "DELETE FROM favoris WHERE utilisateur_id = ? AND idee_id = ?", [$utilisateurId, $ideeId]);
}

// ----- Avis -----
/** Les avis d'une idée, avec le nom de leur auteur. */
function avis($pdo, $ideeId)
{
    return requete($pdo,
        "SELECT avis.*, utilisateurs.nom
         FROM avis
         INNER JOIN utilisateurs ON utilisateurs.id = avis.utilisateur_id
         WHERE avis.idee_id = ?
         ORDER BY avis.date_avis DESC, avis.id DESC",
        [$ideeId]
    )->fetchAll();
}

/** Un seul avis par personne et par idée : le nouveau remplace l'ancien. */
function enregistrerAvis($pdo, $ideeId, $utilisateurId, $note, $commentaire)
{
    requete($pdo,
        "INSERT INTO avis (idee_id, utilisateur_id, note, commentaire) VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE note = ?, commentaire = ?",
        [$ideeId, $utilisateurId, $note, $commentaire, $note, $commentaire]
    );
}

/** On ne supprime que son propre avis, sauf l'administrateur. */
function supprimerAvis($pdo, $avisId, $utilisateurId, $admin)
{
    requete($pdo, "DELETE FROM avis WHERE id = ? AND (utilisateur_id = ? OR ? = 1)", [$avisId, $utilisateurId, (int) $admin]);
}

// ----- Messages de contact -----
/** Enregistre un message de contact déjà validé. */
function ajouterMessage($pdo, $m)
{
    requete($pdo,
        "INSERT INTO messages (nom, email, objet, message) VALUES (?, ?, ?, ?)",
        [$m["nom"], $m["email"], $m["objet"], $m["message"]]
    );
}

/** Tous les messages, du plus récent au plus ancien. */
function messages($pdo)
{
    return requete($pdo, "SELECT * FROM messages ORDER BY date_envoi DESC, id DESC")->fetchAll();
}

/** Supprime un message. */
function supprimerMessage($pdo, $id)
{
    requete($pdo, "DELETE FROM messages WHERE id = ?", [$id]);
}
