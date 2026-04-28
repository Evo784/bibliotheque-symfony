# Projet bibliothèque - Symfony

Petite application de gestion d'une bibliothèque de prêt (livres, catégories, utilisateurs, emprunts).

## Installation

Il faut PHP 8.2+ et Composer.

```
composer install
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
php -S 127.0.0.1:8000 -t public public/index.php
```

Ensuite aller sur http://127.0.0.1:8000

## Comptes pour tester

Admin : admin@biblio.fr / admin123
User : user@biblio.fr / user123

## Ce qu'il y a dedans

- 4 entités : Livre, Categorie, User, Emprunt
- Partie publique (accueil, liste livres, filtre, détail, catégories)
- Partie user connecté (profil, ses emprunts, emprunter un livre)
- Partie admin (CRUD livres + CRUD catégories, liste users, gérer emprunts)
- Login form + sécurité par rôle (admin bloqué aux non-admins)
- Fixtures avec quelques livres pour tester
