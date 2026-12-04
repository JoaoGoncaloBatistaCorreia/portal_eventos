@extends('layouts.portal_eventos')

@section('content')
<h1>Editar Evento</h1>
<p>Altera os dados de <strong>{{ $event->Name }}</strong>.</p>

@if($errors->any())
    <div class="form-errors" role="alert">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form class="event-form" method="POST"
      action="{{ route('events.update', $event) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label for="Name">Nome do Evento</label>
    <input id="Name" type="text" name="Name" maxlength="255"
           value="{{ old('Name', $event->Name) }}" required>

    <label for="Description">Descrição</label>
    <textarea id="Description" name="Description" maxlength="255"
              required>{{ old('Description', $event->Description) }}</textarea>

    <label for="Cost">Preço do bilhete (€)</label>
    <input id="Cost" type="number" name="Cost" min="0.01" step="0.01"
           value="{{ old('Cost', $event->Cost) }}" required>

    <label for="event_date">Data e hora do evento</label>
    <input id="event_date" type="datetime-local" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d\TH:i')) }}" required>

    <label for="Location">Local</label>
    <input id="Location" type="text" name="Location" maxlength="255" value="{{ old('Location', $event->Location) }}" required>

    <label for="category_id">Categoria</label>
    <select id="category_id" name="category_id" required>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                    @selected(old('category_id', $event->category_id) == $category->id)>
                {{ $category->Name }}
            </option>
        @endforeach
    </select>

    <label for="img">Substituir imagem (opcional)</label>
    @if($event->img)
        <p><img class="edit-preview" src="{{ asset($event->img) }}"
                alt="Imagem atual: {{ $event->Name }}"></p>
    @else
        <p>O evento não tem imagem disponível.</p>
    @endif
    <input id="img" type="file" name="img" accept=".jpg,.jpeg,.png,.webp">
    <p class="field-hint">Se não escolheres outra imagem, a atual é mantida.</p>

    <div class="form-actions">
        <button type="submit" class="detail-button">Guardar Alterações</button>
        <a class="detail-button button-secondary" href="{{ route('events.show', $event) }}">Cancelar</a>
    </div>
</form>
@endsection
