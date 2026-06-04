<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ config('app.name', 'Laravel') }}</title>

        @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
            @laravelPWA
        @endif

        <script>
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
    </head>
    <body class="transition-colors duration-200">
        <div class="flex min-h-screen">
            <aside class="hidden md:block w-64 bg-slate-800 text-white p-6 dark:bg-black" id="aside">
                <div>
                    <h1 class="text-x font-bold mb-6">
                        Smart Notes AI
                    </h1>

                    <nav class="space-y-4">
                        <a href="/" class="block hover:text-slate-300 transition-colors">Dashboard</a>
                        <a href="/notes" class="block hover:text-slate-300 transition-colors">Notes</a>
                        <a href="/quiz" class="block hover:text-slate-300 transition-colors">Quiz</a>

                        <div class="pt-4 border-t border-slate-700 dark:border-slate-850">
                            <button id="theme-toggle" class="w-full flex items-center justify-between py-2 px-4 rounded-xl bg-slate-700/50 hover:bg-slate-700 dark:bg-slate-900/50 dark:hover:bg-slate-900 text-white font-medium transition-all duration-200 shadow-sm border border-slate-600/30 dark:border-slate-800 cursor-pointer" aria-label="Toggle Night Mode">
                                <span class="text-sm">Night Mode</span>
                                <span id="theme-toggle-icon" class="text-sm p-1.5 bg-slate-800 dark:bg-black rounded-lg flex items-center justify-center size-8">🌙</span>
                            </button>
                        </div>
                    </nav>
                </div>
            </aside>

            <main class="flex-1 bg-slate-100 dark:bg-slate-900 dark:text-white">
                <header class="bg-white dark:bg-slate-800 border-b dark:border-slate-700 px-6 py-4 flex justify-between">
                    <div class="flex items-center gap-2">
                        <button class="md:hidden" id="menu-button">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>

                        <h2 class="font-semibold">
                            Smart Notes AI
                        </h2>
                    </div>

                    <span>Hello, {{ session('username') }}</span>
                </header>

                <div class="p-4">
                    @yield('content')
                </div>
            </main>
        </div>
        <script>
            const toggleButton = document.getElementById('theme-toggle');
            const toggleIcon = document.getElementById('theme-toggle-icon');
            const html = document.documentElement;

            function updateThemeUI() {
                if (html.classList.contains('dark')) {
                    toggleIcon.textContent = '☀️';
                } else {
                    toggleIcon.textContent = '🌙';
                }
            }

            // Initial UI update on page load (since class is already added in head)
            updateThemeUI();

            toggleButton.addEventListener('click', () => {
                html.classList.toggle('dark');
                if (html.classList.contains('dark')) {
                    localStorage.setItem('theme', 'dark');
                } else {
                    localStorage.setItem('theme', 'light');
                }
                updateThemeUI();
            });
        </script>
    </body>
</html>
