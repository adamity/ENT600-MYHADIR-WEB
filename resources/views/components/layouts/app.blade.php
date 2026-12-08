@props(['title', 'heading' => null, 'crumbs' => []])

@php
    $user = auth()->user();
    $isAdmin = $user->role === \App\Enums\Role::Admin;
    $peopleRole = request()->route('user')?->role?->value ?? request('role', 'teacher');
@endphp

<x-layouts.base :title="$title">
    <div class="drawer lg:drawer-open">
        <input id="nav" type="checkbox" class="drawer-toggle">

        <div class="drawer-content min-w-0">
            <header class="navbar sticky top-0 z-30 min-h-14 gap-1 border-b border-base-content/10 bg-base-100 px-2 lg:hidden">
                <label for="nav" class="btn btn-square btn-ghost" aria-label="Open menu">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </label>
                <a href="{{ route('dashboard') }}" class="text-base font-semibold tracking-tight">MyHadir</a>
            </header>

            <main class="max-w-7xl space-y-6 p-4 sm:p-6 lg:p-8">
                <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-4">
                    <div class="min-w-0">
                        @if ($crumbs)
                            <div class="breadcrumbs py-0 pb-1 text-sm text-base-content/60">
                                <ul>
                                    @foreach ($crumbs as $label => $url)
                                        <li><a href="{{ $url }}">{{ $label }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <h1 class="text-2xl font-semibold tracking-tight text-balance">{{ $heading ?? $title }}</h1>
                        @isset($description)
                            <p class="mt-1 max-w-prose text-sm text-base-content/60">{{ $description }}</p>
                        @endisset
                    </div>
                    @isset($actions)
                        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
                    @endisset
                </div>

                <x-flash />
                {{ $slot }}
            </main>
        </div>

        <div class="drawer-side z-40">
            <label for="nav" class="drawer-overlay" aria-label="Close menu"></label>
            <aside class="flex min-h-full w-64 flex-col border-r border-base-content/10 bg-base-100">
                <a href="{{ route('dashboard') }}" class="block px-6 pt-7 pb-5">
                    <span class="block text-lg leading-tight font-semibold tracking-tight">MyHadir</span>
                    <span class="block text-sm text-base-content/60">{{ $school }}</span>
                </a>

                <ul class="menu w-full flex-1 gap-0.5 px-3">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>

                    <li class="menu-title mt-3">Daily</li>
                    <x-nav-link :href="route('attendance.index')" :active="request()->routeIs('attendance.*')">Attendance</x-nav-link>
                    <x-nav-link :href="route('pbd.index')" :active="request()->routeIs('pbd.*')">PBD</x-nav-link>
                    <x-nav-link :href="route('activities.index')" :active="request()->routeIs('activities.*')">Activities</x-nav-link>
                    <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">Reports</x-nav-link>

                    @if ($isAdmin)
                        <li class="menu-title mt-3">School</li>
                        <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">Students</x-nav-link>
                        <x-nav-link :href="route('classrooms.index')" :active="request()->routeIs('classrooms.*')">Classes</x-nav-link>
                        <x-nav-link :href="route('users.index', ['role' => 'teacher'])" :active="request()->routeIs('users.*') && $peopleRole === 'teacher'">Teachers</x-nav-link>
                        <x-nav-link :href="route('users.index', ['role' => 'parent'])" :active="request()->routeIs('users.*') && $peopleRole === 'parent'">Parents</x-nav-link>
                        <x-nav-link :href="route('subjects.index')" :active="request()->routeIs('subjects.*')">Subjects</x-nav-link>
                        <x-nav-link :href="route('calendar.index')" :active="request()->routeIs('calendar.*')">Calendar</x-nav-link>

                        <li class="menu-title mt-3">System</li>
                        <x-nav-link :href="route('users.index', ['role' => 'admin'])" :active="request()->routeIs('users.*') && $peopleRole === 'admin'">Admins</x-nav-link>
                        <x-nav-link :href="route('audit-log.index')" :active="request()->routeIs('audit-log.*')">Audit log</x-nav-link>
                        <x-nav-link :href="route('settings.edit')" :active="request()->routeIs('settings.*')">Settings</x-nav-link>
                    @endif
                </ul>

                <div class="space-y-1 border-t border-base-content/10 px-3 py-3">
                    <x-theme-picker up />
                    <div class="flex items-center justify-between gap-2 ps-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium">{{ $user->name }}</p>
                            <p class="text-sm text-base-content/60">{{ ucfirst($user->role->value) }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-ghost btn-sm">Log out</button>
                        </form>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.base>
