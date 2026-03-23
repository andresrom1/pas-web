# Project GEMINI: PAS Web

## Project Overview
PAS Web is a Laravel-based web application designed for insurance producer administration. It manages "Opportunities" (leads), "Quotations" (insurance quotes), and "PAS" (Producers/Agents). The application utilizes a modern, hybrid stack combining Inertia.js (Vue 3) for the SPA experience and Livewire (Volt) for reactive components.

### Core Technologies
- **Backend:** PHP 8.2+, [Laravel 12](https://laravel.com/docs/12.x)
- **Frontend SPA:** [Inertia.js v2](https://inertiajs.com/) with [Vue 3](https://vuejs.org/)
- **Reactive Components:** [Livewire v4](https://livewire.laravel.com/) with [Volt v1](https://livewire.laravel.com/docs/volt)
- **Styling:** [Tailwind CSS v4](https://tailwindcss.com/)
- **Real-time:** [Laravel Reverb](https://reverb.laravel.com/)
- **Database:** SQLite (default for local development)
- **Languages:** PHP, TypeScript

### Architecture
- **Models:** Follows Laravel 12 streamlined structure. Core models include `Opportunity`, `Pas`, `Quotation`, `RiskSnapshot`, and `CoveragePreference`.
- **Services/Repositories:** Business logic is encapsulated in `app/Services` and `app/Repositories` to keep controllers thin.
- **Middleware/Routing:** Configured declaratively in `bootstrap/app.php`.

---

## Building and Running

### Prerequisites
- PHP 8.2+
- Node.js & NPM
- Composer

### Initial Setup
```bash
composer run setup
```
This command installs PHP/JS dependencies, copies `.env`, generates the app key, and runs migrations.

### Development Environment
```bash
composer run dev
```
Starts the local development server (Artisan serve), Vite, queue listener, and Pail (log viewer) concurrently.

### Build for Production
```bash
npm run build
```

---

## Development Conventions

### PHP & Laravel
- **Type Safety:** Always use explicit return type declarations and parameter type hints.
- **Formatting:** Use [Laravel Pint](https://laravel.com/docs/12.x/pint). Run `vendor/bin/pint --dirty --format agent` before committing.
- **Models:** Use `casts()` method instead of `$casts` property. Always create factories and seeders for new models.
- **Validation:** Use Form Request classes for validation; avoid inline validation in controllers.
- **Business Logic:** Prefer Services/Repositories over putting logic in Models or Controllers.
- **Migrations:** When modifying columns, include all previous attributes to prevent data loss.

### Frontend
- **Vue:** Components should have a single root element. Use TypeScript.
- **Inertia:** Components reside in `resources/js/Pages`.
- **Livewire Volt:** Check existing components for functional vs. class-based style (usually functional in this project).
- **Tailwind:** Follow existing utility patterns. Use Tailwind v4 features.

### Testing
- **PHPUnit:** Primary testing framework. All tests must be PHPUnit classes.
- **Enforcement:** Every change must be programmatically tested.
- **Commands:**
    - Run all tests: `php artisan test --compact`
    - Run specific test: `php artisan test --compact --filter=test_method_name`
    - Run test file: `php artisan test --compact tests/Feature/ExampleTest.php`

---

## Key Files & Directories
- `app/Models/`: Core domain models.
- `app/Services/`: Business logic layer.
- `resources/js/Pages/`: Inertia/Vue components.
- `resources/views/`: Blade templates (used primarily for Livewire/Volt and base layout).
- `routes/`: API and Web route definitions.
- `docs/adr/`: Architecture Decision Records.
- `CLAUDE.md`: Detailed Laravel Boost and maintainer-specific guidelines.
