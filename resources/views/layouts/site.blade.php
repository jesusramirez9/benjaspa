<!DOCTYPE html>
<html lang="es-PE">
<head>
    @include('partials.head', ['title' => $title ?? null, 'description' => $description ?? null, 'jsonLd' => $jsonLd ?? null])
    @livewireStyles
</head>
<body class="min-h-screen bg-benya-cream font-sans text-benya-ink antialiased">
    {{ $slot }}

    @include('partials.toast')
    @livewireScripts
</body>
</html>
