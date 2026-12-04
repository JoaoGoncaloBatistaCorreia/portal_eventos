@extends('layouts.portal_eventos')

@section('content')
@include('events.highlight')
<div class="section-heading">
    <p class="eyebrow">Explora por categoria</p>
    <h1>Categoria: {{ $category->Name }}</h1>
    <p>Eventos da categoria selecionada.</p>
</div>
@if($events->first()?->img)
    <img class="event-image" src="{{ asset($events->first()->img) }}" alt="{{ $category->Name }}">
@endif
<p><a href="{{ route('categories.index') }}" class="detail-button button-secondary">Todas as Categorias</a></p>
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
                <p class="category-label">{{ $category->Name }}</p>
                <h2><a href="{{ route('events.show', $event) }}">{{ $event->Name }}</a></h2>
                <p class="event-description">{{ $event->Description }}</p>
                <div class="event-meta">
                    <p><strong>Data:</strong> {{ $event->event_date?->format('d/m/Y H:i') }}</p>
                    <p><strong>Local:</strong> {{ $event->Location }}</p>
                </div>
                <h3>{{ number_format((float) $event->Cost, 2, ',', '.') }} €</h3>
                <div class="event-actions">
                    <a class="detail-button" href="{{ route('events.show', $event) }}">Ver Detalhes</a>
                </div>
            </div>
        </article>
    @empty
        <p>Não existem eventos nesta categoria.</p>
    @endforelse
</div>
@endsection
