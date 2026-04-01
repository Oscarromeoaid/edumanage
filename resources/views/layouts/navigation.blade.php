<nav x-data="{ open: false }" class="border-b border-white/10 bg-stone-950/80 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-20 items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <x-application-logo class="h-11 w-11" />
                    <div>
                        <div class="text-sm font-medium uppercase tracking-[0.3em] text-amber-300">EduManage</div>
                        <div class="text-xs text-stone-400">Pilotage scolaire</div>
                    </div>
                </a>

                <div class="hidden flex-wrap items-center gap-2 lg:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>
                    <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">Eleves</x-nav-link>
                    <x-nav-link :href="route('teachers.index')" :active="request()->routeIs('teachers.*')">Enseignants</x-nav-link>
                    <x-nav-link :href="route('classes.index')" :active="request()->routeIs('classes.*')">Classes</x-nav-link>
                    <x-nav-link :href="route('enrollments.index')" :active="request()->routeIs('enrollments.*')">Inscriptions</x-nav-link>
                    <x-nav-link :href="route('subjects.index')" :active="request()->routeIs('subjects.*')">Matieres</x-nav-link>
                    <x-nav-link :href="route('tuition-payments.index')" :active="request()->routeIs('tuition-payments.*')">Paiements</x-nav-link>
                    <x-nav-link :href="route('school-years.index')" :active="request()->routeIs('school-years.*')">Annees</x-nav-link>
                </div>
            </div>

            <div class="hidden items-center gap-4 lg:flex">
                <div class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-right">
                    <div class="text-sm font-semibold text-stone-100">{{ Auth::user()->name }}</div>
                    <div class="text-xs uppercase tracking-[0.2em] text-stone-400">{{ Auth::user()->role }}</div>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="btn-secondary px-4 py-2.5">
                            Compte
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Deconnexion
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <button @click="open = ! open" class="btn-secondary px-4 py-2 lg:hidden">
                Menu
            </button>
        </div>
    </div>

    <div x-cloak x-show="open" class="border-t border-white/10 lg:hidden">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-4 sm:px-6 lg:px-8">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">Eleves</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('teachers.index')" :active="request()->routeIs('teachers.*')">Enseignants</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('classes.index')" :active="request()->routeIs('classes.*')">Classes</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('enrollments.index')" :active="request()->routeIs('enrollments.*')">Inscriptions</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('subjects.index')" :active="request()->routeIs('subjects.*')">Matieres</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('tuition-payments.index')" :active="request()->routeIs('tuition-payments.*')">Paiements</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('school-years.index')" :active="request()->routeIs('school-years.*')">Annees scolaires</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('profile.edit')">Profil</x-responsive-nav-link>
        </div>
    </div>
</nav>
