<?php

if (! function_exists('format_idr')) {
    function format_idr(int|float|null $amount): string
    {
        return 'Rp '.number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (! function_exists('shipping_cost')) {
    function shipping_cost(int $subtotal): int
    {
        return $subtotal >= 200000 ? 0 : 15000;
    }
}

if (! function_exists('payment_label')) {
    function payment_label(string $method): string
    {
        return match ($method) {
            'card_test' => 'Kartu Tes',
            'cod' => 'Bayar di Tempat',
            'bank' => 'Transfer Bank',
            default => $method,
        };
    }
}

if (! function_exists('status_label')) {
    function status_label(string $status): string
    {
        return match ($status) {
            'pending' => 'Menunggu',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'shipped' => 'Dikirim',
            'delivered' => 'Selesai',
            default => $status,
        };
    }
}
