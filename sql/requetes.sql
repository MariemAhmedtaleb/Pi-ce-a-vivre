-- Requêtes utiles, à essayer dans phpMyAdmin (séance 5)

-- 1. Liste : les idées avec le nom de leur pièce
SELECT idees.titre, pieces.nom FROM idees INNER JOIN pieces ON pieces.id = idees.piece_id;

-- 2. Filtre et tri : les idées à moins de 2500 DH, de la moins chère à la plus chère
SELECT titre, budget FROM idees WHERE budget < 2500 ORDER BY budget;

-- 3. Recherche : un mot dans le titre ou la description
SELECT titre FROM idees WHERE titre LIKE '%vert%' OR description LIKE '%vert%';

-- 4. Statistique : nombre d'idées et budget moyen par pièce (LEFT JOIN garde les pièces vides)
SELECT pieces.nom, COUNT(idees.id) AS nb, ROUND(AVG(idees.budget)) AS budget_moyen
FROM pieces LEFT JOIN idees ON idees.piece_id = pieces.id
GROUP BY pieces.id, pieces.nom;

-- 5. Note moyenne de chaque idée qui a reçu un avis
SELECT idees.titre, ROUND(AVG(avis.note), 1) AS moyenne, COUNT(*) AS nb
FROM avis INNER JOIN idees ON idees.id = avis.idee_id
GROUP BY idees.id, idees.titre;
