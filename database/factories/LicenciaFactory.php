<?php

namespace Database\Factories;

use App\Models\Licencia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Licencia>
 */
class LicenciaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array

    
    {
    return [
        'nombre_software'   => fake()->randomElement(['Office Pro', 'Photoshop', 'AutoCAD', 'IntelliJ IDEA', 'Windows Server', 'Visual Studio', 'Antivirus Plus', 'MATLAB']),
        'codigo_licencia'   => strtoupper(fake()->unique()->bothify('LIC-####-????')),
        'referencia_compra' => fake()->unique()->bothify('REF-########'),
        'fabricante'        => fake()->company(),
        'tipo_licencia'     => fake()->randomElement(['Perpetua', 'Suscripción', 'Educativa', 'Comercial']),
        'estado'            => fake()->randomElement(['Activa', 'Vencida', 'Suspendida', 'En renovación']),
        'fecha_vencimiento' => fake()->optional()->dateTimeBetween('now', '+2 years'),
    ];
    }
}
