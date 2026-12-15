@props(['nome', 'label', 'tipo' => 'text', 'valor' => null])

{{-- campo de formulario reutilizavel: label + input + erro de validacao embaixo --}}
<div class="form-group">
    <label for="{{ $nome }}">{{ $label }}</label>
    <input type="{{ $tipo }}" id="{{ $nome }}" name="{{ $nome }}" value="{{ old($nome, $valor) }}" {{ $attributes }}>
    @error($nome)
        <span class="helper-text">{{ $message }}</span>
    @enderror
</div>