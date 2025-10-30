<?php

namespace App\Strategies\Discounts;

use App\Models\Order;
use App\Models\Product;

class Category2Discount implements DiscountStrategy
{
    /**
     * Kural: 2 ID'li kategoriye ait BİR ÜRÜNÜN adedi 6 ve katlarına ulaştığında,
     * her 6'lı set için 1 tanesi ücretsiz olarak verilir (Kalem bazlı indirim).
     *
     * @param Order $order
     * @return array
     */
    public function apply(Order $order): array
    {
        $totalDiscount = 0.00;

        foreach ($order->items as $item) {
            $product = Product::find($item->product_id);

            // Kontroller
            if ($product && $product->category_id == 2 && $item->quantity >= 6) {
                $numberOfSixPacks = intdiv($item->quantity, 6);
                $discountAmount = $numberOfSixPacks * (float)$item->unit_price;

                $totalDiscount += $discountAmount;
            }
        }

        return [
            'discountAmount' => (float) round($totalDiscount, 2),
            'reason' => 'CATEGORY_2_BUY_6_GET_1_FREE_PER_ITEM',
        ];
    }
}
