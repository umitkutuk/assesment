<?php

namespace App\Strategies\Discounts;

use App\Models\Order;

interface DiscountStrategy
{
    /**
     * @param Order $order
     * @return array
     */
    public function apply(Order $order): array;
}
