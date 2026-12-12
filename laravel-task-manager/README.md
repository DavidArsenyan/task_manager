# Laravel Task Manager

Simple CRUD task manager built with Laravel and Bootstrap 4.

## Approach
- `Task` model + migration (title, description, status, timestamps).
- `TaskController` (resource controller plus a `toggle` action); validation is in a dedicated `TaskRequest` form request, shared by create and update.
- Blade layout with a reusable form partial; Bootstrap 4 (CDN) for the table, badges, alerts, pagination and the delete confirmation modal.
- Completed tasks are shown with a green row, a green badge and a struck-through title. Pending tasks get a yellow badge.

## Assumptions
- No authentication was requested, so tasks are global.
- Status is stored as a string: `pending` or `completed`.
- Bootstrap and jQuery are loaded from a CDN, so no npm build is needed.

## Bonus features
- Search by title and filter by status (query string is kept across pagination).
- Pagination (10 per page).
- Drag-and-drop reordering: not implemented.

## Setup
Requires PHP 8.2+ and Composer.

```bash
composer create-project laravel/laravel task-manager
cd task-manager
# copy the files from this repo over the fresh project (app/, database/, resources/, routes/)
php artisan migrate        # uses SQLite by default in Laravel 11+
php artisan serve
```
Open http://127.0.0.1:8000

If your Laravel version defaults to MySQL, create a database and set `DB_*` in `.env` first.
