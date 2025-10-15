<?php

namespace App\Services\Panel;

use App\Models\PaymentNotifyModel;

class PaymentService
{
    //

    public function updateStatus(PaymentNotifyModel $payment)
    {
        $paymentData = request()->only('payment_status');        
        $updateStatus = $payment->update($paymentData);
        return $updateStatus;
    }
}
