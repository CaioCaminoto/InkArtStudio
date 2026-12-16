<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Painel') | InkArt Studio</title>
    {{-- icone da aba do navegador (sigla "In") --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('img/favicon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .grid-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .logout-btn {
            padding: 0.35rem 0.85rem;
            font-size: 0.65rem;
            background-color: transparent;
            color: var(--text-light);
            border: 1px solid rgba(184, 159, 114, 0.45);
            border-radius: 999px;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .logout-btn:hover {
            background-color: rgba(184, 159, 114, 0.22);
            color: #fff;
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="page-header">
        <nav class="navbar">
            @auth
                <ul class="nav-links nav-left">
                    <li><a href="{{ route('painel') }}" class="{{ request()->routeIs('painel') ? 'active' : '' }}">Painel</a></li>
                    <li><a href="{{ route('clientes.index') }}" class="{{ request()->routeIs('clientes.*') ? 'active' : '' }}">Clientes</a></li>
                </ul>
            @else
                <ul class="nav-links nav-left">
                    <li><a href="{{ route('painel') }}" class="{{ request()->routeIs('painel') ? 'active' : '' }}">Início</a></li>
                </ul>
            @endauth

            <a href="{{ route('painel') }}" class="brand-logo">
                <strong>INKART STUDIO</strong>
                <span>TATTOO &amp; BODY PIERCING</span>
            </a>

            @auth
                <ul class="nav-links nav-right">
                    <li><a href="{{ route('catalogo.index') }}" class="{{ request()->routeIs('catalogo.*') ? 'active' : '' }}">Catálogo</a></li>
                    <li><a href="{{ route('agendamentos.index') }}" class="{{ request()->routeIs('agendamentos.*') ? 'active' : '' }}">Agendamentos</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="logout-btn">Sair</button>
                        </form>
                    </li>
                </ul>
            @else
                <ul class="nav-links nav-right">
                    <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Entrar</a></li>
                </ul>
            @endauth
        </nav>
    </header>

    {{-- faixa de largura total (opcional): a tela inicial usa para as fotos --}}
    @yield('faixa_topo')

    <main class="container">
        {{-- mensagens que o controller manda com ->with('sucesso') ou ->with('erro') --}}
        @if(session('sucesso'))
            <x-alert tipo="sucesso">{{ session('sucesso') }}</x-alert>
        @endif
        @if(session('erro'))
            <x-alert tipo="erro">{{ session('erro') }}</x-alert>
        @endif

        @yield('conteudo')
    </main>

    {{-- outra faixa de largura total (opcional): a bancada da tela inicial --}}
    @yield('faixa_baixo')

    <footer>
        INKART STUDIO — TATUAGEM &amp; BODY PIERCING | PROJETO INTEGRADOR SENAI-SP
    </footer>

    @stack('scripts')
</body>
</html>