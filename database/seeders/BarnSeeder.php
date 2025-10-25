<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barn;
use App\Models\Line;

class BarnSeeder extends Seeder
{
    public function run(): void
    {
        for ($i=1; $i<=10; $i++){
            $barn = Barn::create(['name' => "Baris $i"]);
            foreach (['A','B','C','D'] as $ln){
                Line::create(['barn_id'=>$barn->id,'name'=>"Line $ln"]);
            }
        }
    }
}
