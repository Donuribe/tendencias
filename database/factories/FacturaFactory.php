<?php

namespace Database\Factories;

use App\Models\Factura;
use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Factura>
 */
class FacturaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'fecha' => $this->faker->date(),
            'cliente_id' => $this->faker->randomElement(\App\Models\Cliente::pluck('id')->toArray()),
            'tipopago' => $this->faker->randomElement(['contado', 'crédito']),
            'saldopendiente' => $this->faker->randomFloat(2, 0, 500),
            'total' => $this->faker->randomFloat(2, 100, 1000),
            'estado' => '1',
            'registradopor' => $this->faker->name(),
        ];
    }
}
