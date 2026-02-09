<?php

declare(strict_types=1);

namespace Tests;

use App\DiscountService;
use App\OrderPricingService;
use App\ShippingService;
use PHPUnit\Framework\TestCase;

final class OrderPricingServicePositiveTest extends TestCase
{
    /**
     * @dataProvider positiveCases
     */
    public function testCalculateTotalPositiveCases(
        string $countryCode,
        float $subtotal,
        float $discount,
        float $shippingCosts,
        float $expectedTotal
    ): void {
        // Arrange
        $discountService = $this->createMock(DiscountService::class);
        $shippingService = $this->createMock(ShippingService::class);

        $discountService
            ->expects($this->once())
            ->method('getDiscount')
            ->with($subtotal)
            ->willReturn($discount);

        $shippingService
            ->expects($this->once())
            ->method('getShippingCosts')
            ->with($countryCode, $subtotal)
            ->willReturn($shippingCosts);

        $sut = new OrderPricingService($discountService, $shippingService);

        // Act
        $total = $sut->calculateTotal($countryCode, $subtotal);

        // Assert
        $this->assertEquals($expectedTotal, $total, '', 0.000001);
    }

    public static function positiveCases(): array
    {
        return [
            ['DK', 500.0, 50.0, 50.0, 500.0],          // Equal discount and shipping costs
            ['DK', 500.0, 80.0, 20.0, 440.0],          // Discount higher than shipping costs
            ['DK', 500.0, 20.0, 80.0, 560.0],          // Discount lower than shipping costs
            ['DK', 500.0, 0.0, 49.0, 549.0],           // Discount = 0
            ['DK', 500.0, 25.0, 0.0, 475.0],           // Shipping costs = 0
            ['DK', 500.0, 0.0, 0.0, 500.0],            // Discount = 0 and shipping costs = 0
            ['DK', 0.0, 10.0, 50.0, 40.0],             // Subtotal = 0 and shipping > discount
            ['DK', 199.99, 19.99, 39.95, 219.95],      // Floating-point values
            ['NO', 300.0, 30.0, 120.0, 390.0],         // Different country code
        ];
    }
}
