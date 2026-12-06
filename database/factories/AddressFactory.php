<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'label' => 'Home',
            'full_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '98'.fake()->numerify('########'),
            'address_line_1' => fake()->streetAddress(),
            'address_line_2' => 'Near Central Park',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'pin_code' => '560038',
            'country' => 'India',
            'is_default_shipping' => true,
            'is_default_billing' => true,
        ];
    }
}
