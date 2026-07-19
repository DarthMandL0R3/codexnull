<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-blue-50 dark:bg-blue-950">
        <flux:header container class="border-b border-blue-200 bg-white dark:border-blue-900 dark:bg-blue-950">
            <flux:sidebar.toggle class="lg:hidden mr-2" icon="bars-2" inset="left" />

            <x-app-logo href="{{ route('dashboard') }}" wire:navigate />

            <flux:navbar class="-mb-px max-lg:hidden">
                <flux:navbar.item icon="chart-bar-square" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Dashboard') }}
                </flux:navbar.item>
                <flux:navbar.item icon="server-stack" :href="route('snapshots.index')" :current="request()->routeIs('snapshots.*')" wire:navigate>
                    {{ __('Snapshots') }}
                </flux:navbar.item>
                <flux:navbar.item icon="trash" :href="route('deletions.index')" :current="request()->routeIs('deletions.*')" wire:navigate>
                    {{ __('Deletions') }}
                </flux:navbar.item>
                <flux:navbar.item icon="ticket" :href="route('tickets.index')" :current="request()->routeIs('tickets.*')" wire:navigate>
                    {{ __('Tickets') }}
                </flux:navbar.item>
            </flux:navbar>

            <flux:spacer />

            <x-desktop-user-menu />
        </flux:header>

        <!-- Mobile Sidebar -->
        <flux:sidebar collapsible="mobile" sticky class="lg:hidden bg-cyan-50 dark:bg-cyan-950 border-r border-cyan-200 dark:border-cyan-900 min-h-dvh">
            <flux:sidebar.header class="border-b border-cyan-200 dark:border-cyan-900">
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
            </flux:sidebar.header>

            <flux:sidebar.nav class="px-3 py-2">
                <flux:sidebar.group :heading="__('Management')" class="text-xs font-semibold uppercase tracking-wider text-cyan-600 dark:text-cyan-500">
                    <flux:sidebar.item icon="chart-bar-square" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate class="rounded-lg text-cyan-800 dark:text-cyan-200 hover:bg-cyan-100 dark:hover:bg-cyan-900 transition-colors">
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="server-stack" :href="route('snapshots.index')" :current="request()->routeIs('snapshots.*')" wire:navigate class="rounded-lg text-cyan-800 dark:text-cyan-200 hover:bg-cyan-100 dark:hover:bg-cyan-900 transition-colors">
                        {{ __('Snapshots') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="trash" :href="route('deletions.index')" :current="request()->routeIs('deletions.*')" wire:navigate class="rounded-lg text-cyan-800 dark:text-cyan-200 hover:bg-cyan-100 dark:hover:bg-cyan-900 transition-colors">
                        {{ __('Deletions') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="ticket" :href="route('tickets.index')" :current="request()->routeIs('tickets.*')" wire:navigate class="rounded-lg text-cyan-800 dark:text-cyan-200 hover:bg-cyan-100 dark:hover:bg-cyan-900 transition-colors">
                        {{ __('Tickets') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav class="px-3 py-2 border-t border-cyan-200 dark:border-cyan-900">
                <flux:sidebar.item icon="wrench" :href="route('settings.index')" :current="request()->routeIs('settings.index')" wire:navigate class="rounded-lg text-cyan-800 dark:text-cyan-200 hover:bg-cyan-100 dark:hover:bg-cyan-900 transition-colors">
                    {{ __('Systems Settings') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>
        </flux:sidebar>

        <flux:main container class="px-4 md:px-6 lg:px-8">
            {{ $slot }}
        </flux:main>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
