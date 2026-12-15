@extends('layouts.app')

@section('titulo', 'Início')

{{-- faixa de cima, largura total: atalhos e fotos do estúdio --}}
@section('faixa_topo')
    <div class="press-strip">
        <a href="{{ route('clientes.index') }}">CADASTRO +18 &amp; ALERGIAS</a>
        <a href="{{ route('catalogo.index', ['categoria_id' => $categorias['Tatuagem'] ?? null]) }}" class="strip-italic">Sessões Autorais</a>
        <a href="{{ route('catalogo.index', ['categoria_id' => $categorias['Joias'] ?? null]) }}">JOALHERIA TITÂNIO ASTM</a>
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
                    <a href="{{ route('agendamentos.create') }}" class="btn-editorial">AGENDAR SESSÃO</a>
                    <a href="{{ route('clientes.create') }}" class="btn-editorial-outline">CADASTRAR CLIENTE</a>
                </div>
            </div>
        </div>
    </section>
@endsection

{{-- meio da página: os números do estúdio e as próximas sessões --}}
@section('conteudo')
    <div class="grid-stats">
        <x-card-kpi titulo="Clientes" :valor="$totais['clientes']" />
        <x-card-kpi titulo="Itens ativos no catálogo" :valor="$totais['itens_ativos']" />
        <x-card-kpi titulo="Sessões pendentes" :valor="$totais['pendentes']" cor="#6e5209" />
        <x-card-kpi titulo="Sessões confirmadas" :valor="$totais['confirmados']" cor="#1b4d27" />
    </div>

    <div class="panel-box">
        <div class="panel-header">
            <h2>Próximas sessões</h2>
            <a href="{{ route('agendamentos.create') }}" class="btn btn-primary">+ Novo agendamento</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr><th>Data</th><th>Horário</th><th>Cliente</th><th>Status</th><th class="direita">Total</th></tr>
                </thead>
                <tbody>
                    @forelse($proximos as $agendamento)
                        <tr>
                            <td>{{ $agendamento->inicio->format('d/m/Y') }}</td>
                            <td>{{ $agendamento->inicio->format('H:i') }} – {{ $agendamento->fim->format('H:i') }}</td>
                            <td><a href="{{ route('agendamentos.show', $agendamento) }}" style="color: inherit;">{{ $agendamento->cliente->nome }}</a></td>
                            <td><x-badge-status :status="$agendamento->status" /></td>
                            <td class="direita"><x-dinheiro :valor="$agendamento->valor_total" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="helper-text">Nenhuma sessão marcada a partir de hoje.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

{{-- faixa de baixo, largura total: a bancada com os atalhos --}}
@section('faixa_baixo')
    <section class="wood-workbench">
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

                        <a href="{{ route('agendamentos.create') }}" class="floating-tool item-maquina">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/maquina.png') }}" alt="Máquina de Tatuar">
                            </div>
                            <span class="tool-tag"><small>Agendar Sessão</small></span>
                        </a>

                        <a href="{{ route('catalogo.index', ['categoria_id' => $categorias['Tatuagem'] ?? null]) }}" class="floating-tool item-tintas">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/tinta.png') }}" alt="Tintas e Batoques">
                            </div>
                            <span class="tool-tag"><small>Ver Preços</small></span>
                        </a>

                        <a href="{{ route('catalogo.index', ['tipo' => 'PRODUTO']) }}" class="floating-tool item-pomada">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/pomada.png') }}" alt="Pomada Cicatrizante">
                            </div>
                            <span class="tool-tag"><small>Ver Estoque</small></span>
                        </a>

                        <a href="{{ route('clientes.create') }}" class="floating-tool item-ficha">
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

                        <a href="{{ route('agendamentos.create') }}" class="floating-tool item-pinca">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/pinca.png') }}" alt="Pinça Cirúrgica">
                            </div>
                            <span class="tool-tag"><small>Reservar Horário</small></span>
                        </a>

                        <a href="{{ route('catalogo.index', ['categoria_id' => $categorias['Joias'] ?? null]) }}" class="floating-tool item-joias">
                            <div class="tool-img-slot">
                                <img src="{{ asset('img/joias-titanio.png') }}" alt="Joias em Titânio">
                            </div>
                            <span class="tool-tag">Joias Titânio<small>Ver Catálogo</small></span>
                        </a>

                        <a href="{{ route('catalogo.index', ['tipo' => 'SERVICO']) }}" class="floating-tool item-paquimetro">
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
    </section>
@endsection
