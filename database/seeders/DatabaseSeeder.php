<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $items = [
        ['workshop' => 'Доменный цех', 'name' => 'Доменная печь', 'inventory' => '001101'],
        ['workshop' => 'Доменный цех', 'name' => 'Ленточный конвейер', 'inventory' => '010342'],
        ['workshop' => 'Сталеплавильный цех', 'name' => 'Конвертер', 'inventory' => '002205'],
         ['workshop' => 'Сталеплавильный цех', 'name' => 'Мостовой кран', 'inventory' => '001877'],
        ['workshop' => 'Прокатный цех', 'name' => 'Прокатный стан', 'inventory' => '004512'],
         ['workshop' => 'Литейный цех', 'name' => 'Мостовой кран', 'inventory' => '005910'],
        ];

        foreach ($items as $item) {
        \App\Models\Equipment::firstOrCreate(['inventory' => $item['inventory']], $item);
        }
        foreach(Status::TITLES as $title){
            Status::firstOrCreate(['title' => $title]);
        }
        // User::factory(10)->create();

         User::firstOrNew(['login' => 'administrator'])->forceFill([
        'lastname' => 'Администратор',
        'name' => 'SteeLine',
        'tel' => '+70000000000',
        'email' => 'admin@medline.local',
        'password' => 'administrator',
        'role' => 'admin',
        'email_verified_at' => now(),
    ])->save();

    }
}
