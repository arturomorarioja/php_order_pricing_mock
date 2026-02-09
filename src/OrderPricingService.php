<?php

declare(strict_types=1);

namespace App;

final class OrderPricingService
{
    private DiscountService $discountService;
    private ShippingService $shippingService;

    public function __construct(DiscountService $discountService, ShippingService $shippingService)
    {
        $this->discountService = $discountService;
        $this->shippingService = $shippingService;
    }

    public function calculateTotal(string $countryCode, float $subtotal): float
    {
        $discount = $this->discountService->getDiscount($subtotal);
        $shippingCosts = $this->shippingService->getShippingCosts($countryCode, $subtotal);

        return $subtotal - $discount + $shippingCosts;
    }
}
