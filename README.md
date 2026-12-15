
# FractaLens — Concours d'images fractales

Site web de concours d'images fractales : les participants déposent leurs fractales (Julia, Mandelbrot ou libres),
la galerie est publique, et les utilisateurs connectés peuvent noter et commenter les créations des autres.

Projet réalisé en équipe dans le cadre d'une SAE (BUT informatique).

## Fonctionnalités

**Pour tout le monde (sans compte)**
- Page d'accueil avec les règles du concours et 3 fractales tirées au hasard (titre, auteur, note moyenne)
- Galerie de toutes les fractales, paginée (12 par page)
- Page de détail d'une fractale : image, description, catégorie, dimensions, ligne de commande FractaLens,
  note moyenne et avis des participants

**Pour les utilisateurs connectés**
- Inscription, connexion et déconnexion (Laravel Fortify)
- Modification du profil (nom, adresse mail, mot de passe)
- Dépôt d'une fractale : titre, description, catégorie, ligne de commande, dimensions, miniature et image en grand format
- Suppression de ses propres fractales (leurs avis et leurs images sont supprimés avec)
- Avis sur les fractales des autres : une note de 0 à 5 et un commentaire
- Modification et suppression de ses propres avis

**Pour les administrateurs**
- Liste des utilisateurs et modification de leur profil
- Suppression de n'importe quelle fractale ou de n'importe quel avis

### Règles du concours
- Un utilisateur ne peut donner **qu'un seul avis par fractale**
- Un utilisateur ne peut **pas noter sa propre fractale**
- Seul l'auteur (ou un administrateur) peut modifier ou supprimer un contenu

## Technologies

| Rôle | Outil |
|---|---|
| Framework | Laravel 13 (PHP 8.3 ou plus) |
| Authentification | Laravel Fortify |
| Base de données | SQLite |
| Interface | Tailwind CSS 4, Alpine.js, Font Awesome |
| Build du front | Vite |

## Installation

**Prérequis** : PHP 8.3+ (avec l'extension SQLite), Composer, Node.js et npm.

```bash
# 1. Récupérer le projet
git clone <url-du-depot>
cd <dossier-du-projet>

# 2. Tout installer d'un coup : dépendances PHP et JS, fichier .env, clé de l'application,
#    migrations de la base de données et compilation du front
composer run setup

# 3. Rendre les images accessibles depuis le navigateur (lien public/storage)
php artisan storage:link

# 4. Remplir la base avec des comptes et des fractales de démonstration
php artisan db:seed
```

Pour tout remettre à zéro à n'importe quel moment : `php artisan migrate:fresh --seed`.

## Lancer le site

```bash
php artisan serve
```

Le site est alors accessible sur http://127.0.0.1:8000.

Pour modifier le design avec rechargement automatique, utiliser plutôt `composer run dev`.

## Comptes de démonstration

Créés par `php artisan db:seed`. Le mot de passe est `password` pour tous (à ne jamais utiliser en production).

| Nom | Adresse mail | Rôle |
|---|---|---|
| Admin | admin@example.com | Administrateur |
| Alice | alice@example.com | Utilisateur |
| Bob | bob@example.com | Utilisateur |
| Charlie | charlie@example.com | Utilisateur |
| Diana | diana@example.com | Utilisateur |
| Jean | jean@example.com | Utilisateur |

## Structure du projet

| Dossier | Contenu |
|---|---|
| `app/Models` | Les modèles `User`, `Fractale` et `Avis` |
| `app/Http/Controllers` | `FractaleController`, `AvisController`, `UserController` |
| `app/Policies` | Les droits d'accès (qui peut modifier ou supprimer quoi) |
| `resources/views` | Les pages Blade : `fractales/`, `avis/`, `users/`, `components/` |
| `routes/web.php` | Toutes les routes du site |
| `database/migrations` et `database/seeders` | Structure de la base et données de démonstration |
| `attendus/` | Cahier des charges : diagrammes de classes et dictionnaire de données |

## Équipe

- Deleau Tom : https://github.com/tdeleau335-blip
- Dunocq Louis : https://github.com/LouisDunocq
- Halipré Hugo : https://github.com/hugo-halipre
- Nys Eva : https://github.com/eva-nys
