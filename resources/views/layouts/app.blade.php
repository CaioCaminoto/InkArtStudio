<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Painel') | InkArt Studio</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0d0d0f; margin: 0; color: #f4f4f5; }
        header { background: #18181b; padding: 14px 28px; display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; align-items: center; border-bottom: 2px solid #be123c; }
        header h1 { font-size: 1.15rem; color: #fb7185; margin: 0; letter-spacing: 0.04em; }
        nav { display: flex; flex-wrap: wrap; align-items: center; gap: 18px; }
        nav a { color: #a1a1aa; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        nav a:hover, nav a.ativo { color: #fb7185; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .card { background: #18181b; border-radius: 8px; padding: 24px; border: 1px solid #27272a; margin-bottom: 20px; }
        .topo { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .grid-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 0.88rem; }
        th, td { padding: 11px; text-align: left; border-bottom: 1px solid #27272a; vertical-align: top; }
        th { color: #a1a1aa; font-weight: 600; background: #0d0d0f; }
        .btn { display: inline-block; background: #be123c; color: #fff; padding: 8px 14px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 0.85rem; border: none; cursor: pointer; }
        .btn:hover { background: #9f1239; }
        .btn-cinza { background: #3f3f46; }
        .btn-cinza:hover { background: #52525b; }
        .btn-pequeno { padding: 4px 10px; font-size: 0.78rem; }
        .campo { margin-bottom: 15px; }
        .campo label { display: block; font-size: 0.85rem; color: #d4d4d8; margin-bottom: 5px; }
        .campo input, .campo select, .campo textarea { width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #3f3f46; background: #0d0d0f; color: #f4f4f5; box-sizing: border-box; font-family: inherit; }
        .erro-campo { color: #f87171; font-size: 0.8rem; margin-top: 4px; display: block; }
        .filtros { display: flex; gap: 10px; flex-wrap: wrap; align-items: end; }
        .filtros .campo { margin-bottom: 0; }
        .muted { color: #a1a1aa; font-size: 0.85rem; }
        .direita { text-align: right; }
        footer { text-align: center; padding: 25px 0; color: #71717a; font-size: 0.8rem; margin-top: 40px; }
    </style>
    @stack('styles')
</head>
<body>
    <header>
        <h1>✒️ InkArt Studio</h1>
        @auth
            <nav>
                <a href="{{ route('painel') }}" class="{{ request()->routeIs('painel') ? 'ativo' : '' }}">Painel</a>
                <a href="{{ route('clientes.index') }}" class="{{ request()->routeIs('clientes.*') ? 'ativo' : '' }}">Clientes</a>
                <a href="{{ route('catalogo.index') }}" class="{{ request()->routeIs('catalogo.*') ? 'ativo' : '' }}">Catálogo</a>
                <a href="{{ route('agendamentos.index') }}" class="{{ request()->routeIs('agendamentos.*') ? 'ativo' : '' }}">Agendamentos</a>
                <span class="muted">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-cinza btn-pequeno">Sair</button>
                </form>
            </nav>
        @endauth
    </header>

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

    <footer>InkArt Studio — Projeto Integrador SENAI-SP | Laravel 13 + PostgreSQL</footer>

    @stack('scripts')
</body>
</html>
