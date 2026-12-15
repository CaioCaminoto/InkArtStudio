{{-- partial do formulario: usado no create e no edit ($cliente vem vazio no create) --}}
<style>
    .ci-grade {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.2rem 1.25rem;
        margin-bottom: 1.5rem;
    }
    .ci-campo {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        min-width: 0;
    }
    .ci-cheio {
        grid-column: 1 / -1;
    }
    .ci-campo label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #3d3935;
    }
    .ci-campo input,
    .ci-campo textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;
        background: #fff;
        border: 1px solid #cbbda8;
        padding: 0.7rem 0.9rem;
        color: #22201e;
        font-family: var(--font-sans);
        font-size: 0.9rem;
    }
    .ci-campo textarea {
        resize: vertical;
        min-height: 90px;
    }
    .ci-campo input:focus,
    .ci-campo textarea:focus {
        outline: none;
        border-color: #25281e;
    }
    .ci-erro {
        font-family: var(--font-serif);
        font-style: italic;
        font-size: 0.95rem;
        color: #8c2626;
    }
    @media (max-width: 640px) {
        .ci-grade { grid-template-columns: 1fr; }
    }
</style>

@csrf

@php
    $dataNascimentoFormatada = null;
    if (!empty($cliente->data_nascimento ?? null)) {
        $dataNascimentoFormatada = \Carbon\Carbon::parse($cliente->data_nascimento)->format('Y-m-d');
    }
@endphp

<div class="ci-grade">

    <div class="ci-campo ci-cheio">
        <label for="nome">Nome completo</label>
        <input type="text" id="nome" name="nome" value="{{ old('nome', $cliente->nome ?? '') }}" required>
        @error('nome') <span class="ci-erro">{{ $message }}</span> @enderror
    </div>

    <div class="ci-campo">
        <label for="cpf">CPF</label>
        <input type="text" id="cpf" name="cpf" value="{{ old('cpf', $cliente->cpf ?? '') }}" placeholder="000.000.000-00" required>
        @error('cpf') <span class="ci-erro">{{ $message }}</span> @enderror
    </div>

    <div class="ci-campo">
        <label for="data_nascimento">Data de nascimento (18+)</label>
        <input type="date" id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento', $dataNascimentoFormatada) }}" required>
        @error('data_nascimento') <span class="ci-erro">{{ $message }}</span> @enderror
    </div>

    <div class="ci-campo">
        <label for="telefone">Telefone / WhatsApp</label>
        <input type="text" id="telefone" name="telefone" value="{{ old('telefone', $cliente->telefone ?? '') }}" placeholder="(19) 99876-5432" required>
        @error('telefone') <span class="ci-erro">{{ $message }}</span> @enderror
    </div>

    <div class="ci-campo">
        <label for="email">E-mail (opcional)</label>
        <input type="email" id="email" name="email" value="{{ old('email', $cliente->email ?? '') }}">
        @error('email') <span class="ci-erro">{{ $message }}</span> @enderror
    </div>

    <div class="ci-campo ci-cheio">
        <label for="alergias">Alergias (látex, metais, pomadas, anestésicos...)</label>
        <textarea id="alergias" name="alergias" rows="3" placeholder="Deixe em branco se não tiver">{{ old('alergias', $cliente->alergias ?? '') }}</textarea>
        @error('alergias') <span class="ci-erro">{{ $message }}</span> @enderror
    </div>

</div>