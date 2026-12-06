@props(['title'])

@php
    $user = auth()->user();
    $isAdmin = $user->role === \App\Enums\Role::Admin;
    $peopleRole = request()->route('user')?->role?->value ?? request('role', 'teacher');
@endphp

<x-layouts.base :title="$title">
    <div class="drawer lg:drawer-open">
        <input id="nav" type="checkbox" class="drawer-toggle">

        <div class="drawer-content">
            <header class="navbar gap-2 border-b border-base-300 bg-base-100">
                <label for="nav" class="btn btn-square btn-ghost lg:hidden" aria-label="Open menu">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </label>
                <h1 class="flex-1 px-2 text-lg font-semibold">{{ $title }}</h1>
                <x-theme-picker />
                <details class="dropdown dropdown-end">
                    <summary class="btn btn-ghost">{{ $user->name }}</summary>
                    <ul class="dropdown-content menu z-30 w-52 rounded-box bg-base-100 p-2 shadow-lg">
                        <li class="menu-title">{{ ucfirst($user->role->value) }}</li>
                        <li><button form="logout">Log out</button></li>
                    </ul>
                </details>
                <form id="logout" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
            </header>

            <main class="max-w-7xl space-y-6 p-4 lg:p-8">
                <x-flash />
                {{ $slot }}
            </main>
        </div>

        <div class="drawer-side z-40">
            <label for="nav" class="drawer-overlay" aria-label="Close menu"></label>
            <aside class="min-h-full w-64 border-r border-base-300 bg-base-100">
                <div class="px-6 py-5">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold">MyHadir</a>
                    <p class="text-sm text-base-content/70">{{ $school }}</p>
                </div>
                <ul class="menu w-full">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>

                    <li class="menu-title">Daily</li>
                    <x-nav-link :href="route('attendance.index')" :active="request()->routeIs('attendance.*')">Attendance</x-nav-link>
                    <x-nav-link :href="route('pbd.index')" :active="request()->routeIs('pbd.*')">PBD</x-nav-link>
                    <x-nav-link :href="route('activities.index')" :active="request()->routeIs('activities.*')">Activities</x-nav-link>
                    <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">Reports</x-nav-link>

                    @if ($isAdmin)
                        <li class="menu-title">School</li>
                        <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">Students</x-nav-link>
                        <x-nav-link :href="route('classrooms.index')" :active="request()->routeIs('classrooms.*')">Classes</x-nav-link>
                        <x-nav-link :href="route('users.index', ['role' => 'teacher'])" :active="request()->routeIs('users.*') && $peopleRole === 'teacher'">Teachers</x-nav-link>
                        <x-nav-link :href="route('users.index', ['role' => 'parent'])" :active="request()->routeIs('users.*') && $peopleRole === 'parent'">Parents</x-nav-link>
                        <x-nav-link :href="route('subjects.index')" :active="request()->routeIs('subjects.*')">Subjects</x-nav-link>
                        <x-nav-link :href="route('calendar.index')" :active="request()->routeIs('calendar.*')">Calendar</x-nav-link>

                        <li class="menu-title">System</li>
                        <x-nav-link :href="route('users.index', ['role' => 'admin'])" :active="request()->routeIs('users.*') && $peopleRole === 'admin'">Admins</x-nav-link>
                        <x-nav-link :href="route('audit-log.index')" :active="request()->routeIs('audit-log.*')">Audit log</x-nav-link>
                        <x-nav-link :href="route('settings.edit')" :active="request()->routeIs('settings.*')">Settings</x-nav-link>
                    @endif
                </ul>
            </aside>
        </div>
    </div>
</x-layouts.base>
