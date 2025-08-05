<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <script src="https://cdn.tailwindcss.com"></script>

    </head>
    <body class="antialiased">
        <div class="flex flex-col justify-center items-center h-screen">
            <h1 class="mb-5 font-bold text-center">Dashboard admin portfolio</h1>
            <div class="flex bg-pink-100 flex-col p-10 gap-2">
                <a href="{{ route("projects.index") }}">Projects</a>
                <a href="{{ route("roles.index") }}">Roles</a>
                <a href="{{ route("technologies.index") }}">Technologies</a>
            </div>
        </div>
    </body>
</html>
