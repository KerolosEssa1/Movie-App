<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActorMovieSeeder extends Seeder
{
    public function run(): void
    {
        $cast = [

            'The Hangover' => [
                'Bradley Cooper',
                'Zach Galifianakis',
            ],

            'Home Alone' => [
                'Macaulay Culkin',
                'Joe Pesci',
            ],

            'The Mask' => [
                'Jim Carrey',
                'Cameron Diaz',
            ],

            "Mr. Bean's Holiday" => [
                'Rowan Atkinson',
                'Willem Dafoe',
            ],

            'Yes Man' => [
                'Jim Carrey',
                'Zooey Deschanel',
                'Bradley Cooper',
            ],

            'John Wick' => [
                'Keanu Reeves',
                'Willem Dafoe',
            ],

            'The Dark Knight' => [
                'Christian Bale',
                'Heath Ledger',
                'Morgan Freeman',
            ],

            'The Matrix' => [
                'Keanu Reeves',
                'Laurence Fishburne',
                'Carrie-Anne Moss',
            ],

            'Gladiator' => [
                'Russell Crowe',
                'Joaquin Phoenix',
            ],

            'Mad Max: Fury Road' => [
                'Tom Hardy',
                'Charlize Theron',
            ],

            'Your Name' => [
                'Ryunosuke Kamiki',
                'Mone Kamishiraishi',
            ],

            'Spirited Away' => [
                'Rumi Hiiragi',
                'Miyu Irino',
            ],

            'A Silent Voice' => [
                'Miyu Irino',
                'Saori Hayami',
            ],

            'Weathering with You' => [
                'Kotaro Daigo',
                'Nana Mori',
            ],

            'Demon Slayer: Mugen Train' => [
                'Natsuki Hanae',
                'Akari Kito',
                'Satoshi Hino',
            ],
        ];
        
        $movies = DB::table('movies')->pluck('id', 'title');

        $actors = DB::table('actors')->pluck('id', 'name');

        foreach ($cast as $movieTitle => $actorNames) {
            foreach ($actorNames as $actorName) {
                DB::table('actor_movie')->insertOrIgnore([
                    'movie_id' => $movies[$movieTitle],
                    'actor_id' => $actors[$actorName],
                ]);
            }
        }
    }
}