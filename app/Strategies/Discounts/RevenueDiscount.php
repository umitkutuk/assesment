<?php

namespace App\Strategies\Discounts;

use App\Models\Order;

class RevenueDiscount implements DiscountStrategy
{
    /**
     * @param Order $order
     * @return array
     */
    public function apply(Order $order): array
    {
        if ($order->total >= 1000.00) {
            $discountAmount = $order->total * 0.10;

            return [
                'discountAmount' => round($discountAmount, 2),
                'reason' => 'ORDER_TOTAL_10_PERCENT_DISCOUNT',
            ];
        }

        return [
            'discountAmount' => 0.0,
            'reason' => null,
        ];
    }
}
