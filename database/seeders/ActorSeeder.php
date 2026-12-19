<?php

namespace Database\Seeders;

use App\Models\Actor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $actors = [

            // Comedy Actors

            ['name' => 'Bradley Cooper', 'birthday' => '1975-01-05'],
            ['name' => 'Zach Galifianakis', 'birthday' => '1969-10-01'],
            ['name' => 'Macaulay Culkin', 'birthday' => '1980-08-26'],
            ['name' => 'Joe Pesci', 'birthday' => '1943-02-09'],
            ['name' => 'Jim Carrey', 'birthday' => '1962-01-17'],
            ['name' => 'Cameron Diaz', 'birthday' => '1972-08-30'],
            ['name' => 'Rowan Atkinson', 'birthday' => '1955-01-06'],
            ['name' => 'Willem Dafoe', 'birthday' => '1955-07-22'],
            ['name' => 'Zooey Deschanel', 'birthday' => '1980-01-17'],

            // Action Actors

            ['name' => 'Keanu Reeves', 'birthday' => '1964-09-02'],
            ['name' => 'Christian Bale', 'birthday' => '1974-01-30'],
            ['name' => 'Heath Ledger', 'birthday' => '1979-04-04'],
            ['name' => 'Morgan Freeman', 'birthday' => '1937-06-01'],
            ['name' => 'Laurence Fishburne', 'birthday' => '1961-07-30'],
            ['name' => 'Carrie-Anne Moss', 'birthday' => '1967-08-21'],
            ['name' => 'Russell Crowe', 'birthday' => '1964-04-07'],
            ['name' => 'Joaquin Phoenix', 'birthday' => '1974-10-28'],
            ['name' => 'Tom Hardy', 'birthday' => '1977-09-15'],
            ['name' => 'Charlize Theron', 'birthday' => '1975-08-07'],

            // Anime Voice Actors

            ['name' => 'Ryunosuke Kamiki', 'birthday' => '1993-05-19'],
            ['name' => 'Mone Kamishiraishi', 'birthday' => '1998-01-27'],
            ['name' => 'Rumi Hiiragi', 'birthday' => '1987-08-01'],
            ['name' => 'Miyu Irino', 'birthday' => '1988-02-19'],
            ['name' => 'Saori Hayami', 'birthday' => '1991-05-29'],
            ['name' => 'Kotaro Daigo', 'birthday' => '2000-09-01'],
            ['name' => 'Nana Mori', 'birthday' => '2001-08-31'],
            ['name' => 'Natsuki Hanae', 'birthday' => '1991-06-26'],
            ['name' => 'Akari Kito', 'birthday' => '1994-10-16'],
            ['name' => 'Satoshi Hino', 'birthday' => '1978-08-04'],
        ];

        Actor::insert($actors);
      
    }
}
