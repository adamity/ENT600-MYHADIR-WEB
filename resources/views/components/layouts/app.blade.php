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
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-base font-semibold tracking-tight">
                    @if ($logo)
                        <img src="{{ $logo }}" alt="" class="size-7 object-contain rounded-lg">
                    @endif
                    MyHadir
                </a>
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
            <aside class="flex h-full w-64 flex-col border-r border-base-content/10 bg-base-100">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 pt-6 pb-4">
                    @if ($logo)
                        <img src="{{ $logo }}" alt="" class="size-10 shrink-0 object-contain rounded-lg">
                    @endif
                    <span class="min-w-0">
                        <span class="block text-lg leading-tight font-semibold tracking-tight">MyHadir</span>
                        <span class="block text-sm text-base-content/60">{{ $school }}</span>
                    </span>
                </a>

                {{-- Each section nests its pages, so daisyUI indents them under the heading with a guide line.
                     Only this list scrolls on a short screen, so the account footer stays in view. --}}
                <ul class="menu min-h-0 w-full flex-1 flex-nowrap gap-1 overflow-y-auto px-3">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>

                    <li class="mt-2">
                        <h2 class="menu-title">Daily</h2>
                        <ul>
                            <x-nav-link :href="route('attendance.index')" :active="request()->routeIs('attendance.*')">Attendance</x-nav-link>
                            <x-nav-link :href="route('pbd.index')" :active="request()->routeIs('pbd.*')">PBD</x-nav-link>
                            <x-nav-link :href="route('activities.index')" :active="request()->routeIs('activities.*')">Activities</x-nav-link>
                            <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">Reports</x-nav-link>
                        </ul>
                    </li>

                    @if ($isAdmin)
                        <li class="mt-2">
                            <h2 class="menu-title">School</h2>
                            <ul>
                                <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">Students</x-nav-link>
                                <x-nav-link :href="route('classrooms.index')" :active="request()->routeIs('classrooms.*')">Classes</x-nav-link>
                                <x-nav-link :href="route('users.index', ['role' => 'teacher'])" :active="request()->routeIs('users.*') && $peopleRole === 'teacher'">Teachers</x-nav-link>
                                <x-nav-link :href="route('users.index', ['role' => 'parent'])" :active="request()->routeIs('users.*') && $peopleRole === 'parent'">Parents</x-nav-link>
                                <x-nav-link :href="route('subjects.index')" :active="request()->routeIs('subjects.*')">Subjects</x-nav-link>
                                <x-nav-link :href="route('calendar.index')" :active="request()->routeIs('calendar.*')">Calendar</x-nav-link>
                            </ul>
                        </li>

                        <li class="mt-2">
                            <h2 class="menu-title">System</h2>
                            <ul>
                                <x-nav-link :href="route('users.index', ['role' => 'admin'])" :active="request()->routeIs('users.*') && $peopleRole === 'admin'">Admins</x-nav-link>
                                <x-nav-link :href="route('audit-log.index')" :active="request()->routeIs('audit-log.*')">Audit log</x-nav-link>
                                <x-nav-link :href="route('settings.edit')" :active="request()->routeIs('settings.*')">Settings</x-nav-link>
                            </ul>
                        </li>
                    @endif
                </ul>

                <div class="border-t border-base-content/10 p-3">
                    <div class="flex items-center gap-3 px-2 py-1">
                        <x-avatar :name="$user->name" class="size-9" />
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium" title="{{ $user->name }}">{{ $user->name }}</p>
                            <p class="text-sm text-base-content/60">{{ ucfirst($user->role->value) }}</p>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <x-theme-picker up />
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-ghost btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.base>
