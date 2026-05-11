# Pet Adoption & Care Platform - Added Work

This project was updated to include a PetFam-style landing screen and backend structure for the advanced project requirements.

## Screens added
- `/` PetFam-style homepage similar to the provided reference image.
- `/react` simple React frontend screen that fetches pets from `/api/v1/pets`.
- `/pets` updated Blade CRUD screen.

## Requirements coverage
- RESTful API Resources: `app/Http/Resources/*`
- Versioned API routes: `routes/api.php` under `/api/v1`
- Pet CRUD: Blade CRUD and API CRUD
- Soft deletes / archived pets: `SoftDeletes` added to `Pet`, archived routes added
- Adoption workflow: adoption request, approve, reject endpoints
- Medical records storage: model, migration, API endpoints
- Favorites: model, migration, API endpoints
- Admin dashboard statistics: `/api/v1/admin/dashboard`
- RBAC: `role` field on users + `PetPolicy` + gates
- React frontend: `/react` consumes the Laravel API

## Sanctum note
The protected API routes use `auth:sanctum` middleware. If your copy does not have Laravel Sanctum installed yet, run:

```bash
composer require laravel/sanctum
php artisan install:api
php artisan migrate
```

Then add Sanctum tokens to the `User` model if your Laravel version does not do it automatically.

## Run commands

```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```
