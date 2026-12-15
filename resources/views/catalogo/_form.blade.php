{{-- partial do formulario de item ($item vem vazio no create) --}}
@csrf

<div class="form-grid">
    <div class="form-group">
        <x-campo nome="nome" label="Nome" :valor="$item->nome ?? null" required />
    </div>

    <div class="form-group">
        <label for="categoria_id">Categoria</label>
        <select id="categoria_id" name="categoria_id" required>
            <option value="">Selecione...</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(old('categoria_id', $item->categoria_id ?? '') == $categoria->id)>
                    {{ $categoria->nome }}
                </option>
            @endforeach
        </select>
        @error('categoria_id') <span class="helper-text">{{ $message }}</span> @enderror
    </div>

    <div class="form-group full-width">
        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" rows="2" required>{{ old('descricao', $item->descricao ?? '') }}</textarea>
        @error('descricao') <span class="helper-text">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo" required>
            <option value="SERVICO" @selected(old('tipo', $item->tipo ?? '') === 'SERVICO')>Serviço (sessão)</option>
            <option value="PRODUTO" @selected(old('tipo', $item->tipo ?? '') === 'PRODUTO')>Produto (joia, pomada...)</option>
        </select>
        @error('tipo') <span class="helper-text">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <x-campo nome="preco" label="Preço (R$)" tipo="number" step="0.01" min="0.01" :valor="$item->preco ?? null" required />
    </div>

    <div class="form-group">
        <x-campo nome="duracao_minutos" label="Duração em minutos (só serviço)" tipo="number" min="15" :valor="$item->duracao_minutos ?? null" />
    </div>

    <div class="form-group">
        <x-campo nome="estoque" label="Quantidade em estoque (só produto)" tipo="number" min="0" :valor="$item->estoque ?? null" />
    </div>

    <div class="form-group full-width">
        <label style="display: flex; align-items: center; gap: 0.5rem; text-transform: none; letter-spacing: 0; font-size: 0.9rem; cursor: pointer;">
            <input type="checkbox" name="ativo" value="1" @checked(old('ativo', $item->ativo ?? true))>
            Item ativo (aparece para agendamento)
        </label>
    </div>
</div>