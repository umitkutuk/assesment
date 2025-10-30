<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Http\Requests\StoreOrderRequest;
use App\Services\Discounts\DiscountService;
use App\Http\Resources\OrderResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(
        protected DiscountService $discountService
    )
    {}

    /**
     * @param StoreOrderRequest $request
     * @return JsonResponse|OrderResource
     */
    public function store(StoreOrderRequest $request)
    {
        $customerId = $request->validated('customer_id');
        $inputItems = $request->validated('items');

        $customer = Customer::findOrFail($customerId);

        // Transaction
        return DB::transaction(function () use ($customer, $inputItems) {

            $order = new Order(['customer_id' => $customer->id]);
            $order->total = 0;
            $order->grand_total = 0;

            $orderItems = collect();
            $totalAmount = 0;

            foreach ($inputItems as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);

                $priceFromDb = $product->price;

                // Stok Kontrolü
                if ($product->stock < $itemData['quantity']) {
                    throw new \Exception("Ürün ID: {$product->id} için yeterli stok yok. ({$product->stock} adet mevcut)");
                }

                $subtotal = $priceFromDb * $itemData['quantity'];
                $totalAmount += $subtotal;

                $orderItem = [
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $priceFromDb,
                    'subtotal' => $subtotal,
                ];

                $orderItems->push(new \App\Models\OrderItem($orderItem));
            }

            $order->total = round($totalAmount, 2);
            $order->grand_total = round($totalAmount, 2);
            $order->setRelation('customer', $customer);
            $order->setRelation('items', $orderItems);

            // İndirimleri kontrol ey
            $finalOrder = $this->discountService->calculateDiscounts($order);

            $finalOrder->save();

            // Güncellemeler
            foreach ($orderItems as $item) {
                $item->order_id = $finalOrder->id;
                $item->save();

                Product::where('id', $item->product_id)
                    ->decrement('stock', $item->quantity);
            }

            // Müşteri cirosu güncelleme
            $customer->increment('revenue', $finalOrder->grand_total);

            $finalOrder->setRelation('items', $orderItems);

            return $finalOrder;
        });

        return (new OrderResource($finalOrder))
            ->response()
            ->setStatusCode(201);
    }
}
