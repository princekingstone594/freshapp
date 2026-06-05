<?php

namespace App\Services;

use App\Contracts\PaymentInterface;

class MpesaPaymentService implements PaymentInterface {
    public function pay() {
        return "📱 Paid via M-Pesa!";
    }
}