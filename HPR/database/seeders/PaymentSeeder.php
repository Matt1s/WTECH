<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Payment::create([
            'name' => 'Platbe kartou online',
            'price' => 0.00,
        ]);

        Payment::create([
            'name' => 'Prevod na ucet',
            'price' => 0.00,
        ]);

        Payment::create([
            'name' => 'Dobierka',
            'price' => 1.99,
        ]);
    }
}
