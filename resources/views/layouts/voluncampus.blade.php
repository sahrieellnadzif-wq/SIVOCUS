<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIVOCUS - Sistem Informasi Volunteer Kampus')</title>
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] { display: none !important; }
        .mobile-viewport {
            width: 100%;
            min-height: 100vh;
            margin: 0 auto;
            position: relative;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }
    </style>
</head>
<body class="bg-navy-950 font-sans antialiased text-slate-800 transition-colors duration-200 dark:text-slate-100">

    @yield('body')

</body>
</html>
