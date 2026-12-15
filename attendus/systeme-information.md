![Diagramme de classe](diagame%20de%20class%20v2.png)

Figure: Diagramme de classe.

| Entité     | Attribut                    | Type             | Contraintes                                                           |
|------------|-----------------------------|------------------|-----------------------------------------------------------------------|
| `User`     | `id`                        | BIGINT           | Clé primaire, auto-incrémentée                                        |
| `User`     | `name`                      | VARCHAR(255)     | Obligatoire                                                           |
| `User`     | `email`                     | VARCHAR(255)     | Obligatoire, unique                                                   |
| `User`     | `email_verified_at`         | TIMESTAMP        | Facultatif                                                            |
| `User`     | `password`                  | VARCHAR(255)     | Obligatoire (haché)                                                   |
| `User`     | `two_factor_secret`         | TEXT             | Facultatif                                                            |
| `User`     | `two_factor_recovery_codes` | TEXT             | Facultatif                                                            |
| `User`     | `two_factor_confirmed_at`   | TIMESTAMP        | Facultatif                                                            |
| `User`     | `is_admin`                  | BOOLEAN          | Obligatoire, défaut `false`                                           |
| `User`     | `remember_token`            | VARCHAR(100)     | Facultatif                                                            |
| `User`     | `created_at` / `updated_at` | TIMESTAMP        | Facultatif                                                            |
| `Fractale` | `id`                        | BIGINT           | Clé primaire, auto-incrémentée                                        |
| `Fractale` | `user_id`                   | BIGINT           | Clé étrangère vers `User.id`, obligatoire, suppression en cascade     |
| `Fractale` | `titre`                     | VARCHAR(150)     | Obligatoire                                                           |
| `Fractale` | `description`               | TEXT             | Obligatoire                                                           |
| `Fractale` | `categorie`                 | VARCHAR(50)      | Obligatoire (`Julia`, `Mandelbrot` ou `Libre`)                        |
| `Fractale` | `ligne_commande`            | TEXT             | Obligatoire (commande FractaLens qui a généré l'image)                |
| `Fractale` | `height`                    | INT              | Obligatoire, ≥ 1 (hauteur en pixels)                                  |
| `Fractale` | `width`                     | INT              | Obligatoire, ≥ 1 (largeur en pixels)                                  |
| `Fractale` | `auteur`                    | VARCHAR(100)     | Obligatoire (nom de l'auteur au moment du dépôt)                      |
| `Fractale` | `date_creation`             | DATE             | Obligatoire                                                           |
| `Fractale` | `chemin_thubnail`           | VARCHAR(100)     | Obligatoire (chemin de la miniature)                                  |
| `Fractale` | `chemin_grand`              | VARCHAR(100)     | Obligatoire (chemin de l'image grand format)                          |
| `Fractale` | `created_at` / `updated_at` | TIMESTAMP        | Facultatif                                                            |
| `Avis`     | `id`                        | BIGINT           | Clé primaire, auto-incrémentée                                        |
| `Avis`     | `user_id`                   | BIGINT           | Clé étrangère vers `User.id`, obligatoire, suppression en cascade     |
| `Avis`     | `fractale_id`               | BIGINT           | Clé étrangère vers `Fractale.id`, obligatoire, suppression en cascade |
| `Avis`     | `valeur`                    | TINYINT UNSIGNED | Obligatoire, entre 1 et 5                                             |
| `Avis`     | `avis`                      | TEXT             | Obligatoire (texte de l'avis)                                         |
| `Avis`     | `created_at` / `updated_at` | TIMESTAMP        | Facultatif                                                            |
| `Avis`     | (`user_id`, `fractale_id`)  | —                | Unique : un utilisateur donne un seul avis par fractale               |

Table: Dictionnaire des données.

| Association         | Cardinalité | Signification                                 |
|---------------------|-------------|-----------------------------------------------|
| `User` → `Fractale` | 1 — 0..*    | Un utilisateur dépose zéro ou plusieurs fractales |
| `User` → `Avis`     | 1 — 0..*    | Un utilisateur donne zéro ou plusieurs avis   |
| `Fractale` → `Avis` | 1 — 0..*    | Une fractale reçoit zéro ou plusieurs avis    |

