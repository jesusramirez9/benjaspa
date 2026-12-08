@php
    $user = auth()->user();

    if ($user->isStaff()) {
        $items = [
            ['label' => 'Agenda', 'route' => 'panel.agenda'],
            ['label' => 'Clientas', 'route' => 'panel.clients'],
            ['label' => 'Consultas', 'route' => 'panel.inquiries', 'counter' => \App\Models\Inquiry::query()->where('status', \App\Enums\InquiryStatus::New)->count(), 'event' => 'inquiries-changed'],
            ['label' => 'Reclamaciones', 'route' => 'panel.complaints', 'counter' => \App\Models\Complaint::query()->where('status', \App\Enums\ComplaintStatus::Pending)->count(), 'event' => 'complaints-changed'],
        ];

        if ($user->isAdmin()) {
            $items[] = ['label' => 'Precios', 'route' => 'panel.prices'];
            $items[] = ['label' => 'Imágenes', 'route' => 'panel.images'];
            $items[] = ['label' => 'Contacto y horarios', 'route' => 'panel.contact'];
        }

        $roleLabel = 'Panel del spa';
    } else {
        $items = [
            ['label' => 'Inicio', 'route' => 'client.dashboard'],
            ['label' => 'Mis sesiones', 'route' => 'client.appointments'],
            ['label' => 'Mi progreso', 'route' => 'client.progress'],
            ['label' => 'Recibos', 'route' => 'client.receipts'],
            ['label' => 'Beneficios', 'route' => 'client.benefits'],
            ['label' => 'Cuidados', 'route' => 'client.care'],
        ];

        $roleLabel = 'Club Benja';
    }

    $items = array_map(fn ($i) => [...$i, 'href' => route($i['route']), 'active' => request()->routeIs($i['route'])], $items);
@endphp
<!DOCTYPE html>
<html lang="es-PE">
<head>
    @include('partials.head', ['title' => ($title ?? 'Mi cuenta').' — Benja Spa', 'noindex' => true])
    @livewireStyles
</head>
<body class="min-h-screen bg-benya-cream font-sans text-benya-ink antialiased">
    <div class="grid min-h-screen grid-cols-1 lg:grid-cols-[250px_minmax(0,1fr)]">
        <x-benya.sidebar :items="$items" :role-label="$roleLabel" :user-name="$user->name" />

        <main class="w-full max-w-[1180px] px-5 pt-8 pb-20 sm:px-8 lg:px-12 lg:pt-11">
            {{ $slot }}
        </main>
    </div>

    @include('partials.toast')
    @livewireScripts
</body>
</html>
