# Tailhaven: Laravel 13 Roles and Permissions in a Real App (Livewire 4 + Rampart)

Code for the video course **Laravel Roles and Permissions Tutorial: Build a Real Animal Shelter App with Livewire 4
(Rampart)** on the Code with SJM YouTube channel. Tailhaven is an animal shelter app built step by step over 9 episodes:
animals, medical notes, a care log, adoption applications and donations (with CSV export), then roles and permissions
with [Rampart](https://packagist.org/packages/shadrackjm/rampart) (built on spatie/laravel-permission): permissions
declared in code, roles built in a panel, routes, Livewire actions and Blade protected, a policy, an audit log and
Pest tests.

## What you need
- PHP 8.3 or newer (Laravel Herd works), Composer, Node.js 22+ and npm
- Windows, macOS or Linux

## Setup
```bash
git clone https://github.com/shadrackjm/tailhaven-laravel-roles-permissions.git
cd tailhaven-laravel-roles-permissions
composer install
npm install
npm run build
copy .env.example .env        # macOS/Linux: cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan db:seed --class=RoleSeeder
php artisan serve
```
The app uses SQLite (`database/database.sqlite`, created by `migrate`). Open http://127.0.0.1:8000 and log in.

`RoleSeeder` creates the roles we build in the panel in episode 6 and gives each person their role. Skip it if you
want to build the roles yourself, the way the course does.

## Demo staff (every password is `password`)
| Person | Email | Role |
|---|---|---|
| Dana Brooks | dana@example.com | super admin (shelter director) |
| Marcus Reid | marcus@example.com | shelter-manager |
| Priya Shah | priya@example.com | adoption-counselor |
| Leo Martinez | leo@example.com | vet-tech |
| Emma Clarke | emma@example.com | volunteer |
| Sam Okafor | sam@example.com | volunteer |
| Nora Patel | nora@example.com | none yet (new starter) |

The Rampart panel is at `/rampart` (Roles, Matrix, Permissions, Users, Why can they?, Audit log).

## Follow the course episode by episode
Every episode has a git tag, so you can see the code exactly as it is at the end of that episode:
```bash
git checkout ep05        # the code at the end of episode 5
git checkout main        # back to the finished app
```

| Tag | Episode |
|---|---|
| ep01 | What we build and setting up the project (Laravel 13 Livewire starter kit) |
| ep02 | Migrations, models and seeders: the shelter's data |
| ep03 | Livewire 4 pages: the animals screens |
| ep04 | Applications, care log, donations and a dashboard |
| ep05 | Install Rampart: `composer require shadrackjm/rampart` + `php artisan rampart:install` |
| ep06 | Permissions in code (`config/rampart.php`) and roles in the panel |
| ep07 | Protect the app: route `can()`, `#[Authorize]` on Livewire actions, `@can` in Blade |
| ep08 | Real-life rules: a direct permission, "Why can they?", a care-log policy, the audit log |
| ep09 | Safety rules, `RoleSeeder`, Pest access tests and `rampart:sync` in a deploy script |

After checking out an older tag run `composer install` and `php artisan migrate:fresh --seed` (the database changes
between episodes).

## Tests
```bash
php artisan test
```

## Deploying
`deploy.sh` shows what a server runs after each deploy, including `php artisan rampart:sync`. The course shows it but
does not deploy anywhere.

## Versions used in the course (November 2026)
Laravel 13.43, Livewire 4.4 (starter kit with Flux 2.22), Rampart 0.1.0, spatie/laravel-permission 8.5, Pest 5.3,
PHP 8.4.

## Links
- Rampart on Packagist: https://packagist.org/packages/shadrackjm/rampart
- spatie/laravel-permission: https://spatie.be/docs/laravel-permission
- Laravel authorization: https://laravel.com/docs/13.x/authorization

The people and animals in this app are demo data made for the course.
