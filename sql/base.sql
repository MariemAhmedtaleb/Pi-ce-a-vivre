-- Pièce à Vivre : structure et données de test
-- Créer une base vide « piece_a_vivre » (utf8mb4_unicode_ci), puis importer ce fichier dedans.
SET NAMES utf8mb4;

CREATE TABLE pieces (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom  VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Table principale. Relation 1-N : une pièce contient plusieurs idées.
CREATE TABLE idees (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titre        VARCHAR(100) NOT NULL,
    description  TEXT NOT NULL,
    etapes       TEXT NOT NULL,               -- une étape par ligne
    piece_id     INT UNSIGNED NOT NULL,
    style        VARCHAR(30) NOT NULL,
    budget       INT UNSIGNED NOT NULL,       -- en dirhams
    niveau       TINYINT UNSIGNED NOT NULL,   -- 1 facile, 2 moyen, 3 avancé
    image        VARCHAR(100) NOT NULL,
    couleur1     CHAR(7) NOT NULL,
    couleur2     CHAR(7) NOT NULL,
    couleur3     CHAR(7) NOT NULL,
    coup_de_coeur TINYINT(1) NOT NULL DEFAULT 0,
    date_ajout   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (piece_id) REFERENCES pieces(id)
) ENGINE=InnoDB;

CREATE TABLE utilisateurs (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom               VARCHAR(50) NOT NULL,
    email             VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe      VARCHAR(255) NOT NULL,
    role              ENUM('membre', 'admin') NOT NULL DEFAULT 'membre',
    date_inscription  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Relation N-N : un membre garde plusieurs idées, une idée est gardée par plusieurs membres.
CREATE TABLE favoris (
    utilisateur_id  INT UNSIGNED NOT NULL,
    idee_id         INT UNSIGNED NOT NULL,
    date_ajout      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (utilisateur_id, idee_id),
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (idee_id) REFERENCES idees(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE avis (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    idee_id         INT UNSIGNED NOT NULL,
    utilisateur_id  INT UNSIGNED NOT NULL,
    note            TINYINT UNSIGNED NOT NULL CHECK (note BETWEEN 1 AND 5),
    commentaire     TEXT NOT NULL,
    date_avis       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (idee_id, utilisateur_id),          -- un seul avis par personne
    FOREIGN KEY (idee_id) REFERENCES idees(id) ON DELETE CASCADE,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE messages (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(50) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    objet       VARCHAR(30) NOT NULL,
    message     TEXT NOT NULL,
    date_envoi  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO pieces (id, nom) VALUES
(1, 'Salon'), (2, 'Chambre'), (3, 'Cuisine'), (4, 'Salle de bain'), (5, 'Bureau'), (6, 'Balcon');

INSERT INTO idees (titre, description, etapes, piece_id, style, budget, niveau, image, couleur1, couleur2, couleur3, date_ajout) VALUES
('Un salon gris clair qui respire', 'Un canapé gris, un parquet miel et beaucoup de lumière : le salon paraît plus grand sans pousser les murs.', 'Garder les murs blancs et dégager le passage.\nCentrer le canapé gris sur le mur le plus long.\nPoser un tapis rayé et une table basse blanche.\nAjouter un vase rosé et une grande plante pour la couleur.', 1, 'Scandinave', 4500, 1, 'salon-gris-clair.webp', '#e9ebf0', '#8b8b90', '#d98c74', '2026-12-24 10:00:00'),
('Fauteuils moutarde sur mur graphique', 'Des panneaux gris posés en diagonale et deux fauteuils jaunes : le mur devient le décor principal du salon.', 'Tracer les diagonales au ruban de masquage.\nFixer les panneaux ou peindre chaque zone dans un gris différent.\nPlacer deux fauteuils moutarde devant le mur.\nFinir avec une plante et des coussins à motifs.', 1, 'Rétro', 3800, 3, 'salon-graphique.jpg', '#b9b6b8', '#e0a11b', '#6b4a32', '2026-12-12 10:00:00'),
('Une chambre claire réveillée par le jaune', 'Une base grise et blanche, puis quelques touches de jaune et de bleu dans le linge de lit. Facile à changer selon la saison.', 'Choisir une tête de lit claire et rembourrée.\nMettre un linge de lit à motifs jaunes et bleus.\nAjouter un coussin jaune uni.\nPoser une lampe sur chaque table de chevet.', 2, 'Moderne', 2200, 1, 'chambre-bleue.webp', '#d9d8d3', '#3f4a54', '#d3bd2f', '2026-12-23 10:00:00'),
('La chambre anthracite et prune', 'Un mur foncé derrière le lit crée une ambiance d''hôtel. Le coussin prune suffit à réchauffer l''ensemble.', 'Poser un papier peint gris foncé derrière le lit.\nInstaller deux lampes identiques de chaque côté.\nChoisir une housse de couette claire à motif végétal.\nAjouter un seul coussin prune au centre.', 2, 'Moderne', 2600, 2, 'chambre-prune.webp', '#5c5c63', '#6a2348', '#d8d0c4', '2026-12-10 10:00:00'),
('La cuisine bois et rouge, ouverte sur la table', 'Un îlot en bois éclairé, un mur rouge et des chaises orange : la cuisine devient l''endroit où l''on reçoit.', 'Peindre un seul mur en rouge profond.\nInstaller un îlot avec un plan de travail en bois.\nPlacer un éclairage chaud sous la hotte et les étagères.\nChoisir des chaises orange transparentes.', 3, 'Moderne', 9500, 3, 'cuisine-orange.webp', '#b3200f', '#d9a066', '#1a1210', '2026-12-22 10:00:00'),
('Des carreaux verts pour une petite cuisine', 'Une crédence à motifs apporte toute la couleur. Le reste reste blanc et noir pour ne pas charger une pièce étroite.', 'Mesurer la zone entre le plan de travail et les meubles hauts.\nPoser des carreaux à motifs ou des adhésifs lavables.\nGarder des façades blanches.\nChoisir un plan de travail noir, facile à nettoyer.', 3, 'Rétro', 1900, 2, 'cuisine-carreaux-verts.webp', '#4aa53a', '#1f7fa8', '#1a1a1a', '2026-12-08 10:00:00'),
('Oser le rouge dans la salle de bain', 'Dans une petite pièce, une couleur forte fonctionne très bien si le meuble et le miroir restent classiques.', 'Appliquer une peinture spéciale pièces humides.\nInstaller un meuble en bois sous la vasque.\nEncadrer le miroir avec deux appliques.\nAccrocher un tableau protégé par un verre.', 4, 'Rétro', 3400, 2, 'bain-rouge.webp', '#b5391f', '#6b4423', '#ece6dc', '2026-12-21 10:00:00'),
('La baignoire îlot et le sol en ardoise', 'Une baignoire posée au milieu, un sol sombre et un tapis rose pâle : peu d''objets, mais bien choisis.', 'Vérifier l''arrivée d''eau et le poids supporté par le sol.\nPoser un carrelage effet ardoise.\nInstaller la baignoire à distance des murs.\nAdoucir avec un tapis de bain rose pâle.', 4, 'Moderne', 14500, 3, 'bain-baignoire.webp', '#f1efec', '#6d6258', '#c9a79c', '2026-12-06 10:00:00'),
('Un bureau blanc face aux arbres', 'La fenêtre fait le décor : un bureau blanc, une lampe simple et rien d''autre pour rester concentré.', 'Placer le bureau près de la fenêtre, sans tourner le dos à la lumière.\nChoisir un bureau blanc avec un tiroir.\nAjouter une lampe orientable.\nLimiter la décoration à deux ou trois objets.', 5, 'Scandinave', 2100, 1, 'bureau-fenetre.jpg', '#f3f2ef', '#6f9a5b', '#a9b0b5', '2026-12-20 10:00:00'),
('Le bureau en bois au soleil du matin', 'Un vieux bureau en bois, des rideaux légers et une plante : un coin de travail chaleureux avec des meubles de récupération.', 'Chercher un bureau en bois d''occasion.\nLe poncer et le protéger avec une cire.\nSuspendre des rideaux clairs et fins.\nPoser une plante du côté de la fenêtre.', 5, 'Nature', 1200, 2, 'bureau-plantes.jpg', '#9a5a2c', '#e8d9a8', '#5f7f3a', '2026-12-04 10:00:00'),
('Le balcon en rotin et tapis coloré', 'Deux fauteuils ronds en rotin et un tapis à motifs suffisent pour créer un vrai coin salon dehors.', 'Nettoyer le sol et dérouler un tapis d''extérieur.\nInstaller deux fauteuils en rotin.\nPlacer une petite table en bois au milieu.\nAjouter une plante grasse, facile à entretenir.', 6, 'Bohème', 1600, 1, 'balcon-rotin.jpg', '#c08a4e', '#c8444f', '#3f5a34', '2026-12-19 10:00:00'),
('Une terrasse tropicale pour manger dehors', 'De grandes plantes en pot entourent la table : on se croirait en vacances, même en ville.', 'Choisir deux grandes plantes à larges feuilles.\nLes mettre dans des pots blancs, lourds et stables.\nInstaller une table et des chaises en métal noir.\nPrévoir un parasol coloré.', 6, 'Nature', 3900, 1, 'balcon-tropical.jpg', '#3f8f3a', '#d9402a', '#2a2a2c', '2026-12-02 10:00:00');

UPDATE idees SET coup_de_coeur = 1 WHERE id IN (2, 5, 11);

-- Comptes de test : mots de passe dans README.md, hachés ici avec password_hash()
INSERT INTO utilisateurs (id, nom, email, mot_de_passe, role) VALUES
(1, 'Administrateur', 'admin@pieceavivre.example', '$2y$12$fQnN2gHKEsKKOSnIp9vhXeM8IHggNZpeJztIlodCgrD8K.ZJprz0O', 'admin'),
(2, 'Membre Test', 'membre@pieceavivre.example', '$2y$12$Kk/VxaX0vtgPaGm7baZxyeuc0LFHphmjPX1J01ecPcijawXj7AsjG', 'membre');

INSERT INTO favoris (utilisateur_id, idee_id) VALUES (2, 1), (2, 11);

INSERT INTO avis (idee_id, utilisateur_id, note, commentaire) VALUES
(1, 2, 5, 'Exemple d''avis : la grande plante change vraiment la pièce.'),
(5, 2, 4, 'Exemple d''avis : très chaleureux, mais prévoir du temps pour les travaux.');

INSERT INTO messages (nom, email, objet, message) VALUES
('Visiteur Test', 'visiteur@pieceavivre.example', 'Conseil déco', 'Exemple de message : quelle couleur choisir pour un couloir sombre ?');
