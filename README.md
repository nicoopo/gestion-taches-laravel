# Application de Gestion de Tâches

Une application Laravel simple pour gérer une liste de tâches avec les fonctionnalités de base CRUD.

## Fonctionnalités

- **Lister les tâches** : Affichage de toutes les tâches avec leur titre, description, statut et dates
- **Ajouter une tâche** : Formulaire pour créer de nouvelles tâches
- **Modifier une tâche** : Mise à jour des informations d'une tâche existante
- **Marquer comme terminée** : Bouton pour changer rapidement le statut à "terminée"
- **Supprimer une tâche** : Suppression définitive d'une tâche

## Captures d'écran

*(À ajouter après le développement)*

## Installation

### Prérequis

- PHP 8.2 ou supérieur
- Composer
- Node.js (pour les assets)
- Base de données SQLite (ou MySQL/PostgreSQL si vous préférez)

### Étapes d'installation

1. **Cloner le dépôt**

```bash
git clone https://github.com/nicoopo/gestion-taches-laravel.git
cd gestion-taches-laravel
```

2. **Installer les dépendances**

```bash
composer install
npm install
```

> **Note** : Cette commande installe toutes les dépendances PHP et JavaScript, y compris Bootstrap qui est maintenant intégré localement.

3. **Configurer l'environnement**

Copier le fichier `.env.example` en `.env` et configurer votre base de données :

```bash
cp .env.example .env
php artisan key:generate
```

4. **Exécuter les migrations**

```bash
php artisan migrate
```

5. **Compiler les assets**

```bash
npm run dev
# ou pour la production
npm run build
```

> **Important** : Cette étape compile Bootstrap et TailwindCSS en assets optimisés. Les fichiers compilés sont stockés dans `public/build/assets/`.

6. **Démarrer le serveur de développement**

```bash
php artisan serve
```

L'application sera accessible à l'adresse `http://localhost:8000/tasks`

## Structure du projet

- **Modèle** : `app/Models/Task.php`
- **Contrôleur** : `app/Http/Controllers/TaskController.php`
- **Vues** : `resources/views/tasks/`
- **Routes** : `routes/web.php`
- **Migration** : `database/migrations/xxxx_create_tasks_table.php`

## Choix techniques

1. **Framework** : Laravel 12 pour sa simplicité et ses fonctionnalités intégrées
2. **Base de données** : SQLite par défaut pour la simplicité de déploiement
3. **Interface** : Bootstrap 5 (intégré localement via npm) + TailwindCSS pour un design responsive et moderne
4. **Gestion des assets** : Vite pour la compilation et l'optimisation des ressources
5. **Structure** : Architecture MVC classique de Laravel
6. **Validation** : Validation côté serveur avec messages d'erreur
7. **Sécurité** : Protection CSRF et validation des entrées

## Fonctionnalités futures

Avec plus de temps, j'aurais aimé ajouter :

1. **Authentification** : Système de connexion pour plusieurs utilisateurs
2. **Catégories/Tags** : Organisation des tâches par catégories
3. **Priorités** : Niveaux de priorité pour les tâches
4. **Échéances** : Dates limites pour les tâches
5. **Recherche/Filtres** : Recherche et filtrage avancés
6. **API REST** : Backend API pour une application frontend séparée
7. **Tests automatisés** : Tests unitaires et fonctionnels
8. **Notifications** : Rappels pour les tâches importantes
9. **Export/Import** : Exportation des données en CSV/Excel
10. **Thème sombre** : Option de thème sombre/claire

## Auteur

Créé par Nicolas - 2025

## License

Ce projet est open-source et disponible sous la licence MIT.