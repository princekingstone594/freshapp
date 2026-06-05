<?php

namespace App\Services;

use App\Contracts\PaymentInterface;

class CreditCardPaymentService implements PaymentInterface {
    
    public function pay() {
        return "💳 Paid via Credit Card!";
    }
}
