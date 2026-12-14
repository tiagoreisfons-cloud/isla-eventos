<label for="titulo">Título</label>
<input type="text" id="titulo" name="titulo" value="{{ old('titulo', $evento->titulo) }}">
@error('titulo') <p class="erro">{{ $message }}</p> @enderror

<label for="tipo_id">Tipo</label>
<select id="tipo_id" name="tipo_id">
    <option value="">Escolhe um tipo</option>
    @foreach ($tipos as $tipo)
        <option value="{{ $tipo->id }}" @selected(old('tipo_id', $evento->tipo_id) == $tipo->id)>{{ $tipo->nome }}</option>
    @endforeach
</select>
@error('tipo_id') <p class="erro">{{ $message }}</p> @enderror

<label for="data">Data</label>
<input type="date" id="data" name="data" value="{{ old('data', $evento->data?->format('Y-m-d')) }}">
@error('data') <p class="erro">{{ $message }}</p> @enderror

<label for="local">Local</label>
<input type="text" id="local" name="local" value="{{ old('local', $evento->local) }}">
@error('local') <p class="erro">{{ $message }}</p> @enderror

<label for="vagas">Vagas</label>
<input type="number" id="vagas" name="vagas" value="{{ old('vagas', $evento->vagas) }}">
@error('vagas') <p class="erro">{{ $message }}</p> @enderror

<label for="descricao">Descrição</label>
<textarea id="descricao" name="descricao" rows="4">{{ old('descricao', $evento->descricao) }}</textarea>
@error('descricao') <p class="erro">{{ $message }}</p> @enderror