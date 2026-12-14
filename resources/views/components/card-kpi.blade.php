@props(['titulo', 'valor', 'cor' => '#fb7185'])

<div style="background: #18181b; padding: 18px; border-radius: 8px; border: 1px solid #27272a; text-align: center;">
    <span style="font-size: 0.75rem; color: #a1a1aa; text-transform: uppercase; font-weight: bold; letter-spacing: 0.05em;">{{ $titulo }}</span>
    <strong style="display: block; font-size: 1.9rem; color: {{ $cor }}; margin-top: 8px;">{{ $valor }}</strong>
</div>
