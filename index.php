<?php

require __DIR__ . '/vendor/autoload.php';

use App\Services\PaymentService;
use App\Services\OrderService;
use App\Services\MpesaPaymentService;
use App\Services\PaypalPaymentService;
use App\Services\CreditCardPaymentService;

/**
 * Build the services and inject dependencies explicitly.
 *
 * This is constructor DI: OrderService receives its dependency from outside.
 * OrderService itself never creates a payment provider directly.
 */
function createOrderService(): OrderService
{
    // Swap implementations without changing OrderService.
    $payment = new MpesaPaymentService();
    // $payment = new PaypalPaymentService();
    // $payment = new CreditCardPaymentService();

    return new OrderService($payment);
}

$order = createOrderService();

// Run
echo $order->processOrder();