<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // 5.4.2 — Apenas compras do utilizador autenticado
    public function index(Request $request)
    {
        abort_if((bool) $request->user()->isAdmin, 403);

        $tickets = Ticket::with(['event.category'])
            ->where('client_id', $request->user()->id)
            ->orderByDesc('date')
            ->get();

        return view('tickets.index', compact('tickets'));
    }

    // 5.4.1 — Registar a compra do evento selecionado
    public function store(Request $request, Event $event)
    {
        // Na ficha, as compras são efetuadas por clientes; o admin gere eventos/categorias.
        abort_if((bool) $request->user()->isAdmin, 403);

        $ticket = new Ticket();
        $ticket->client_id = $request->user()->id;
        $ticket->event_id = $event->id;
        $ticket->date = now();
        $ticket->save();

        return redirect()->route('tickets.index')
            ->with('success', 'Bilhete comprado com sucesso!');
    }
}
