# Parish Portal — Church Management System

A full church management system built for a Catholic parish in Ghana, with an **admin back office** and a **member self-service portal**.

Built with **Laravel 13, Filament 5, Livewire 4, Tailwind CSS** and **Spatie Laravel Permission**, and covered by **Pest feature tests**.

> Built as client work and now running in production for the parish. This repository contains the application code only — no production configuration, member data or backups.

## Features

**Admin back office (Filament)**
- Member records with education, family links and sacramental records (baptism, confirmation, marriage)
- Societies, ministries and committees with member assignments
- Donations and donation requests with approval workflow and reports
- Announcements and devotions, targeted at all members or specific groups
- Excel/CSV member import with automatic temporary passwords sent by SMS
- Six roles (Admin, Pastor, Finance, Society Secretary, Staff, Developer) enforced in policies, not just hidden menus — secretaries only see their own society's members

**Member portal (Livewire)**
- Self-registration and profile management
- Sign in with phone number or email; forced password change after import
- Password reset by SMS code (only a hash of the code is stored)
- Giving accounts, donation history, announcements and feedback

**Notifications**
- Custom Laravel notification channel for the Arkesel SMS gateway (queued)
- Automatic birthday wishes

## Tech stack

| Area | Tools |
|---|---|
| Backend | PHP 8.3, Laravel 13, Filament 5, Livewire 4 |
| Auth & roles | Laravel auth, Spatie Laravel Permission |
| Frontend | Blade, Tailwind CSS, Vite |
| Database | MySQL in production, SQLite for local and tests |
| Testing | Pest / PHPUnit |
| Deployment | Ubuntu server on AWS, Git-based deploy script |

## Getting started

```bash
git clone https://github.com/Asah-cloud/church-management-system.git
cd church-management-system
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Run the queue worker so SMS notifications are sent:

```bash
php artisan queue:work
```

## Tests

```bash
php artisan test
```

## Documentation

- [System explanation guide](docs/System_Explanation_Guide.md)
- [Member import and backups](docs/data-import-and-backups.md)
- [Deployment workflow](docs/git-deployment.md)

## Author

**Isaac Ayensu Asah** — [github.com/Asah-cloud](https://github.com/Asah-cloud)
