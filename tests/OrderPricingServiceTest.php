<?php

declare(strict_types=1);

namespace Tests;

use App\DiscountService;
use App\OrderPricingService;
use App\ShippingService;
use PHPUnit\Framework\TestCase;

final class OrderPricingServiceTest extends TestCase
{
    public function testCalculateTotalAppliesDiscountAndShippingCosts(): void
    {
        // Arrange
        $discountService = $this->createMock(DiscountService::class);
        $shippingService = $this->createMock(ShippingService::class);

        $discountService
            ->expects($this->once())
            ->method('getDiscount')
            ->with(500.0)
            ->willReturn(25.0);

        $shippingService
            ->expects($this->once())
            ->method('getShippingCosts')
            ->with('DK', 500.0)
            ->willReturn(49.0);

        $sut = new OrderPricingService($discountService, $shippingService);

        // Act
        $total = $sut->calculateTotal('DK', 500.0);

        // Assert
        $this->assertEquals(524.0, $total, '', 0.000001);
    }
}
