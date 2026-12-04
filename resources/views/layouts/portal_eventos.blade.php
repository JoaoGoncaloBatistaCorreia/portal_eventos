<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Eventos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portal_eventos.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="top-bar">
            <div class="top-bar-inner">
                <span>Portal de Eventos · Madeira</span>
                <span>Descobre eventos e compra o teu bilhete</span>
            </div>
        </div>
        <div class="nav-inner">
            <a class="site-brand" href="{{ route('events.index') }}">Portal de Eventos</a>
            <nav class="site-nav" aria-label="Menu principal">
                <a href="{{ route('events.index') }}" @if(request()->routeIs('events.*')) aria-current="page" @endif>Eventos</a>
                <a href="{{ route('categories.index') }}" @if(request()->routeIs('categories.*')) aria-current="page" @endif>Categorias</a>
                <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contactos</a>
                @guest
                    <a href="{{ route('login') }}">Login</a>
                    <a class="nav-action" href="{{ route('register') }}">Registo</a>
                @endguest
                @auth
                    <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>
                    @if(!auth()->user()->isAdmin)
                        <a href="{{ route('tickets.index') }}" @if(request()->routeIs('tickets.index')) aria-current="page" @endif>Os Meus Bilhetes</a>
                    @endif
                    <span class="user-name">Olá, {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>
    <main id="content">
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="footer-inner">
            <div>
                <h2>Portal de Eventos</h2>
                <p>Descobre concertos, festivais, teatro e outros eventos na Madeira.</p>
            </div>
            <div>
                <h2>Menu</h2>
                <div class="footer-links">
                    <a href="{{ route('events.index') }}">Eventos</a>
                    <a href="{{ route('categories.index') }}">Categorias</a>
                    <a href="{{ route('contact') }}">Contactos</a>
                </div>
            </div>
            <div>
                <h2>Informações</h2>
                <p>Madeira, Portugal</p>
                <a href="{{ route('contact') }}">Entra em contacto connosco</a>
            </div>
        </div>
        <div class="footer-bottom"><p>Portal de Eventos &copy; 2026</p></div>
    </footer>
</body>
</html>
