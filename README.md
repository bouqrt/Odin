# Odin

Bibliothèque personnelle de [Bouchra El Qartit](https://github.com/bouqrt). Conserver des liens utiles, les annoter et retrouver une ressource par dossier, étiquette, domaine ou mot du titre.

![Odin en mode sombre](docs/screenshots/bibliotheque-1440.png)

## Explorer

Lancer `docker compose up --build demo` et ouvrir [la démo locale](http://localhost:8097). Choisir **Découvrir la démo** pour explorer 16 liens, quatre dossiers et quatre étiquettes sans inscription. La démonstration est en lecture seule et l’ouverture des liens mène aux sites externes. Adresse publique en attente de validation.

[Liste en mode clair](docs/screenshots/liste-1440.png) · [Mobile](docs/screenshots/bibliotheque-375.png) · [Organisation](docs/screenshots/organisation-1440.png) · [Ajout en mode local](docs/screenshots/ajout-1440.png)

## Fonctionnalités

Recherche multicritère, favoris, affichage en grille ou en liste, pagination, compteurs personnels et thème persistant. Dans Organisation, exporter la bibliothèque au format JSON. Pour la réimporter dans un compte personnel, utiliser un fichier de 2 Mo maximum et 500 entrées au plus. Les URL déjà présentes restent inchangées.

## Architecture

Laravel 12, Blade, PHP 8.4+, Eloquent, Vite et Pest. La session et le middleware de statut contrôlent l’accès. Les recherches restent limitées au propriétaire. Un utilisateur possède des dossiers, des liens et des étiquettes. Chaque lien appartient à un dossier et la table link_tag représente les associations multiples. Le contrôleur valide les identifiants et limite les URL à HTTP et HTTPS.

Le commit de fusion 8901238 réunit les tags de Larabookmark et les contrôles d’accès de fix/php-maintenance. La migration suivante ajoute les notes et les favoris.

## Installation

Avec Composer 2, Node 22 et PHP avec PDO SQLite, préparer une base locale.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
```

Dans .env définir DB_CONNECTION=sqlite, enlever la ligne DB_DATABASE et conserver ODIN_DEMO=false. Créer un compte, un dossier et des liens après le démarrage.

```sh
php artisan migrate
npm ci
npm run build
php vendor/bin/pest
composer audit
npm audit
php artisan serve
```

Le conteneur de démo configure ODIN_DEMO=true, utilise SQLite sur database/demo.sqlite et exécute DemoSeeder. Ne pas alimenter la démonstration avec des données personnelles.

## Déploiement

Pour la démo, importer render.yaml depuis la branche de modernisation sur Render, vérifier le plan gratuit et tester /up. Pour une installation persistante, renseigner .env avec APP_KEY, APP_URL, DB_PASSWORD et le serveur SMTP. Lancer `docker compose --profile persistent up --build app`, protéger le port 8098 derrière un proxy HTTPS, activer les cookies sécurisés et sauvegarder PostgreSQL.

Perspectives de développement : extension de navigateur, import HTML, détection de doublons après normalisation et historique des modifications.

[Guide d’entretien](docs/INTERVIEW_GUIDE.md)
