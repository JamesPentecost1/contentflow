# ContentFlow

A request tracker for web teams, built with Laravel 13 to learn the framework. Stakeholders log requests such as copy changes, broken links or new pages; the web team filters them by status and priority and sees a live summary.

![Request list](docs/screenshots/index.png)

## Features

- Create, view, edit and delete requests (Eloquent model, resource controller)
- Server-side validation with Form Requests, with errors shown next to each field
- Filter by status and priority; paginated results keep the active filters
- Summary metrics: open, in progress, urgent and overdue requests
- Feature tests for every CRUD action, the validation rules and the filters (Pest)

## Tech stack

Laravel 13 · PHP 8.4 · Blade · SQLite · Pest · Pico CSS

## Setup

Requires PHP 8.4 or newer and Composer.

```bash
git clone https://github.com/JamesPentecost1/contentflow.git
cd contentflow
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

When `php artisan migrate --seed` offers to create the SQLite database, answer yes. Then open http://127.0.0.1:8000; the seeder creates 30 sample requests.

Run the tests with:

```bash
php artisan test
```

## Screenshots

| Filtered list | Validation errors | Request detail |
| --- | --- | --- |
| ![Filtered list](docs/screenshots/index.png) | ![Validation errors](docs/screenshots/form-errors.png) | ![Request detail](docs/screenshots/detail.png) |

![Passing tests](docs/screenshots/tests.png)

## Database

SQLite, with one table for requests (`tickets`), created by `database/migrations/2026_12_05_183337_create_tickets_table.php`. The code calls a request a Ticket because Laravel already uses `Request` for incoming HTTP requests.

| Column | Type | Notes |
| --- | --- | --- |
| id | integer | Primary key |
| title | string | Required |
| description | text | Optional |
| requester | string | Required: who asked |
| page_url | string | Optional: the page affected |
| status | string | open, in_progress, in_review or done; default open; indexed |
| priority | string | low, medium, high or urgent; default medium; indexed |
| due_date | date | Optional |
| created_at, updated_at | timestamp | Set by Laravel |

Status and priority are indexed because the request list filters on them.

## Architecture

```mermaid
flowchart LR
    B[Browser] -->|HTTP request| R[routes/web.php]
    R --> C[TicketController]
    C -->|validates input| F[StoreTicketRequest / UpdateTicketRequest]
    C -->|Eloquent queries| M[Ticket model]
    M --> D[(SQLite)]
    C -->|data| V[Blade views]
    V -->|HTML| B
```

- `routes/web.php` maps the `/tickets` URLs to `TicketController` with one `Route::resource` line.
- `TicketController` builds the filtered, paginated query and the summary counts; views only display what they receive.
- `StoreTicketRequest` and `UpdateTicketRequest` hold the validation rules, so the controller only ever sees valid data.
- Views share one layout component (`resources/views/components/layout.blade.php`) and one form partial (`resources/views/tickets/_form.blade.php`).

The first version filtered and counted tickets inside the Blade view, with the same condition copied three times. Adding pagination broke it, because the view only received one page of rows. The fix moved filtering into the controller's database query; the `refactor/controller-filters` merge in the history shows the before and after, and a feature test guards against the bug.
