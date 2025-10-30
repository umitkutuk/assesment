<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customerId' => $this->customer_id,
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'total' => number_format($this->grand_total, 2, '.', ''),
            'discountTotal' => number_format($this->discount_total, 2, '.', ''),
            'discountsApplied' => $this->discounts_applied ?? [],
        ];
    }
}
