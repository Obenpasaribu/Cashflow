<?php

namespace Database\Factories;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition()
    {
        return [
            'user_id' => null, // should be set when creating
            'title' => $this->faker->sentence(3),
            'notes' => $this->faker->paragraph(),
            'amount' => $this->faker->randomFloat(2, 1000, 1000000),
            'currency' => 'IDR',
            'date' => $this->faker->date(),
            'category' => $this->faker->randomElement(['income','expense','transfer','other']),
            'receipt' => null,
            'is_settled' => $this->faker->boolean(70),
        ];
    }
}
