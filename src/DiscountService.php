<?php

declare(strict_types=1);

namespace App;

interface DiscountService
{
    public function getDiscount(float $subtotal): float;
}
