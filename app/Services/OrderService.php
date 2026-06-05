<?php

namespace App\Services;

use App\Contracts\PaymentInterface;

class OrderService {

    protected $payment;

    // Constructor receives dependency
    public function __construct(PaymentInterface $payment) {
        $this->payment = $payment;
    }

    public function processOrder() {
        return "🛒 Order processed → " . $this->payment->pay();
    }
}