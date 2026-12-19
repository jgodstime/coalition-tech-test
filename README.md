# Task Manager

Simple task management app built with Laravel 13 and MySQL.

- Create, edit and delete tasks
- Drag and drop tasks to reorder them (#1 is at the top)
- Group tasks into projects and filter the list by project

The task logic lives in `app/Services/TaskService.php`. The frontend is plain Blade, CSS and JavaScript, so there's no `npm` build step.

## Requirements

- PHP 8.3+
- Composer
- MySQL

## Setup

```bash
git clone <repository-url> task-manager
cd task-manager
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database (e.g. `coalition_tech`) and update the `DB_*` values in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coalition_tech
DB_USERNAME=root
DB_PASSWORD=
```

Run the migrations (`--seed` adds some sample data):

```bash
php artisan migrate --seed
php artisan serve
```

The app will be running at http://127.0.0.1:8000.

## Tests

```bash
php artisan test
```

## Deployment

1. Clone the repo on the server and point the web root to the `public` folder.
2. Run `composer install --no-dev --optimize-autoloader`.
3. Copy `.env.example` to `.env`, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` and the database details, then run `php artisan key:generate`.
4. Run `php artisan migrate --force` and `php artisan optimize`.
5. Make sure `storage` and `bootstrap/cache` are writable by the web server.
