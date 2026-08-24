<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Copy;
use App\Models\Editorial;
use App\Models\User;
use App\Models\Package;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $authors = author::create([
            'Nombre' => 'Edgar Alan Poe',
            'Celular' => 'Bogota',
        ]);
  
        $users = user::create([
            'Nombre' => ' Pedro',
            'direccion' => 'CLL 19 #28-30',
            'Celular' => '3148744839',
        ]);

 }
 }