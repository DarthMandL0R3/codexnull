# Azure Snapshot Resource Management — Build Plan

## Stack
- **Laravel 13**, PHP 8.4, Livewire 4, Flux UI 2 (free), Tailwind CSS 4, SQLite
- Accent colour: cyan; body: dark blue (`blue-950`); sidebar: cyan

---

## Data Model

### `snapshots`
| Column | Type | Notes |
|---|---|---|
| id | ID | |
| name | string | e.g. `snap-az12` |
| resource_group | string | |
| subscription_id | string, nullable | |
| region | string, nullable | Azure region |
| azure_resource_id | string, nullable, unique | |
| disk_name | string, nullable | |
| disk_size_gb | integer, nullable | |
| owner_email | string | |
| owner_name | string, nullable | |
| status | string | `active` / `pending_deletion` |
| notes | text, nullable | |
| azure_created_at | timestamp, nullable | cast to `datetime` |
| deleted_at | soft-deletes | |
| timestamps | | |

### `deletion_requests`
| Column | Type | Notes |
|---|---|---|
| id | ID | |
| snapshot_id | FK → snapshots | |
| owner_email | string | |
| token | string, unique | email link token |
| status | string | `pending` / `approved` / `rejected` |
| approved_at | timestamp, nullable | |
| rejected_at | timestamp, nullable | |
| notes | text, nullable | |
| timestamps | | |

### `service_now_tickets`
| Column | Type | Notes |
|---|---|---|
| id | ID | |
| deletion_request_id | FK → deletion_requests | |
| ticket_number | string, unique | e.g. `SNC1234567` |
| status | string | `open` / `in_progress` / `resolved` / `closed` |
| priority | string | `low` / `medium` / `high` / `critical` |
| payload | json, nullable | request to ServiceNow |
| response | json, nullable | response from ServiceNow |
| triggered_at | timestamp, nullable | |
| resolved_at | timestamp, nullable | |
| timestamps | | |

### `settings`
| Column | Type | Notes |
|---|---|---|
| id | ID | |
| key | string, unique | |
| value | text, nullable | |
| description | string, nullable | |
| timestamps | | |

### `users` (added)
| Column | Type | Notes |
|---|---|---|
| is_admin | boolean, default false | |
| (rest from starter kit) | | |

---

## Users & Roles

| User | Email | Role |
|---|---|---|
| Super Admin | sadmin@codexnull.test | `is_admin = true` |
| Test User | test@example.com | `is_admin = false` |

Created via `firstOrCreate` — re-running seed never overrides.

---

## Build Phases

### Phase 1 — Foundation ✅ (done)
- [x] Migrations (snapshots, deletion_requests, service_now_tickets, settings)
- [x] Models with relationships + scopes
- [x] Factories + seeder (50 snapshots, linked requests/tickets)
- [x] Livewire components + views (all 9 pages)
- [x] Infographic dashboard (stat cards, progress bars, metrics)
- [x] Routes + sidebar/header navigation
- [x] Dark blue + cyan theme, responsive layouts
- [x] Super admin user (idempotent seed)
- [x] Public approval route placeholder `/approve/{token}`

### Phase 1b — Polish & Fixes ✅ (done)
- [x] Custom landing page (hero, features, stats, CTA, footer) replacing stock Laravel welcome
- [x] Snapshot detail title enlarged (`size="3xl"`, `font-extrabold`, cyan accent)
- [x] Settings page: editable inline (save/delete per row), add via modal
- [x] Settings: human-friendly card layout with contextual inputs (toggle for booleans, number with "days" for numerics)
- [x] Navigation label changed to "Systems Settings"
- [x] Repository link removed from both sidebars and top header navbar
- [x] Sidebar autohide mode: desktop collapsible (`collapsible` instead of `collapsible="mobile"`), toggle button visible on all sizes
- [x] Sidebar full viewport height (`min-h-dvh`)
- [x] Fixed `ageInDays()` crash: added `$casts = ['azure_created_at' => 'datetime']` on Snapshot model
- [x] Fixed Flux table component names (`flux:table.columns` instead of `flux:columns`)
- [x] Fixed nested `<flux:main>` in `app.blade.php` causing double padding
- [x] Layout uses `flux:main container` prop for proper centering (`max-w-7xl mx-auto`)
- [x] Responsive fixes across all views (mobile heading sizes, wrapping headers, scrollable tables, shrinkable progress bars, full-width inputs)

### Phase 2 — Snapshot CRUD
- [ ] Add / Edit / Delete snapshots (modal or dedicated form)
- [ ] CSV & JSON import (drag-and-drop, column mapping)
- [ ] Bulk status updates (flag for deletion)

### Phase 3 — Deletion Workflow
- [ ] Auto-flag snapshots >90 days old
- [ ] Send approval email to owner (mocked)
- [ ] Approval / rejection page at `/approve/{token}`
- [ ] Escalation / reminder logic

### Phase 4 — ServiceNow Mock
- [ ] Create ticket on approval
- [ ] Simulate status progression
- [ ] View payload/response data

### Phase 5 — Azure API Sync (future)
- [ ] Connect to Azure REST API
- [ ] Pull live snapshot inventory
- [ ] Sync status changes

---

## Navigation

```
Dashboard   →  /dashboard
Snapshots   →  /snapshots
  Import    →  /snapshots/import
  Detail    →  /snapshots/{id}
Deletions   →  /deletions
  Detail    →  /deletions/{id}
Tickets     →  /tickets
  Detail    →  /tickets/{id}
Systems Settings →  /settings/management
```

All routes under `auth` + `verified` middleware except `/approve/{token}` (public).

---

## Key Conventions
- Livewire class-based components (`config/livewire.php: type = 'class'`)
- Flux UI free components for all UI (table components use `flux:table.*` prefix)
- `firstOrCreate` for seed idempotency
- Soft deletes on snapshots
- `strftime('%Y-%m', azure_created_at)` for monthly aggregation (SQLite)
- Dark mode default (`class="dark"` on `<html>`)
- Welcome page: custom landing page (not stock Laravel)
- Sidebar: desktop collapsible, full viewport height, cyan theme
- Main layout: `<flux:main container>` for centered max-width content
