<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestion Étudiants')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <!-- Vos styles -->
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/inscription.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/notes.css') }}">

    @stack('styles')
</head>
<body>

{{-- Sidebar uniquement sur les pages internes (pas acceuil, pas login, pas register) --}}
@auth
    @if (!request()->is('/') && !request()->is('login') && !request()->is('register'))
        @include('partials.sidebar')
    @endif
@endauth

@yield('content')

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const sidebar      = document.getElementById('sidebar');
    const overlay      = document.getElementById('sidebarOverlay');
    const closeBtn     = document.getElementById('sidebarClose');

    function openSidebar()  { sidebar?.classList.add('open');    overlay?.classList.add('active'); }
    function closeSidebar() { sidebar?.classList.remove('open'); overlay?.classList.remove('active'); }

    hamburgerBtn?.addEventListener('click', openSidebar);
    overlay?.addEventListener('click', closeSidebar);
    closeBtn?.addEventListener('click', closeSidebar);
    sidebar?.querySelectorAll('a').forEach(link => link.addEventListener('click', closeSidebar));
});

function updateFileName(input, targetId) {
    const label = document.getElementById(targetId);
    if (!label) return;
    if (input.files[0]) {
        const file = input.files[0];
        const size = (file.size / 1024).toFixed(0);
        label.textContent = file.name + ' (' + size + ' Ko)';
        label.style.color = '#818cf8';
    } else {
        label.textContent = 'Choisir un fichier...';
        label.style.color = '';
    }
}
</script>

@stack('scripts')
</body>
</html>