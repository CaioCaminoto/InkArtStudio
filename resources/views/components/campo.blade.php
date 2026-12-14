@props(['nome', 'label', 'tipo' => 'text', 'valor' => null])

{{-- campo de formulario reutilizavel: label + input + erro de validacao embaixo --}}
<div class="campo">
    <label for="{{ $nome }}">{{ $label }}</label>
    <input type="{{ $tipo }}" id="{{ $nome }}" name="{{ $nome }}" value="{{ old($nome, $valor) }}" {{ $attributes }}>
    @error($nome)
        <span class="erro-campo">{{ $message }}</span>
    @enderror
</div>
