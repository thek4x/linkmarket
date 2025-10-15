<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\PaymentNotifyModel;
use App\Services\Panel\PaymentService;
use Illuminate\Http\Request;

class PaymentNotifyController extends Controller
{
    //
    public function __construct(public PaymentService $service) {}

    public function index()
    {

        return view('panel.payment.list');
    }

    public function show(PaymentNotifyModel $payment)
    {
        $payment->load('user');
        return view('panel.payment.show', compact('payment'));
    }

    public function update(PaymentNotifyModel $payment)
    {
        if (request()->ajax()) {
            $updateService = $this->service->updateStatus($payment);
            if ($updateService) {
                return response()->json(['status' => 'success', 'message' => 'Ödeme Durumu Güncellendi.']);
            } else {
                return response()->json(['status' => 'Error', 'message' => 'Ödeme Durumu Güncellenemedi.']);
            }
        }
    }
    public function delete() {}
}
