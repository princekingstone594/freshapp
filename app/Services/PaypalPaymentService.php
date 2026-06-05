<?php

namespace App\Services;

use App\contracts\PaymentInterface;

class PaypalPaymentService implements PaymentInterface {

    public function pay() {
        return "🌍 Paid via PayPal!";
    }
}