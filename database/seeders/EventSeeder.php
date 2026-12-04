<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('events')->insert([
            'Name' => 'Concerto ao Vivo',
            'Description' => 'Uma noite de música ao vivo com artistas locais.',
            'event_date' => now()->addDays(14)->setTime(18, 0),
            'Location' => 'Funchal',
            'img' => '/img/1.jpg',
            'Cost' => 25.00,
            'owner_id' => 1,
            'category_id' => 1,
        ]);

        DB::table('events')->insert([
            'Name' => 'Festival de Verão',
            'Description' => 'Música e entretenimento ao ar livre.',
            'event_date' => now()->addDays(28)->setTime(18, 0),
            'Location' => 'Santa Cruz',
            'img' => '/img/2.jpg',
            'Cost' => 35.00,
            'owner_id' => 1,
            'category_id' => 2,
        ]);

        DB::table('events')->insert([
            'Name' => 'Noite de Teatro',
            'Description' => 'Uma sessão de teatro para toda a família.',
            'event_date' => now()->addDays(42)->setTime(18, 0),
            'Location' => 'Funchal',
            'img' => '/img/3.jpg',
            'Cost' => 15.00,
            'owner_id' => 1,
            'category_id' => 3,
        ]);

        DB::table('events')->insert([
            'Name' => 'Corrida na Madeira',
            'Description' => 'Evento desportivo para os amantes da corrida.',
            'event_date' => now()->addDays(56)->setTime(18, 0),
            'Location' => 'Machico',
            'img' => '/img/4.jpg',
            'Cost' => 12.00,
            'owner_id' => 1,
            'category_id' => 4,
        ]);

    }
}
