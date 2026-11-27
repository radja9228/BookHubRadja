<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'id' => 'BH-884291', 'customer_name' => 'Alya Putri', 'customer_email' => 'alya.putri@email.com',
                'status' => 'completed', 'payment_method' => 'card_test',
                'items' => [
                    ['isbn' => '978-602-1111-001', 'quantity' => 1],
                    ['isbn' => '978-602-1111-005', 'quantity' => 1],
                ],
            ],
            [
                'id' => 'BH-884290', 'customer_name' => 'Bima Santoso', 'customer_email' => 'bima.santoso@email.com',
                'status' => 'processing', 'payment_method' => 'cod',
                'items' => [
                    ['isbn' => '978-602-1111-005', 'quantity' => 1],
                ],
            ],
            [
                'id' => 'BH-884289', 'customer_name' => 'Citra Lestari', 'customer_email' => 'citra.lestari@email.com',
                'status' => 'pending', 'payment_method' => 'bank',
                'items' => [
                    ['isbn' => '978-602-1111-003', 'quantity' => 1],
                    ['isbn' => '978-602-1111-007', 'quantity' => 3],
                ],
            ],
            [
                'id' => 'BH-884288', 'customer_name' => 'Dimas Pratama', 'customer_email' => 'dimas.pratama@email.com',
                'status' => 'cancelled', 'payment_method' => 'card_test',
                'items' => [
                    ['isbn' => '978-602-1111-007', 'quantity' => 1],
                ],
            ],
            [
                'id' => 'BH-884287', 'customer_name' => 'Nadia Rahma', 'customer_email' => 'nadia.rahma@email.com',
                'status' => 'completed', 'payment_method' => 'cod',
                'items' => [
                    ['isbn' => '978-602-1111-004', 'quantity' => 1],
                    ['isbn' => '978-602-1111-012', 'quantity' => 1],
                ],
            ],
        ];

        foreach ($orders as $data) {
            $order = Order::updateOrCreate(
                ['id' => $data['id']],
                [
                    'customer_name' => $data['customer_name'],
                    'customer_email' => $data['customer_email'],
                    'customer_phone' => '+62 812 0000 0000',
                    'shipping_address1' => 'Jl. Membaca No. 17',
                    'shipping_city' => 'Jakarta',
                    'shipping_state' => 'DKI Jakarta',
                    'shipping_postal_code' => '10110',
                    'payment_method' => $data['payment_method'],
                    'status' => $data['status'],
                ]
            );

            $order->items()->delete();

            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $book = \App\Models\Book::where('isbn', $item['isbn'])->firstOrFail();
                $order->items()->create([
                    'book_id' => $book->id,
                    'book_title' => $book->title,
                    'price' => $book->price,
                    'quantity' => $item['quantity'],
                ]);
                $subtotal += $book->price * $item['quantity'];
            }

            $shipping = $subtotal >= 200000 ? 0 : 15000;
            $order->update([
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'total' => $subtotal + $shipping,
            ]);
        }
    }
}
