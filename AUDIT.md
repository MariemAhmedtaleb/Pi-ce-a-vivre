# Audit de sécurité

Relecture et essais du 25/12/2026 avec Claude Code, sur une copie locale servie par l'Apache de XAMPP.
**Relecture par le groupe :** À COMPLÉTER (date, membres, remarques)

## Essais réalisés

| Risque | Protection | Essai | Résultat |
|---|---|---|---|
| Injection SQL | `requete()` : requêtes préparées partout | Recherche `' OR 1=1 -- ` | Aucun résultat, aucune erreur |
| XSS | `e()` sur chaque donnée affichée | `<script>` dans la recherche et un avis, `<b>` dans un titre | Affiché en texte |
| CSRF | `champJeton()` et `verifierJeton()` | Contact, carnet et suppression sans jeton | Erreur 403 |
| Accès non autorisé | `exigerConnexion()`, `exigerAdmin()` | Pages de gestion en visiteur, puis en membre | Redirection, puis 403 |
| Données d'un autre membre | Identifiant lu dans la session | Supprimer l'avis d'un autre membre | Avis conservé |
| Devenir administrateur | Rôle absent du formulaire | Ajouter `role=admin` à l'inscription | Compte « membre » |
| Suppression accidentelle | Suppression en POST, avec confirmation | Ouvrir la page de suppression | Rien n'est supprimé |
| Données incorrectes | `includes/validation.php` | Formulaire vide, note 9 | Refusés |
| Fichiers internes | `.htaccess` | Ouvrir `sql/base.sql` et `includes/config.php` | Erreur 403 |

Vérifié par lecture du code : mots de passe hachés avec `password_hash()`, session renouvelée à la connexion, erreurs SQL de connexion écrites dans le journal et non à l'écran.

## Problème trouvé et corrigé

Les pages d'erreur 403 et 404 s'affichaient sans leur texte : `header.php` réutilisait la variable `$message`. Elle s'appelle maintenant `$flash`.

## Limites connues

- **Pas de limite d'essais à la connexion.** On peut tester beaucoup de mots de passe à la suite.
- **Le rôle est gardé en session.** Un administrateur rétrogradé garde ses droits jusqu'à sa déconnexion.
- **L'inscription indique qu'un email est déjà utilisé.** Cela révèle que le compte existe.
- **Le compte MySQL est `root` sans mot de passe.** C'est le réglage de XAMPP, à changer sur un vrai serveur.
- **Les mots de passe de test sont publics.** Ils sont dans le README : à changer avant toute mise en ligne.
