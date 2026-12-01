# GESTOCK — TP02 Corrigé formateur
Laravel 13 / PostgreSQL 18 / MVC classique. Réservé au formateur. Démonstration locale uniquement, sans authentification ni RBAC (bonus non implémenté). Aucun Livewire, Action ou Service. Les catégories sont préchargées. Aucun mouvement de stock.

## Installation
PHP compatible Laravel 13, extensions PDO pgsql, Composer 2, PostgreSQL 18. `bash install.sh gestock-app` crée un nouveau projet Laravel et copie les fichiers du corrigé. Créer une base et un utilisateur PostgreSQL dédiés, configurer DB_CONNECTION=pgsql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD dans `.env`. Puis `cd gestock-app`, `php artisan migrate --seed`, `php artisan serve --host=127.0.0.1`. Ouvrir http://127.0.0.1:8000/articles. Aucun npm nécessaire (CSS intégré). Ne pas exposer sur Internet.

## Explication
Resource routes : index/create/store/show/edit/update/destroy. Le contrôleur valide puis utilise Eloquent; le modèle Article appartient à Category, la catégorie possède plusieurs articles. `with` évite N+1. La clé étrangère interdit la suppression d'une catégorie utilisée. Le formulaire partagé conserve old() et les valeurs existantes. Le champ caché transmet 0 lorsque la case est décochée. La référence unique ignore uniquement le modèle chargé lors de la modification. Les statistiques sont globales, les filtres s'appliquent à la liste. Le prix et le seuil ont des contraintes SQL. La suppression physique est réservée aux données de ce laboratoire sans mouvements.

## Tests
Configurer une base PostgreSQL de test distincte dans `.env.testing`, vérifier que phpunit.xml ne force pas SQLite (retirer les variables DB_CONNECTION et DB_DATABASE de ce fichier si présentes). `php artisan test --filter=ArticleTest`. RefreshDatabase efface les données de la base de test : ne jamais utiliser une base réelle. Tests d'intégration fournis mais non exécutés ici. Pas de lockfile : Composer résout les dépendances à l'installation.
