# MohsinTestGorilla — Translation Service API

Backend test assignment implemented in Laravel 12, providing a performant translation management API with:

- Versioned REST API (`/api/v1/...`)
- Token-based auth using Laravel Sanctum
- Translation keys with values per locale
- Tagging and filtered export of translations
- Large dataset seeding for performance testing
- Feature and unit tests
- OpenAPI/Swagger documentation

---

## Stack

- PHP 8.x
- Laravel 12
- MySQL
- Laravel Sanctum (API tokens)
- L5-Swagger (OpenAPI docs)

---

## 1. Project Setup

```bash
git clone https://github.com/Esames786/MohsinTestGorilla.git
cd MohsinTestGorilla

composer install
cp .env.example .env
php artisan key:generate

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=translation_service
DB_USERNAME=root
DB_PASSWORD=

php artisan migrate
php artisan db:seed #option 1 (basic)
php artisan translations:seed-large --fresh ## option 2 (full data)
php artisan test ##for testing
http://localhost/docs ##api documentation swagger

