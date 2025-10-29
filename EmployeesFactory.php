<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employees>
 */
class EmployeesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=>fake()->name(),
            'joining_date'=>fake()->date(),
            'designation'=>fake()->jobTitle(),
            'salary'=>fake()->randomFloat(2,30000,150000),
            'email'=>fake()->unique()->safeEmail(),
            'address'=>fake()->text(),
        ];
    }
}
