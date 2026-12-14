@props(['valor'])

{{-- mostra o valor no padrao brasileiro: R$ 1.234,56 --}}
<span>R$ {{ number_format((float) $valor, 2, ',', '.') }}</span>
