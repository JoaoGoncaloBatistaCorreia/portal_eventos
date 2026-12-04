<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed();
});

test('guests can see the public events and categories', function () {
    $event = Event::firstOrFail();
    $this->get(route('events.index'))->assertOk()->assertSee('Evento em Destaque')->assertSee($event->Name);
    $this->get(route('events.show', $event))->assertOk()->assertSee($event->Location);
    $this->get(route('categories.index'))->assertOk();
    $this->get(route('categories.events', $event->category))->assertOk()->assertSee($event->Name);
    $this->get(route('contact'))->assertOk();
    $this->post(route('tickets.store', $event))->assertRedirect(route('login'));
});

test('a customer can buy a ticket but cannot manage events', function () {
    $client = User::where('isAdmin', false)->firstOrFail();
    $event = Event::firstOrFail();
    $this->actingAs($client)->get(route('events.create'))->assertForbidden();
    $this->post(route('tickets.store', $event))->assertRedirect(route('tickets.index'));
    $this->assertDatabaseHas('tickets', ['client_id' => $client->id, 'event_id' => $event->id]);
    $this->get(route('tickets.index'))->assertOk()->assertSee($event->Name);
    $other = User::factory()->create();
    $this->actingAs($other)->get(route('tickets.index'))->assertOk()->assertSee('Ainda não compraste bilhetes.');
});

test('an administrator can create and edit events and categories but cannot buy tickets', function () {
    config(['services.cloudinary.name' => null]);
    Storage::fake('public');
    $admin = User::where('isAdmin', true)->firstOrFail();
    $this->actingAs($admin)->post(route('categories.store'), ['Name' => 'Exposições'])
        ->assertRedirect(route('categories.index'));
    $category = Category::where('Name', 'Exposições')->firstOrFail();
    $this->put(route('categories.update', $category), ['Name' => 'Arte'])->assertRedirect(route('categories.index'));
    $data = [
        'Name' => 'Exposição de Arte', 'Description' => 'Uma exposição de demonstração.',
        'Cost' => 10, 'event_date' => '2027-01-15T18:00', 'Location' => 'Funchal',
        'category_id' => $category->id,
        'img' => new UploadedFile(public_path('img/1.jpg'), 'foto.jpg', 'image/jpeg', null, true),
    ];
    $this->post(route('events.store'), $data)->assertSessionHasNoErrors()->assertRedirect(route('events.index'));
    $event = Event::where('Name', 'Exposição de Arte')->firstOrFail();
    Storage::disk('public')->assertExists(substr($event->img, strlen('/storage/')));
    unset($data['img']);
    $data['Name'] = 'Exposição Atualizada';
    $this->put(route('events.update', $event), $data)->assertSessionHasNoErrors()->assertRedirect(route('events.show', $event));
    $this->assertDatabaseHas('events', ['id' => $event->id, 'Name' => 'Exposição Atualizada']);
    $this->post(route('tickets.store', $event))->assertForbidden();
    $this->delete(route('events.destroy', $event))->assertRedirect(route('events.index'));
    $this->delete(route('categories.destroy', $category))->assertRedirect(route('categories.index'));
    $this->assertDatabaseMissing('events', ['id' => $event->id]);
    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});
