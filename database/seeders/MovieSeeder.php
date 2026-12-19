<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $movies = [

            // ========================
            // Comedy Movies
            // ========================

            [
                'title' => 'The Hangover',
                'description' => 'Three friends wake up in Las Vegas with no memory of the previous night and must find their missing friend before his wedding.',
                'year' => 2009,
                'director' => 'Todd Phillips',
                'genres' => ['Comedy'],
            ],
            [
                'title' => 'Home Alone',
                'description' => 'A young boy accidentally left home alone during Christmas must protect his house from two burglars.',
                'year' => 1990,
                'director' => 'Chris Columbus',
                'genres' => ['Comedy', 'Family'],
            ],
            [
                'title' => 'The Mask',
                'description' => 'A shy bank employee discovers a mysterious mask that transforms him into a wild and powerful character.',
                'year' => 1994,
                'director' => 'Chuck Russell',
                'genres' => ['Comedy', 'Fantasy'],
            ],
            [
                'title' => "Mr. Bean's Holiday",
                'description' => 'Mr. Bean travels to France for a holiday and accidentally creates chaos throughout his journey.',
                'year' => 2007,
                'director' => 'Steve Bendelack',
                'genres' => ['Comedy', 'Family', 'Adventure'],
            ],
            [
                'title' => 'Yes Man',
                'description' => 'A man decides to change his life by saying yes to every opportunity that comes his way.',
                'year' => 2008,
                'director' => 'Peyton Reed',
                'genres' => ['Comedy', 'Romance'],
            ],

            // ========================
            // Action Movies
            // ========================

            [
                'title' => 'John Wick',
                'description' => 'A retired assassin returns to the criminal underworld seeking revenge against those who took everything from him.',
                'year' => 2014,
                'director' => 'Chad Stahelski',
                'genres' => ['Action', 'Crime', 'Thriller'],
            ],
            [
                'title' => 'The Dark Knight',
                'description' => 'Batman faces the Joker, a criminal mastermind who threatens to destroy Gotham City through chaos.',
                'year' => 2008,
                'director' => 'Christopher Nolan',
                'genres' => ['Action', 'Crime', 'Drama'],
            ],
            [
                'title' => 'The Matrix',
                'description' => 'A computer hacker discovers that reality is a simulation controlled by intelligent machines.',
                'year' => 1999,
                'director' => 'Lana Wachowski, Lilly Wachowski',
                'genres' => ['Action', 'Sci-Fi'],
            ],
            [
                'title' => 'Gladiator',
                'description' => 'A betrayed Roman general becomes a gladiator and seeks revenge against the emperor who destroyed his family.',
                'year' => 2000,
                'director' => 'Ridley Scott',
                'genres' => ['Action', 'Adventure', 'Drama'],
            ],
            [
                'title' => 'Mad Max: Fury Road',
                'description' => 'In a post-apocalyptic world, Max joins Furiosa in a dangerous escape across the desert.',
                'year' => 2015,
                'director' => 'George Miller',
                'genres' => ['Action', 'Adventure', 'Sci-Fi'],
            ],

            // ========================
            // Anime Movies
            // ========================

            [
                'title' => 'Your Name',
                'description' => 'Two teenagers living in different parts of Japan mysteriously begin switching bodies.',
                'year' => 2016,
                'director' => 'Makoto Shinkai',
                'genres' => ['Anime', 'Romance', 'Fantasy'],
            ],
            [
                'title' => 'Spirited Away',
                'description' => 'A young girl enters a mysterious spirit world and must find a way to rescue her parents.',
                'year' => 2001,
                'director' => 'Hayao Miyazaki',
                'genres' => ['Anime', 'Adventure', 'Fantasy'],
            ],
            [
                'title' => 'A Silent Voice',
                'description' => 'A former school bully seeks forgiveness from a deaf girl he mistreated during childhood.',
                'year' => 2016,
                'director' => 'Naoko Yamada',
                'genres' => ['Anime', 'Drama'],
            ],
            [
                'title' => 'Weathering with You',
                'description' => 'A teenage runaway meets a girl who possesses the mysterious ability to control the weather.',
                'year' => 2019,
                'director' => 'Makoto Shinkai',
                'genres' => ['Anime', 'Romance', 'Fantasy'],
            ],
            [
                'title' => 'Demon Slayer: Mugen Train',
                'description' => 'Tanjiro and his companions join the Flame Hashira to investigate mysterious disappearances aboard a train.',
                'year' => 2020,
                'director' => 'Haruo Sotozaki',
                'genres' => ['Anime', 'Action', 'Fantasy'],
            ],
        ];

        foreach ($movies as $movie) {
            DB::table('movies')->updateOrInsert(
                [
                    'slug' => Str::slug($movie['title']),
                    'poster_image' => 'https://via.placeholder.com/300x450.png?text=' . urlencode($movie['title']),
                ],
                [
                    'title' => $movie['title'],
                    'description' => $movie['description'],
                    'year' => $movie['year'],
                    'director' => $movie['director'],
                    'genres' => json_encode($movie['genres']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

    }
}
