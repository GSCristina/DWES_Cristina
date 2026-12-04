<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class ComicFactory extends Factory {
    public function definition(): array {
        return ['title'=>'Comic '.$this->faker->words(3,true),
            'author'=>$this->faker->name(), 'publisher'=>$this->faker->company(),
            'year'=>$this->faker->numberBetween(1950,2026),
            'stock'=>$this->faker->numberBetween(0,20)];
    }
}