<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    // GET /events
    public function index(Request $request)
    {
        $sort = $request->query('sort') === 'desc' ? 'desc' : 'asc';
        $events = Event::with('category')->orderBy('Name', $sort)->get();

        return view('events.index', compact('events', 'sort'));
    }

    // GET /events/create
    public function create()
    {
        abort_unless(auth()->user()?->isAdmin, 403);

        $categories = Category::orderBy('Name')->get();

        return view('events.create', compact('categories'));
    }

    // POST /events
    public function store(Request $request)
    {
        abort_unless($request->user()?->isAdmin, 403);

        $data = $request->validate([
            'Name' => ['required', 'string', 'min:3', 'max:255'],
            'Description' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'Location' => ['required', 'string', 'max:255'],
            'Cost' => ['required', 'numeric', 'min:0.01'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'img' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], $this->validationMessages());

        $imagePath = $this->uploadImage($request);

        $event = new Event();
        $event->Name = $data['Name'];
        $event->Description = $data['Description'];
        $event->event_date = $data['event_date'];
        $event->Location = $data['Location'];
        $event->Cost = $data['Cost'];
        $event->category_id = $data['category_id'];
        $event->owner_id = $request->user()->id;
        $event->img = $imagePath;
        $event->save();

        return redirect()->route('events.index')
            ->with('success', 'Evento criado com sucesso!');
    }

    // GET /events/{event}
    public function show(Event $event)
    {
        $event->load('category');

        return view('events.show', compact('event'));
    }

    // GET /events/{event}/edit
    public function edit(Event $event)
    {
        abort_unless(auth()->user()?->isAdmin, 403);

        $categories = Category::orderBy('Name')->get();

        return view('events.edit', compact('event', 'categories'));
    }

    // PUT /events/{event}
    public function update(Request $request, Event $event)
    {
        abort_unless($request->user()?->isAdmin, 403);

        $data = $request->validate([
            'Name' => ['required', 'string', 'min:3', 'max:255'],
            'Description' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'Location' => ['required', 'string', 'max:255'],
            'Cost' => ['required', 'numeric', 'min:0.01'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            // A imagem é opcional ao editar: mantém a atual se não escolheres outra.
            'img' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], $this->validationMessages());

        $oldImage = $event->img;
        $newImage = null;

        if ($request->hasFile('img')) {
            $newImage = $this->uploadImage($request);
        }

        $event->Name = $data['Name'];
        $event->Description = $data['Description'];
        $event->event_date = $data['event_date'];
        $event->Location = $data['Location'];
        $event->Cost = $data['Cost'];
        $event->category_id = $data['category_id'];

        if ($newImage !== null) {
            $event->img = $newImage;
        }

        $event->save();

        // Não apaga imagens originais dos seeders, como /img/1.jpg.
        if ($newImage !== null) {
            $this->deleteUploadedImage($oldImage);
        }

        return redirect()->route('events.show', $event)
            ->with('success', 'Evento atualizado com sucesso!');
    }

    // DELETE /events/{event}
    public function destroy(Event $event)
    {
        abort_unless(auth()->user()?->isAdmin, 403);

        // Preservar compras e evitar falhas de integridade referencial.
        if (Ticket::where('event_id', $event->id)->exists()) {
            return redirect()->route('events.index')
                ->with('error', 'Não podes eliminar um evento que já tem bilhetes associados.');
        }

        $oldImage = $event->img;
        $event->delete();
        $this->deleteUploadedImage($oldImage);

        return redirect()->route('events.index')
            ->with('success', 'Evento eliminado com sucesso!');
    }

    private function validationMessages(): array
    {
        return [
            'Name.required' => 'Indica o nome do evento.',
            'Name.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'Description.required' => 'Indica a descrição do evento.',
            'event_date.required' => 'Indica a data do evento.',
            'event_date.date' => 'Indica uma data válida.',
            'Location.required' => 'Indica o local do evento.',
            'Cost.min' => 'O preço do bilhete deve ser superior a zero.',
            'category_id.exists' => 'Escolhe uma categoria válida.',
            'img.required' => 'Escolhe uma imagem para o evento.',
            'img.image' => 'O ficheiro deve ser uma imagem.',
            'img.mimes' => 'A imagem deve ser JPG, PNG ou WEBP.',
            'img.max' => 'A imagem não pode ultrapassar 2 MB.',
        ];
    }

    // Por defeito, guarda localmente, tal como o projeto da aula.
    // Se configurado, envia a imagem para o Cloudinary no servidor.
    private function uploadImage(Request $request): string
    {
        $file = $request->file('img');
        $cloud = config('services.cloudinary');

        if (!$cloud['name'] || !$cloud['key'] || !$cloud['secret']) {
            return '/storage/' . $file->store('events', 'public');
        }

        $timestamp = time();
        $signature = sha1('timestamp=' . $timestamp . $cloud['secret']);
        try {
            $response = Http::timeout(30)
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post('https://api.cloudinary.com/v1_1/' . $cloud['name'] . '/image/upload', [
                    'api_key' => $cloud['key'],
                    'timestamp' => $timestamp,
                    'signature' => $signature,
                ]);
            if ($response->successful() && $response->json('secure_url')) {
                return $response->json('secure_url');
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            // Apresentar um erro no formulário, sem expor credenciais.
        }
        throw ValidationException::withMessages(['img' => 'Não foi possível enviar a imagem para o Cloudinary.']);
    }

    // Remove apenas imagens carregadas pela aplicação para o disco público.
    private function deleteUploadedImage(?string $image): void
    {
        if ($image && str_starts_with($image, '/storage/events/')) {
            Storage::disk('public')->delete(substr($image, strlen('/storage/')));
        }
    }
}
