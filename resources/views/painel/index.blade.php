<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InkArt Studio — Tatuagem &amp; Body Piercing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <section class="editorial-hero">
        <header class="navbar">
            <ul class="nav-links nav-left">
                <li><a href="{{ route('painel') }}" class="active">Início</a></li>
                <li><a href="{{ route('clientes.index') }}">Clientes (+18)</a></li>
            </ul>

            <a href="{{ route('painel') }}" class="brand-logo">
                <strong>INKART STUDIO</strong>
                <span>TATTOO &amp; BODY PIERCING</span>
            </a>

            <ul class="nav-links nav-right">
                <li><a href="{{ route('catalogo.index') }}">Catálogo</a></li>
                <li><a href="{{ route('agendamentos.index') }}">Agendamentos</a></li>
            </ul>
        </header>
    </section>

    <div class="press-strip">
        <a href="{{ route('clientes.index') }}">CADASTRO +18 &amp; ALERGIAS</a>
        <a href="{{ route('catalogo.index', ['categoria' => 'tatuagem']) }}" class="strip-italic">Sessões Autorais</a>
        <a href="{{ route('catalogo.index', ['categoria' => 'joias']) }}">JOALHERIA TITÂNIO ASTM</a>
        <a href="{{ route('agendamentos.index') }}">AGENDA SEM CONFLITOS</a>
    </div>

    <section class="striped-editorial-section">
        <div class="striped-inner">
            <div class="side-photo photo-top-left">
                <img src="{{ asset('img/arte-tattoo.jpg') }}" alt="Arte Tatuagem">
            </div>
            <div class="side-photo photo-bottom-left">
                <img src="{{ asset('img/joia-piercing.jpg') }}" alt="Joia Piercing">
            </div>
            <div class="side-photo photo-right">
                <img src="{{ asset('img/estudio-ambiente.jpg') }}" alt="Estúdio InkArt">
            </div>

            <div class="scalloped-card">
                <h2>
                    SUA ARTE NA PELE<br>
                    MERECE MAIS QUE<br>
                    O COMUM.
                </h2>
                <p>
                    Gestão completa para sessões de tatuagem e aplicações de piercing —
                    <em>do cadastro maior de 18 anos ao cálculo automático da sessão.</em>
                </p>
                <div class="scalloped-actions">
                    <a href="{{ route('agendamentos.index') }}" class="btn-editorial">AGENDAR SESSÃO</a>
                    <a href="{{ route('clientes.index') }}" class="btn-editorial-outline">CADASTRAR CLIENTE</a>
                </div>
            </div>
        </div>
    </section>

    <main class="wood-workbench">
        <div class="container">
            <div class="workbench-header">
                <span class="eyebrow">BANCADA DO PROFISSIONAL</span>
                <h2>MATERIAIS &amp; ACESSO RÁPIDO</h2>
                <p>Clique diretamente nos instrumentos dispostos sobre cada bandeja para abrir o módulo correspondente.</p>
            </div>

            <section class="trays-wrapper">

                <!-- BANDEJA 1: TATUAGEM (ESQUERDA) -->
                <div class="tray-column">
                    <div class="tray-canvas">
                        <img src="{{ asset('img/bandeja.png') }}" alt="Bandeja de Tatuagem" class="tray-bg-img">

                        <a href="{{ route('agendamentos.index') }}" class="floating-tool item-maquina">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/maquina.png') }}" alt="Máquina de Tatuar">
                            </div>
                            <span class="tool-tag"><small>Agendar Sessão</small></span>
                        </a>

                        <a href="{{ route('catalogo.index', ['categoria' => 'tatuagem']) }}" class="floating-tool item-tintas">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/tinta.png') }}" alt="Tintas e Batoques">
                            </div>
                            <span class="tool-tag"><small>Ver Preços</small></span>
                        </a>

                        <a href="{{ route('catalogo.index', ['tipo' => 'produto']) }}" class="floating-tool item-pomada">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/pomada.png') }}" alt="Pomada Cicatrizante">
                            </div>
                            <span class="tool-tag"><small>Ver Estoque</small></span>
                        </a>

                        <a href="{{ route('clientes.index') }}" class="floating-tool item-ficha">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/luvas.png') }}" alt="Ficha do Cliente">
                            </div>
                            <span class="tool-tag"><small>Cadastrar Cliente</small></span>
                        </a>
                    </div>
                </div>

                <!-- BANDEJA 2: PIERCING (DIREITA) -->
                <div class="tray-column">
                    <div class="tray-canvas">
                        <img src="{{ asset('img/bandeja.png') }}" alt="Bandeja de Piercing" class="tray-bg-img">

                        <a href="{{ route('agendamentos.index') }}" class="floating-tool item-pinca">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/pinca.png') }}" alt="Pinça Cirúrgica">
                            </div>
                            <span class="tool-tag"><small>Reservar Horário</small></span>
                        </a>

                        <a href="{{ route('catalogo.index', ['categoria' => 'joias']) }}" class="floating-tool item-joias">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/joias-titanio.png') }}" alt="Joias em Titânio">
                            </div>
                            <span class="tool-tag">Joias Titânio<small>Ver Catálogo</small></span>
                        </a>

                        <a href="{{ route('catalogo.index', ['tipo' => 'servico']) }}" class="floating-tool item-paquimetro">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/algodao-limpeza.png') }}" alt="Limpeza e Assepsia">
                            </div>
                            <span class="tool-tag"><small>Ver Serviços</small></span>
                        </a>

                        <a href="{{ route('clientes.index') }}" class="floating-tool item-termo">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/cotonete.png') }}" alt="Cadastro e Atendimento">
                            </div>
                            <span class="tool-tag"><small>Conferir Cadastro</small></span>
                        </a>
                    </div>
                </div>

            </section>
        </div>
    </main>

    <footer>
        INKART STUDIO — TATUAGEM &amp; BODY PIERCING | PROJETO INTEGRADOR SENAI-SP
    </footer>

</body>
</html>