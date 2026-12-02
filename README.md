# API Bibliothèque

Projet API REST Laravel 13 protégé par jetons Sanctum, réalisé dans le cadre de l'Atelier Framework Côté Serveur (3e année MDW, ISET Sidi Bouzid).

Auteur : Firas ben yacoub, groupe MDW32.

## Architecture

- **Ressource principale** : `Book` (`App\Models\Book`), avec titre, slug unique, résumé, année de publication, disponibilité (`is_available`), propriétaire (`user_id`) et rayon (`shelf_id`).
- **Ressource parente** : `Shelf` (`App\Models\Shelf`), avec nom, slug unique et comptage des livres disponibles.
- **Propriétaire** : `User` (`App\Models\User`) avec `HasApiTokens` et colonne `role` (`member` par défaut, `admin`).
- **Autorisations** : `BookPolicy` (`view`, `create`, `update`, `delete`) et Form Requests (`StoreBookRequest`, `UpdateBookRequest`, `IndexBookRequest`).

## Routes disponibles

| Méthode | URI | Nom | Action | Protection |
|---|---|---|---|---|
| POST | `/api/login` | `api.login` | `Api\AuthController@login` | Public |
| POST | `/api/logout` | `api.logout` | `Api\AuthController@logout` | `auth:sanctum` |
| GET | `/api/user` | - | Closure | `auth:sanctum` |
| GET | `/api/books` | `api.books.index` | `Api\BookController@index` | Public |
| GET | `/api/books/{book}` | `api.books.show` | `Api\BookController@show` | `BookPolicy@view` |
| POST | `/api/books` | `api.books.store` | `Api\BookController@store` | `auth:sanctum` |
| PUT | `/api/books/{book}` | `api.books.update` | `Api\BookController@update` | `auth:sanctum` + `BookPolicy@update` |
| DELETE | `/api/books/{book}` | `api.books.destroy` | `Api\BookController@destroy` | `auth:sanctum` + `BookPolicy@delete` |
| GET | `/api/shelves` | `api.shelves.index` | `Api\ShelfController@index` | Public |
| GET | `/api/shelves/{shelf}` | `api.shelves.show` | `Api\ShelfController@show` | Public |

## Installation

```bash
git clone https://github.com/Firas-by/api-bibliotheque.git
cd api-bibliotheque
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan test
```

Comptes de démonstration (mot de passe `password`) :
- `admin@example.com` (rôle `admin`)
- `membre@example.com` (rôle `member`)
