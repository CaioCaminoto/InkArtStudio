@props(['titulo', 'valor', 'cor' => '#25281e'])

<div style="background: #f6f1e9; padding: 1.15rem; border: 1px solid #d6ccbc; text-align: center; box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);">
    <span style="font-size: 0.68rem; color: #6b645c; text-transform: uppercase; font-weight: 600; letter-spacing: 1.5px;">{{ $titulo }}</span>
    <strong style="display: block; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2rem; color: {{ $cor }}; margin-top: 0.4rem;">{{ $valor }}</strong>
</div>