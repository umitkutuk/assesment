<?php

namespace App\Strategies\Discounts;

use App\Models\Order;
use App\Models\Product;

class Category1Discount implements DiscountStrategy
{
    /**
     * @param Order $order
     * @return array
     */
    public function apply(Order $order): array
    {
        $category1Items = $order->items->filter(function ($item) {
            //Uygulanan strategy ye göre yeri güncellenebilir
            $product = Product::find($item->product_id);

            return $product && $product->category_id == 1;
        });

        if ($category1Items->sum('quantity') < 2) {
            return $this->noDiscount();
        }

        $cheapestItem = $category1Items->sortBy('unit_price')->first();

        if (!$cheapestItem) {
            return $this->noDiscount();
        }

        $discountAmount = $cheapestItem->unit_price * 0.20;

        return [
            'discountAmount' => round($discountAmount, 2),
            'reason' => 'CATEGORY_1_20_PERCENT_DISCOUNT',
        ];
    }

    protected function noDiscount(): array
    {
        return [
            'discountAmount' => 0.0,
            'reason' => null,
        ];
    }
}
