{{-- partial do formulario de item ($item vem vazio no create) --}}
@csrf

<div class="grid-2">
    <x-campo nome="nome" label="Nome" :valor="$item->nome ?? null" required />

    <div class="campo">
        <label for="categoria_id">Categoria</label>
        <select id="categoria_id" name="categoria_id" required>
            <option value="">Selecione...</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(old('categoria_id', $item->categoria_id ?? '') == $categoria->id)>{{ $categoria->nome }}</option>
            @endforeach
        </select>
        @error('categoria_id') <span class="erro-campo">{{ $message }}</span> @enderror
    </div>
</div>

<div class="campo">
    <label for="descricao">Descrição</label>
    <textarea id="descricao" name="descricao" rows="2" required>{{ old('descricao', $item->descricao ?? '') }}</textarea>
    @error('descricao') <span class="erro-campo">{{ $message }}</span> @enderror
</div>

<div class="grid-2">
    <div class="campo">
        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo" required>
            <option value="SERVICO" @selected(old('tipo', $item->tipo ?? '') === 'SERVICO')>Serviço (sessão)</option>
            <option value="PRODUTO" @selected(old('tipo', $item->tipo ?? '') === 'PRODUTO')>Produto (joia, pomada...)</option>
        </select>
        @error('tipo') <span class="erro-campo">{{ $message }}</span> @enderror
    </div>
    <x-campo nome="preco" label="Preço (R$)" tipo="number" step="0.01" min="0.01" :valor="$item->preco ?? null" required />
    <x-campo nome="duracao_minutos" label="Duração em minutos (só serviço)" tipo="number" min="15" :valor="$item->duracao_minutos ?? null" />
    <x-campo nome="estoque" label="Quantidade em estoque (só produto)" tipo="number" min="0" :valor="$item->estoque ?? null" />
</div>

<div class="campo">
    <label>
        <input type="checkbox" name="ativo" value="1" style="width: auto;" @checked(old('ativo', $item->ativo ?? true))>
        Item ativo (aparece para agendamento)
    </label>
</div>
