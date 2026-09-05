# Order Pricing Service - PHPUnit unit tests with mocking
Basic example of mocking in PHPUnit unit tests.

The system under test is part of an e-commerce platform: an order pricing service that calculates an order's final price based on two services that are not implemented yet (discount calculation and shipping costs calculation), thus must be mocked.

There are 3 test files run with corresponding commands:
- `composer run test:basic` runs `tests/OrderPricingServiceTest.php`. Simple positive test case using mocking and following the AAA pattern
- `composer run test:positive` runs `tests/OrderPricingServicePositiveTest.php`. Parameterised test showcasing positive testing
- `composer run test:negative` runs `tests/OrderPricingServiceNegativeTest.php`. Parameterised test showcasing negative testing. These tests fail, since the data validation they check is not yet implemented. In a real life situation they could be designed and written, but not executed until the corresponding services are ready.

## Tools
PHPUnit10 / PHP8

## Author:
ChatGPT 5.2, prompted by Arturo Mora-Rioja.