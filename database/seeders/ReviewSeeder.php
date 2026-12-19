<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [[
            "movie_id" => Movie::all()->random()->id,
            "user_id" => User::all()->random()->id,
            "rate" => fake()->numberBetween(5, 10),
            "status" => fake()->boolean(80)
                ? 'published'
                : 'pending',
        ],
        [
            "movie_id" => Movie::all()->random()->id,
            "user_id" => User::all()->random()->id,
            "rate" => fake()->numberBetween(5, 10),
            "status" => fake()->boolean(80)
                ? 'published'
                : 'pending',
        ],
        [
            "movie_id" => Movie::all()->random()->id,
            "user_id" => User::all()->random()->id,
            "rate" => fake()->numberBetween(5, 10),
            "status" => fake()->boolean(80)
                ? 'published'
                : 'pending',
        ]];

        Review::insert($reviews);
    }
}