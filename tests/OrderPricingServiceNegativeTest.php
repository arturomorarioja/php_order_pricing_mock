<?php

declare(strict_types=1);

namespace Tests;

use App\DiscountService;
use App\OrderPricingService;
use App\ShippingService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class OrderPricingServiceNegativeTest extends TestCase
{
    /**
     * Note: These cases are expected to fail until validations are implemented in the SUT.
     *
     * @dataProvider negativeCases
     */
    public function testCalculateTotalNegativeCasesExpectedAfterValidations(
        string $countryCode,
        float $subtotal,
        float $discount,
        float $shippingCosts,
        ?string $expectedExceptionClass,
        ?float $expectedTotal
    ): void {
        // Arrange
        $discountService = $this->createMock(DiscountService::class);
        $shippingService = $this->createMock(ShippingService::class);

        $discountService
            ->method('getDiscount')
            ->willReturn($discount);

        $shippingService
            ->method('getShippingCosts')
            ->willReturn($shippingCosts);

        $sut = new OrderPricingService($discountService, $shippingService);

        // Act / Assert
        if ($expectedExceptionClass !== null) {
            $this->expectException($expectedExceptionClass);
            $sut->calculateTotal($countryCode, $subtotal);
            return;
        }

        $total = $sut->calculateTotal($countryCode, $subtotal);
        $this->assertEquals($expectedTotal, $total, '', 0.000001);
    }

    public static function negativeCases(): array
    {
        return [
            ['DK', 0.0, 50.0, 10.0, null, 0.0],                               // Subtotal = 0 and shipping < discount → clamp to 0
            ['DK', -1.0, 0.0, 0.0, InvalidArgumentException::class, null],    // Subtotal is negative → exception
            ['DK', 100.0, -5.0, 10.0, InvalidArgumentException::class, null], // Discount is negative → exception
            ['DK', 100.0, 5.0, -10.0, InvalidArgumentException::class, null], // Shipping costs are negative → exception
            ['', 100.0, 0.0, 10.0, InvalidArgumentException::class, null],    // Empty country code (violates ISO-3166 alpha-2)
            ['dk', 100.0, 0.0, 10.0, InvalidArgumentException::class, null],  // Lowercase country code – forces a decision: normalise or reject
        ];
    }
}
