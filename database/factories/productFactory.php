<?php

namespace Database\Factories;


use App\Models\Product;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\=product>
 */
class productFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=>fake()->text(30),
            'description'=>fake()->text(),
            'price'=>fake()->numberBetween(500,1000),
            // 'code'=>trim(" ",strtolower (fake()->unique()->text(16))),
            'code' => str_replace(" ","",strtolower(fake()->unique()->text(16))),
            'image'=>"https://placehold.co/600x400",
          "user_id" => rand(1, \App\Models\User::count())


        ];
    }
}
