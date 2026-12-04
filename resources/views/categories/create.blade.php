@extends('layouts.portal_eventos')

@section('content')
<h1>Adicionar Categoria</h1>

@if($errors->any())
    <div class="form-errors" role="alert">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('categories.store') }}" class="event-form">
    @csrf
    <label for="Name">Nome da Categoria</label>
    <input type="text" name="Name" id="Name" maxlength="255" value="{{ old('Name') }}" required>
    <div class="form-actions">
        <button type="submit" class="detail-button">Guardar Categoria</button>
        <a href="{{ route('categories.index') }}" class="detail-button button-secondary">Cancelar</a>
    </div>
</form>
@endsection
