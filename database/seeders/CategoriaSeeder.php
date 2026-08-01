<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Desayuno',
                'descripcion' => 'Platillos para iniciar el día'
            ],
            [
                'nombre' => 'Almuerzo',
                'descripcion' => 'Menú principal'
            ],
            [
                'nombre' => 'Cena',
                'descripcion' => 'Platillos para la noche'
            ],
            [
                'nombre' => 'Especiales',
                'descripcion' => 'Platillos especiales'
            ]
        ];

        foreach ($categorias as $categoria) {
            Categoria::updateOrCreate(
                ['nombre' => $categoria['nombre']],
                ['descripcion' => $categoria['descripcion']]
            );
        }
    }
}