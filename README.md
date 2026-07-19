# Azure Snapshot Resource Management

A web application for tracking, managing, and automating cleanup of Azure disk snapshots across subscriptions. Built with Laravel 13, Livewire 4, Flux UI, and Tailwind CSS 4.

---

## Overview

Accumulated Azure snapshots are a common source of cloud cost overrun. This system provides a single dashboard to track snapshot age, automatically flag those exceeding a configurable retention policy (default 90 days), route deletion requests through an approval workflow, and track ServiceNow automation tickets — all from a unified interface.

---

## Features

### Dashboard
- Stat cards showing total snapshots, pending deletion (>90 days), pending approvals, and open ServiceNow tickets
- Snapshot status breakdown with progress bars (active, pending deletion, deleted)
- Approval flow metrics (approved, rejected, pending) with deletion rate and approval response rate

### Snapshot Inventory
- Full list of snapshots with search and status filtering
- Shows name, resource group, region, owner, age, and status
- Detail view with general info (disk name, disk size, subscription) and ownership data
- Linked deletion requests for each snapshot

### Deletion Request Management
- Track deletion requests with status (pending, approved, rejected)
- Detail view showing request info, linked snapshot data, and associated ServiceNow ticket
- Public approval page at `/approve/{token}` for owner email-link approval

### ServiceNow Ticket Tracking
- Auto-created tickets on deletion approval
- Track status progression (open → in progress → resolved → closed)
- View request payload and response data
- Priority levels (low, medium, high, critical)

### Systems Settings
- Editable configuration in a human-friendly card layout
- Boolean settings shown as toggle switches
- Numeric settings shown with number inputs and "days" suffix
- Add and delete settings via modal forms

### Authentication & Users
- Built on Laravel Fortify (login, register, 2FA, password reset, email verification)
- Role-based access with `is_admin` flag on users
- Sidebar navigation collapses to icon strip on desktop (autohide mode)
- Responsive mobile layout with slide-out sidebar

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.4 |
| Frontend | Livewire 4 (class-based), Flux UI 2 (free), Tailwind CSS 4 |
| Build | Vite 8 |
| Database | SQLite (dev) |
| Testing | Pest 4 + PHPUnit 12 |
| Auth | Laravel Fortify 1 (WebAuthn/passkeys ready) |

---

## Data Model

```
snapshots ──< deletion_requests ──< service_now_tickets
      │
      └── age, status, owner, disk info, Azure timestamps

settings ─── key-value pairs (retention_days, auto_create, reminder_days)
users ────── is_admin flag for super admin access
```

- **Snapshots** are the core entity — each represents an Azure disk snapshot with metadata, age, and ownership
- **Deletion Requests** are generated when a snapshot exceeds the retention period — routed to owners via email link
- **ServiceNow Tickets** are created on approval to trigger actual deletion via ServiceNow automation
- **Settings** control retention policy (days), auto-ticket creation toggle, and reminder interval

---

## Getting Started

### Prerequisites
- PHP 8.4+
- Node.js 18+ (for Vite)
- Composer

### Setup

```bash
# Clone the repository
git clone <repo-url>
cd codexnull

# Full setup (install + .env + key + migrate + npm + build)
composer setup

# Or step-by-step:
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install && npm run build
```

### Running

```bash
# Run all services (php serve + queue:listen + Vite) concurrently
composer dev

# Or individually:
php artisan serve
php artisan queue:listen
npm run dev
```

### Default Users

| Email | Password | Role |
|---|---|---|
| sadmin@codexnull.test | peRA@212) | Super Admin |
| test@example.com | password | Test User |

---

## Key Commands

| Command | Description |
|---|---|
| `composer test` | Run lint, type check, and tests |
| `composer dev` | Start dev servers concurrently |
| `composer setup` | Full first-time setup |
| `php artisan migrate:fresh --seed` | Reset database with seed data |
| `php artisan test --compact` | Run tests (compact output) |
| `vendor/bin/pint` | Auto-fix code formatting |

---

## Configuration

Key settings stored in the `settings` table (editable via the Systems Settings page):

| Key | Default | Description |
|---|---|---|
| `snapshot_retention_days` | 90 | Days before a snapshot is flagged for deletion |
| `service_now_auto_create` | true | Auto-create ServiceNow tickets on approval |
| `approval_reminder_days` | 7 | Days after which to send approval reminders |

---

## Project Structure

```
├── app/
│   ├── Livewire/          # Livewire components (Dashboard, Snapshots, Deletions, Tickets, Settings)
│   ├── Models/            # Eloquent models (Snapshot, DeletionRequest, ServiceNowTicket, Setting)
│   ├── Factories/         # Model factories for testing
│   └── Actions/Fortify/   # Fortify auth actions
├── database/
│   ├── migrations/        # SQLite migrations
│   └── seeders/           # Database seeder (50 snapshots + related data)
├── resources/
│   └── views/
│       ├── livewire/      # Livewire component views (9 pages)
│       ├── layouts/       # Sidebar and header layouts (collapsible sidebar)
│       └── welcome.blade.php  # Custom landing page
├── routes/
│   ├── web.php            # All Livewire routes
│   └── settings.php       # Settings group (currently unused, routes in web.php)
├── docs/
│   └── PLAN.md            # Build plan and architecture
└── config/
    └── livewire.php       # Livewire class-based components config
```

---

## License

Built on top of the [Laravel Livewire Starter Kit](https://github.com/laravel/livewire-starter-kit).
