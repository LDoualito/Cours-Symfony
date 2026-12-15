# Au Fil de l'Eau 🎣

Application Symfony réalisée pour le module Framework Symfony (M1).

Les pêcheurs peuvent partager leurs prises (avec photo), référencer des spots de pêche et commenter les prises des autres.

## Fonctionnalités

- **3 CRUD** : Prises, Spots et Commentaires
- **Upload** d'une photo pour chaque prise et chaque spot (JPG, PNG ou WEBP, 2 Mo max)
- **Inscription** (`/inscription`) avec acceptation de la politique de confidentialité
- **Authentification** avec deux rôles :
  - `ROLE_USER` : ajoute des prises, des spots et des commentaires, modifie / supprime ses prises et ses commentaires, et peut compléter tous les spots (fiches partagées)
  - `ROLE_ADMIN` : peut en plus modifier / supprimer le contenu de tout le monde et supprimer les spots
- Protection CSRF sur les formulaires et les suppressions
- Site responsive (Bootstrap 5) et page de politique de confidentialité (RGPD)
- Tests unitaires et fonctionnels avec PHPUnit

## Prérequis

- PHP 8.2 ou plus (extensions `pdo_mysql` et `fileinfo` activées)
- Composer
- Symfony CLI (facultatif, pour `symfony serve`)
- MySQL 8 (ou MariaDB)

## Installation

1. Cloner le projet et installer les dépendances :

```bash
git clone https://github.com/LDoualito/Cours-Symfony.git
cd Cours-Symfony
composer install
```

2. Configurer la base de données dans un fichier `.env.local` (à créer à la racine) en adaptant l'utilisateur, le mot de passe et le port :

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/peche?serverVersion=8.0.45&charset=utf8mb4"
```

3. Créer la base, lancer les migrations et charger les données de démo :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
```

4. Lancer le serveur :

```bash
symfony serve
```

ou sans Symfony CLI :

```bash
php -S 127.0.0.1:8000 -t public
```

Le site est ensuite disponible sur http://127.0.0.1:8000

## Comptes de test

Tous les comptes ont le mot de passe `peche123`.

| Email | Pseudo | Rôle |
|---|---|---|
| admin@peche.fr | Admin | Administrateur |
| jean@peche.fr | Jean | Utilisateur |
| marie@peche.fr | Marie | Utilisateur |
| paul@peche.fr | Paul | Utilisateur |

## Lancer les tests

```bash
php bin/phpunit
```

## Organisation du code

- `src/Controller` : HomeController, PriseController, SpotController, CommentaireController, RegistrationController, SecurityController
- `src/Entity` : User, Prise, Spot, Commentaire
- `src/Form` : PriseType, SpotType, CommentaireType, RegistrationFormType
- `src/Service/FileUploader.php` : enregistre les photos dans `public/uploads/photos`
- `src/Twig/AppExtension.php` : filtre `poids` et fonction `categorie_prise`
- `src/DataFixtures` : utilisateurs, spots, prises et commentaires de démo (les images de démo sont dans `src/DataFixtures/images` et sont copiées dans `public/uploads/photos` au chargement des fixtures)
- `templates` : vues Twig (layout de base, menu, macros)
- `tests` : test unitaire de l'extension Twig et test fonctionnel du HomeController
