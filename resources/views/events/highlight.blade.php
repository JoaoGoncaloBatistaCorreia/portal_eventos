@if($highlight)
    <section class="event-highlight" aria-label="Evento em destaque">
        <div class="event-highlight-copy">
            <p class="eyebrow">Evento em Destaque</p>
            <h2>{{ $highlight->Name }}</h2>
            <p class="highlight-meta">{{ $highlight->event_date?->format('d/m/Y H:i') }} — {{ $highlight->Location }}</p>
            <a class="detail-button" href="{{ route('events.show', $highlight) }}">Ver Detalhes</a>
        </div>
        <a class="highlight-media" href="{{ route('events.show', $highlight) }}" aria-label="Ver detalhes de {{ $highlight->Name }}">
            @if($highlight->img)
                <img src="{{ asset($highlight->img) }}" alt="{{ $highlight->Name }}">
            @else
                <div class="event-placeholder">Sem imagem</div>
            @endif
        </a>
    </section>
@endif
