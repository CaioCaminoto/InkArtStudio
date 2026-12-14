{{-- partial do formulario: usado no create e no edit ($cliente vem vazio no create) --}}
@csrf

<x-campo nome="nome" label="Nome completo" :valor="$cliente->nome ?? null" required />

<div class="grid-2">
    <x-campo nome="cpf" label="CPF" :valor="$cliente->cpf ?? null" placeholder="000.000.000-00" required />
    <x-campo nome="data_nascimento" label="Data de nascimento (18+)" tipo="date"
        :valor="isset($cliente) ? $cliente->data_nascimento->format('Y-m-d') : null" required />
    <x-campo nome="telefone" label="Telefone / WhatsApp" :valor="$cliente->telefone ?? null" placeholder="(19) 99876-5432" required />
    <x-campo nome="email" label="E-mail (opcional)" tipo="email" :valor="$cliente->email ?? null" />
</div>

<div class="campo">
    <label for="alergias">Alergias (látex, metais, pomadas, anestésicos...)</label>
    <textarea id="alergias" name="alergias" rows="3" placeholder="Deixe em branco se não tiver">{{ old('alergias', $cliente->alergias ?? '') }}</textarea>
    @error('alergias') <span class="erro-campo">{{ $message }}</span> @enderror
</div>
