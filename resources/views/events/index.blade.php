@extends('layouts.portal_eventos')

@section('content')
@include('events.highlight')

<div class="section-heading">
    <p class="eyebrow">Descobre a Madeira</p>
    <h1>Eventos Disponíveis</h1>
    <p>Conhece os nossos eventos e compra o teu bilhete.</p>
</div>

@if(session('error'))
    <p class="alert-error" role="alert">{{ session('error') }}</p>
@endif
@if(session('success'))
    <p class="alert-success" role="status">{{ session('success') }}</p>
@endif

<div class="list-toolbar">
    <div class="sort-buttons">
        <span>Ordenar:</span>
        <a class="detail-button button-secondary" href="{{ route('events.index', ['sort' => 'asc']) }}" @if($sort === 'asc') aria-current="true" @endif>A–Z</a>
        <a class="detail-button button-secondary" href="{{ route('events.index', ['sort' => 'desc']) }}" @if($sort === 'desc') aria-current="true" @endif>Z–A</a>
    </div>
    @auth
        @if(auth()->user()->isAdmin)
            <a href="{{ route('events.create') }}" class="detail-button">+ Adicionar Evento</a>
        @endif
    @endauth
</div>

<div class="events-grid">
    @forelse($events as $event)
        <article class="event-card">
            <a class="card-media" href="{{ route('events.show', $event) }}" aria-label="Ver detalhes de {{ $event->Name }}">
                @if($event->img)
                    <img src="{{ asset($event->img) }}" alt="{{ $event->Name }}" loading="lazy">
                @else
                    <div class="event-placeholder">Sem imagem</div>
                @endif
            </a>
            <div class="event-card-body">
                <p class="category-label">{{ $event->category?->Name ?? 'Sem categoria' }}</p>
                <h2><a href="{{ route('events.show', $event) }}">{{ $event->Name }}</a></h2>
                <p class="event-description">{{ $event->Description }}</p>
                <div class="event-meta">
                    <p><strong>Data:</strong> {{ $event->event_date?->format('d/m/Y H:i') }}</p>
                    <p><strong>Local:</strong> {{ $event->Location }}</p>
                </div>
                <h3>{{ number_format((float) $event->Cost, 2, ',', '.') }} €</h3>
                <div class="event-actions">
                    <a href="{{ route('events.show', $event) }}" class="detail-button">Ver Detalhes</a>
                    @auth
                        @if(auth()->user()->isAdmin)
                            <a href="{{ route('events.edit', $event) }}" class="detail-button button-secondary">Editar</a>
                            <form method="POST" action="{{ route('events.destroy', $event) }}"
                                  onsubmit="return confirm('Tens a certeza de que queres eliminar este evento?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">Eliminar</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        </article>
    @empty
        <p>Ainda não existem eventos disponíveis.</p>
    @endforelse
</div>
@endsection
