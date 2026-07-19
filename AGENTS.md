# Laravel Livewire Starter Kit

## Stack

- **Laravel 13**, PHP 8.4, Livewire 4, Flux UI 2 (free), Fortify 1, Tailwind CSS 4, Vite 8
- **Testing**: Pest 4 + PHPUnit 12, sqlite `:memory:` by default
- **Database**: SQLite default (dev uses `database/database.sqlite`)
- **MCP**: Laravel Boost via `php artisan boost:mcp`

## Repo identity

This is the **official Laravel Livewire starter kit** (`laravel/livewire-starter-kit`). Not a custom app — prefer upstream-recommended patterns.

## Key commands

| Command | What |
|---|---|
| `composer setup` | Full first-time setup (install + .env + key + migrate + npm + build) |
| `composer dev` | Dev servers: php serve + queue:listen + Vite (concurrently) |
| `composer test` | **lint:check -> types:check -> php artisan test** (order matters) |
| `composer lint` | `pint --parallel` (auto-fix) |
| `composer lint:check` | `pint --parallel --test` |
| `composer types:check` | `phpstan analyse` (level 7) |
| `composer ci:check` | Runs `composer test` (no build step) |
| `php artisan test --compact --filter=testName` | Single test |
| `vendor/bin/pint --format agent` | Format dirty PHP files (run before finishing) |

## Architecture

- **Views**: Namespace `pages::` and `layouts::` (e.g., `pages::auth.login`, `layouts::app.sidebar`). Check `resources/views/` for existing layouts/partials before creating new ones.
- **Auth**: Fortify handles all routes (login, register, 2FA, passkeys/WebAuthn, email verification, password reset). Views registered in `FortifyServiceProvider`. Actions in `app/Actions/Fortify/`.
- **Routes**: `routes/web.php` (main), `routes/settings.php` (settings group), `routes/console.php` (commands).
- **Livewire**: Components in `app/Livewire/Actions/Logout.php` pattern. Use `php artisan make:livewire` to create.
- **Skills**: Activate relevant skill from `.agents/skills/` when working in that domain (fluxui, fortify, livewire, pest, tailwind, laravel-best-practices).

## Testing conventions

- Pest with `RefreshDatabase` trait (auto-applied in `tests/Pest.php` for Feature tests)
- Factories: `User::factory()->create()`, custom states like `->withTwoFactor()`
- Assert route redirects with `route()` helper, not hardcoded paths
- Use `$this->get()`, `$this->post()`, `$this->actingAs()` in tests
- `Features::twoFactorAuthentication()` for feature-gated test skips
- Run `php artisan test --compact` for speed; filter with `--filter=testName`

## Gotchas

- Frontend changes need `npm run build` or `composer run dev` (Vite manifest)
- `boost.json` drives skill/guideline behavior — keep in sync with `.agents/skills/`
- Env defaults to SQLite (just `DB_CONNECTION=sqlite`, no host/user/pass)
- `php artisan config:show <key>` for reading config at runtime
- Passkeys config reads `PASSKEYS_USER_HANDLE_SECRET` from env (falls back to `APP_KEY`)
