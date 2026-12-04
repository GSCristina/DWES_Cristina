<?php
namespace Database\Seeders;
use App\Models\Comic;
use Illuminate\Database\Seeder;
class ComicSeeder extends Seeder {
    public function run(): void {
        Comic::factory()->create(['title'=>'Astérix el galo','author'=>'René Goscinny','publisher'=>'Dargaud','year'=>1961,'stock'=>5]);
        Comic::factory()->count(9)->create();
    }
}