<?php

declare(strict_types=1);

namespace App;

interface ShippingService
{
    public function getShippingCosts(string $countryCode, float $subtotal): float;
}
