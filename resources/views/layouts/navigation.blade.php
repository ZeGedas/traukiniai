<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex">
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <!-- Tvarkaraštis -->
                    <x-nav-link :href="url('/')" :active="request()->is('/')">
                        {{ __('Tvarkaraštis') }}
                    </x-nav-link>

                    <!-- USER -->
                    @auth
                        @if(auth()->user()->role === 'user')
                            <x-nav-link :href="route('tickets')" :active="request()->routeIs('tickets')">
                                {{ __('Mano bilietai') }}
                            </x-nav-link>
                        @endif
                    @endauth

                    <!-- ADMIN -->
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <x-nav-link :href="route('admin.routes.index')" :active="request()->routeIs('admin.routes.*')">
                                {{ __('Reisų redagavimas') }}
                            </x-nav-link>

                            <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                                {{ __('Vartotojai') }}
                            </x-nav-link>
                        @endif
                    @endauth

                    <!-- WORKER -->
                    @auth
                        @if(auth()->user()->role === 'worker')
                            <x-nav-link :href="route('worker.routes.index', ['season' => 'winter'])"
                                :active="request()->is('worker/routes/*')">
                                {{ __('Tvarkaraščių redagavimas') }}
                            </x-nav-link>
                        @endif
                    @endauth
                    <!-- Guests -->
                    @guest
                        <x-nav-link :href="route('login')">
                            {{ __('Prisijungti') }}
                        </x-nav-link>

                        <x-nav-link :href="route('register')">
                            {{ __('Registruotis') }}
                        </x-nav-link>
                    @endguest
                </div>
            </div>

            <!-- User dropdown -->
            @auth
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 text-sm rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="h-4 w-4" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Atsijungti') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @endauth

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="p-2 rounded-md text-gray-400 hover:text-gray-500 dark:text-gray-500 dark:hover:text-gray-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="url('/')">
                {{ __('Tvarkaraštis') }}
            </x-responsive-nav-link>

            @auth
                @if(auth()->user()->role === 'user')
                    <x-responsive-nav-link :href="route('tickets')">
                        {{ __('Mano bilietai') }}
                    </x-responsive-nav-link>
                @endif

                @if(auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.routes.index')">
                        {{ __('Reisų redagavimas') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('admin.users')">
                        {{ __('Vartotojai') }}
                    </x-responsive-nav-link>
                @endif

                @if(auth()->user()->role === 'worker')

                    <x-responsive-nav-link :href="route('worker.routes.index', ['season' => 'winter'])"
                        :active="request()->is('worker/routes/winter')">
                        {{ __('Tvarkaraščių redagavimas') }}
                    </x-responsive-nav-link>

                @endif
            @endauth

        </div>

        @auth
            <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">

                <div class="px-4">
                    <div class="text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                    <div class="text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Atsijungti') }}
                        </x-responsive-nav-link>
                    </form>
                </div>

            </div>
        @endauth

    </div>
</nav>