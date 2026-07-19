<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('Azure Snapshot Management') }} - {{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-blue-950 text-blue-100 font-sans antialiased">

        {{-- Nav --}}
        <nav class="sticky top-0 z-50 border-b border-blue-800/50 bg-blue-950/80 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
                <div class="flex items-center gap-2">
                    <div class="flex size-8 items-center justify-center rounded-md bg-cyan-500 text-white text-sm font-bold">A</div>
                    <span class="text-sm font-semibold text-white">Azure Snapshot Management</span>
                </div>
                @if (Route::has('login'))
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-lg bg-cyan-500 px-4 py-2 text-sm font-medium text-white hover:bg-cyan-400 transition-colors">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm text-blue-300 hover:text-white transition-colors">
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-lg bg-cyan-500 px-4 py-2 text-sm font-medium text-white hover:bg-cyan-400 transition-colors">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </nav>

        {{-- Hero --}}
        <section class="relative overflow-hidden px-4 pb-24 pt-20 sm:px-6 lg:px-8">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_center,rgba(6,182,212,0.12),transparent_70%)]"></div>
            <div class="mx-auto max-w-4xl text-center">
                <span class="inline-block rounded-full bg-cyan-500/10 px-4 py-1.5 text-xs font-medium uppercase tracking-wider text-cyan-400 mb-6">
                    Snapshot Lifecycle Manager
                </span>
                <h1 class="text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Track, manage, and automate<br>
                    <span class="text-cyan-400">Azure snapshot cleanup</span>
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-blue-300 sm:text-lg">
                    Keep track of accumulated snapshots across subscriptions, automate deletion workflows for snapshots over 90 days, and manage approvals through ServiceNow — all from one dashboard.
                </p>
                <div class="mt-8 flex flex-col items-center gap-4 sm:flex-row sm:justify-center">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-cyan-500 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-400 transition-colors">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-lg bg-cyan-500 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-400 transition-colors">
                            Get Started
                        </a>
                        <a href="{{ route('login') }}" class="rounded-lg border border-blue-700 px-6 py-3 text-sm font-semibold text-blue-200 hover:bg-blue-900/50 transition-colors">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        {{-- Features --}}
        <section class="border-t border-blue-800/50 px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="mb-14 text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">What you can do</h2>
                    <p class="mt-3 text-blue-300">Manage the full lifecycle of Azure disk snapshots from a single interface.</p>
                </div>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-xl border border-blue-800 bg-blue-900/40 p-6">
                        <div class="mb-4 flex size-10 items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-400">
                            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Snapshot Discovery</h3>
                        <p class="mt-2 text-sm leading-relaxed text-blue-300">Import and track snapshots across subscriptions, resource groups, and regions. See age, size, and ownership at a glance.</p>
                    </div>
                    <div class="rounded-xl border border-blue-800 bg-blue-900/40 p-6">
                        <div class="mb-4 flex size-10 items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-400">
                            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white">Approval Workflow</h3>
                        <p class="mt-2 text-sm leading-relaxed text-blue-300">Flag snapshots over 90 days, notify owners via email, and collect approvals or rejections through a dedicated portal.</p>
                    </div>
                    <div class="rounded-xl border border-blue-800 bg-blue-900/40 p-6">
                        <div class="mb-4 flex size-10 items-center justify-center rounded-lg bg-cyan-500/10 text-cyan-400">
                            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white">ServiceNow Integration</h3>
                        <p class="mt-2 text-sm leading-relaxed text-blue-300">Automatically create tickets on approval. Track resolution and trigger automation to delete snapshots directly.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Stats --}}
        <section class="border-t border-blue-800/50 px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <div class="grid gap-6 text-center sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl bg-blue-900/30 p-6">
                        <div class="text-3xl font-bold text-cyan-400">50+</div>
                        <div class="mt-1 text-sm text-blue-400">Snapshots Tracked</div>
                    </div>
                    <div class="rounded-xl bg-blue-900/30 p-6">
                        <div class="text-3xl font-bold text-cyan-400">90</div>
                        <div class="mt-1 text-sm text-blue-400">Day Retention Policy</div>
                    </div>
                    <div class="rounded-xl bg-blue-900/30 p-6">
                        <div class="text-3xl font-bold text-cyan-400">Auto</div>
                        <div class="mt-1 text-sm text-blue-400">ServiceNow Ticketing</div>
                    </div>
                    <div class="rounded-xl bg-blue-900/30 p-6">
                        <div class="text-3xl font-bold text-cyan-400">1</div>
                        <div class="mt-1 text-sm text-blue-400">Unified Dashboard</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="border-t border-blue-800/50 px-4 py-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Ready to manage your snapshots?</h2>
                <p class="mt-3 text-blue-300">Start tracking, approving, and automating snapshot cleanup across your Azure subscriptions.</p>
                <div class="mt-8 flex flex-col items-center gap-4 sm:flex-row sm:justify-center">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-cyan-500 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-400 transition-colors">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-lg bg-cyan-500 px-6 py-3 text-sm font-semibold text-white hover:bg-cyan-400 transition-colors">
                            Get Started
                        </a>
                        <a href="{{ route('login') }}" class="rounded-lg border border-blue-700 px-6 py-3 text-sm font-semibold text-blue-200 hover:bg-blue-900/50 transition-colors">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="border-t border-blue-800/50 px-4 py-8 sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 text-sm text-blue-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} Azure Snapshot Management. Built with Laravel.</p>
                <div class="flex items-center gap-4">
                    <a href="https://laravel.com/docs" target="_blank" class="hover:text-blue-300 transition-colors">Docs</a>
                    <a href="https://github.com/laravel/livewire-starter-kit" target="_blank" class="hover:text-blue-300 transition-colors">GitHub</a>
                </div>
            </div>
        </footer>

    </body>
</html>
