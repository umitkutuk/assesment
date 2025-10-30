<?php

namespace App\Services\Discounts;

use App\Models\Order;
use App\Strategies\Discounts\DiscountStrategy;

class DiscountService
{
    protected array $strategies = [];

    public function __construct() {
        $this->strategies = [
            //Toplam 1000TL ve üzerinde alışveriş yapan bir müşteri, siparişin tamamından %10 indirim kazanır.
            new \App\Strategies\Discounts\RevenueDiscount(),
            //2 ID'li kategoriye ait bir üründen 6 adet satın alındığında, bir tanesi ücretsiz olarak verilir.
            new \App\Strategies\Discounts\Category2Discount(),
            //1 ID'li kategoriden iki veya daha fazla ürün satın alındığında, en ucuz ürüne %20 indirim yapılır.
            new \App\Strategies\Discounts\Category1Discount(),
        ];
    }

    /**
     * @param Order $order
     * @return Order
     */
    public function calculateDiscounts(Order $order): Order
    {
        $potentialDiscounts = [];

        foreach ($this->strategies as $strategy) {
            $result = $strategy->apply($order);

            if ($result['discountAmount'] > 0) {
                $potentialDiscounts[] = $result;
            }
        }

        $totalDiscount = 0;
        $appliedReasons = [];

        foreach ($potentialDiscounts as $discount) {
            $totalDiscount += $discount['discountAmount'];
            $appliedReasons[] = $discount['reason'];
        }

        $order->discounts_applied = $appliedReasons;
        $order->discount_total = $totalDiscount;
        $order->grand_total = $order->total - $totalDiscount;

        return $order;
    }
}
