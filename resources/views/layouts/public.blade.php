<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NEXERA — Digital Agency')</title>
    <meta name="description" content="@yield('meta_description', 'NEXERA — premium digital agency untuk brand yang ingin tampil modern dan berdampak.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|syne:600,700,800" rel="stylesheet" />
    @stack('head')
</head>
<body class="bg-surface text-zinc-100 antialiased selection:bg-violet-500/30 selection:text-white">
    @yield('content')
</body>
</html>
