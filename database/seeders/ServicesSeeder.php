<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            ['name' => 'Corte Clásico o Moderno', 'duration_minutes' => 45, 'price' => 12000, 'description' => 'Corte adaptado a la forma de tu rostro, técnicas de tijera y máquina, lavado revitalizante y peinado profesional.'],
            ['name' => 'Afeitado Tradicional', 'duration_minutes' => 30, 'price' => 9000, 'description' => 'Ritual clásico con toallas calientes, aceites pre-afeitado esenciales, navaja libre y bálsamo calmante post-afeitado.'],
            ['name' => 'Combo Caballero (Corte + Barba)', 'duration_minutes' => 75, 'price' => 18000, 'description' => 'La experiencia completa de la casa. Cuidado integral para tu cabello y diseño especializado de barba con perfilado perfecto.'],
            ['name' => 'Diseño y Perfilado de Barba', 'duration_minutes' => 30, 'price' => 8000, 'description' => 'Arreglo de volumen, definición de líneas con navaja, aplicación de aceites hidratantes y cera para fijación natural.'],
            ['name' => 'Tratamiento Capilar & Masaje', 'duration_minutes' => 30, 'price' => 10000, 'description' => 'Exfoliación capilar profunda, mascarilla revitalizante y masaje relajante para estimular el cuero cabelludo.'],
            ['name' => 'Coloración & Camuflaje', 'duration_minutes' => 40, 'price' => 14000, 'description' => 'Técnica discreta para disimular canas en cabello o barba con un acabado sumamente natural y elegante.'],
        ]);
    }
}
