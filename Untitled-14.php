<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Order;

class UserOrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Raúl Martínez', 'email' => 'raul@mail.com', 'phone' => '111111111'],
            ['name' => 'Rosa García', 'email' => 'rosa@mail.com', 'phone' => '222222222'],
            ['name' => 'Juan Pérez', 'email' => 'juan@mail.com', 'phone' => '333333333'],
            ['name' => 'María López', 'email' => 'maria@mail.com', 'phone' => '444444444'],
            ['name' => 'Carlos Ruiz', 'email' => 'carlos@mail.com', 'phone' => '555555555'],
        ];

        foreach ($users as $data) {
            $user = User::create($data);

            // Insertar 2 pedidos por usuario
            Order::create([
                'user_id' => $user->id,
                'product' => 'Teclado',
                'quantity' => rand(1, 3),
                'total' => rand(100, 250),
            ]);

            Order::create([
                'user_id' => $user->id,
                'product' => 'Mouse',
                'quantity' => rand(1, 3),
                'total' => rand(150, 400),
            ]);
        }
    }
}
