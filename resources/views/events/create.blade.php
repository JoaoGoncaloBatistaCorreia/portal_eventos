
@extends('layouts.portal_eventos')

@section('content')

<h1>Adicionar Evento</h1>

<form action="{{ route('events.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="event-form">

    @csrf

    <label>Nome do Evento</label>
    <input type="text"
           name="Name"
           value="{{ old('Name') }}"
           required>

    <label>Descrição</label>
    <textarea name="Description"
              maxlength="255"
              required>{{ old('Description') }}</textarea>

    <label>Preço do bilhete (€)</label>
    <input type="number"
           name="Cost"
           step="0.01"
           min="0.01"
           value="{{ old('Cost') }}"
           required>

    <label for="event_date">Data e hora do evento</label>
    <input id="event_date" type="datetime-local" name="event_date" value="{{ old('event_date') }}" required>

    <label for="Location">Local</label>
    <input id="Location" type="text" name="Location" maxlength="255" value="{{ old('Location') }}" required>

    <label>Categoria</label>
    <select name="category_id" required>
        <option value="">Selecionar categoria</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id') == $category->id)>
                {{ $category->Name }}
            </option>
        @endforeach
    </select>

    <label>Imagem do Evento</label>
    <input type="file"
           name="img"
           accept=".jpg,.jpeg,.png,.webp"
           required>

    <button type="submit" class="detail-button">
        Guardar Evento
    </button>

    <a href="{{ route('events.index') }}"
       class="detail-button">
        Cancelar
    </a>

</form>

@if($errors->any())
    <div class="form-errors">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@endsection
