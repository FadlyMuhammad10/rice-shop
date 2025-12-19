<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CMS</title>

    @vite(['resources/css/app.css', 'resources/js/main.js'])
    @livewireStyles
</head>
<body class="flex h-screen bg-background">

    <livewire:admin.components.sidebar />

    <main class="flex-1 overflow-auto">
        <div class="container mx-auto px-4 py-8">
            {{ $slot }}
        </div>
    </main>

    @livewireScripts
</body>
</html>
