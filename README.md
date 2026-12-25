# Pièce à Vivre

Un site d'idées déco classées par pièce, pour les personnes qui veulent décorer leur maison une pièce à la fois.

## Équipe
- Mariem Ahmed Taleb et Narjes Chbira
## Fonctionnalités
- Visiteur : voir les idées, les rechercher, les filtrer et les trier, calculer un budget, écrire un message, s'inscrire
- Membre connecté : garder des idées dans son carnet, donner ou supprimer son avis, voir son compte
- Administrateur : ajouter, modifier et supprimer des idées, supprimer un avis, lire et supprimer les messages

## Installation (XAMPP)
1. Copier le dossier `piece-a-vivre` dans `htdocs/`.
2. Démarrer Apache et MySQL. Dans phpMyAdmin, créer la base `piece_a_vivre` (interclassement utf8mb4_unicode_ci),
   puis importer `sql/base.sql`.
3. Vérifier les paramètres de connexion dans `includes/config.php`.
4. Ouvrir http://localhost/piece-a-vivre/

## Comptes de test
| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@mundiapolis.ma| A12345678|
| Membre |Client@mundiapolis.ma | A12345678 |

## Structure de la base de données
- `pieces` : les pièces de la maison
- `idees` : table principale, 12 lignes (relation 1-N : une pièce contient plusieurs idées, clé étrangère `piece_id`)
- `utilisateurs` : les comptes et leur rôle
- `favoris` : le carnet (relation N-N entre `utilisateurs` et `idees`)
- `avis` : une note et un commentaire (relation avec `idees` et `utilisateurs`, un seul avis par personne et par idée)
- `messages` : les messages du formulaire de contact

Cinq requêtes d'exemple sont dans `sql/requetes.sql`.

## Sécurité
Mesures mises en place : requêtes préparées, échappement des sorties avec `e()`, validation côté serveur, jetons CSRF,

## Tests
`C:\xampp\php\php.exe tests\test-validation.php`

## Répartition du travail

### Narjis
- Inscription : `inscription.php`
- Connexion : `connexion.php`
- Administration : `admin.php`

### Mariem
- Page d'accueil : `index.php`
- Développement des autres fonctionnalités.
- Participation à l'intégration et aux tests.