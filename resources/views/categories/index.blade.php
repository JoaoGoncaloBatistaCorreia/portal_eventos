@extends('layouts.portal_eventos')

@section('content')

@include('events.highlight')
<h1>Categorias de Eventos</h1>
<p>Escolhe uma categoria para veres os seus eventos.</p>

@if(session('success'))
    <p class="alert-success" role="status">{{ session('success') }}</p>
@endif
@if(session('error'))
    <p class="alert-error" role="alert">{{ session('error') }}</p>
@endif

@auth
    @if(auth()->user()->isAdmin)
        <p><a class="detail-button" href="{{ route('categories.create') }}">+ Adicionar Categoria</a></p>
    @endif
@endauth

<div class="category-grid">
    @forelse($categories as $category)
        <article class="category-card">
            <h2>{{ $category->Name }}</h2>
            <p>{{ $category->events_count }} evento(s)</p>
            <div class="event-actions">
                <a class="detail-button" href="{{ route('categories.events', $category) }}">Ver Eventos</a>
                @auth
                    @if(auth()->user()->isAdmin)
                        <a class="detail-button" href="{{ route('categories.edit', $category) }}">Editar</a>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}"
                              onsubmit="return confirm('Tens a certeza de que queres eliminar esta categoria?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-button">Eliminar</button>
                        </form>
                    @endif
                @endauth
            </div>
        </article>
    @empty
        <p>Ainda não existem categorias.</p>
    @endforelse
</div>
@endsection
