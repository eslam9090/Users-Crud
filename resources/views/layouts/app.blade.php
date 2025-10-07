<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full dark {{ session('locale') === 'ar' ? 'rtl' : '' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'My App') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full bg-white text-gray-900 dark:bg-gray-900 dark:text-gray-100">
    <div class="min-h-screen flex flex-col">
        <nav class="border-b border-gray-200 dark:border-gray-800 bg-white/80 dark:bg-gray-900/80 backdrop-blur sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-6">
                        <a href="{{ url('/') }}" class="font-semibold text-lg">{{ __('messages.app_name') }}</a>
                        <div class="hidden sm:flex items-center gap-4">
                            <a href="{{ route('home') }}" class="hover:text-blue-600">{{ __('messages.nav_home') }}</a>
                            <a href="{{ route('users.index') }}" class="hover:text-blue-600">{{ __('messages.nav_users') }}</a>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <form method="GET" action="{{ url()->current() }}" class="hidden sm:block">
                            <select name="lang" class="rounded-md border-gray-300 dark:bg-gray-800 dark:border-gray-700" onchange="this.form.submit()">
                                <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>EN</option>
                                <option value="ar" {{ app()->getLocale() === 'ar' ? 'selected' : '' }}>AR</option>
                            </select>
                        </form>
                        <button id="themeToggle" class="p-2 rounded-md border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800" aria-label="Toggle theme" title="Toggle theme">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 block dark:hidden">
                                <path d="M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12Zm0 4a1 1 0 0 1-1-1v-1a1 1 0 1 1 2 0v1a1 1 0 0 1-1 1Zm0-20a1 1 0 0 1 1 1v1a1 1 0 1 1-2 0V3a1 1 0 0 1 1-1Zm10 9a1 1 0 0 1-1 1h-1a1 1 0 1 1 0-2h1a1 1 0 0 1 1 1ZM4 12a1 1 0 0 1-1 1H2a1 1 0 1 1 0-2h1a1 1 0 0 1 1 1Zm14.95 6.364a1 1 0 0 1-1.414 0l-.707-.707a1 1 0 1 1 1.414-1.414l.707.707a1 1 0 0 1 0 1.414ZM6.464 6.464a1 1 0 0 1-1.414 0l-.707-.707A1 1 0 1 1 5.757 3.95l.707.707a1 1 0 0 1 0 1.414Zm12.072-2.121a1 1 0 0 1 0 1.414l-.707.707a1 1 0 1 1-1.414-1.414l.707-.707a1 1 0 0 1 1.414 0ZM6.464 17.536a1 1 0 0 1 0-1.414l.707-.707a1 1 0 1 1 1.414 1.414l-.707.707a1 1 0 0 1-1.414 0Z" />
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5 hidden dark:block">
                                <path d="M21.64 13a1 1 0 0 0-1.05-.14 8 8 0 1 1-9.45-9.45 1 1 0 0 0-.14-2A10 10 0 1 0 23 13.49 1 1 0 0 0 21.64 13Z" />
                            </svg>
                        </button>
                        <button id="mobileMenuBtn" class="sm:hidden p-2 rounded-md hover:bg-gray-50 dark:hover:bg-gray-800" aria-label="Open menu">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div id="mobileMenu" class="sm:hidden hidden border-t border-gray-200 dark:border-gray-800">
                <div class="px-4 py-2 space-y-1">
                    <a href="{{ route('home') }}" class="block py-2">Home</a>
                    <a href="{{ route('users.index') }}" class="block py-2">Users</a>
                </div>
            </div>
        </nav>

        <main class="flex-1">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <footer class="border-t border-gray-200 dark:border-gray-800 py-6 text-center text-sm">
            <div class="max-w-7xl mx-auto px-4">© {{ date('Y') }} {{ config('app.name', 'My App') }} by Eslam Yakoub</div>
        </footer>
    </div>

    <div id="modalRoot"></div>
</body>

</html>