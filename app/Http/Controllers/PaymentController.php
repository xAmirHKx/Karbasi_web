<?php

namespace App\Http\Controllers;

use App\Models\Order;

class PaymentController extends Controller
{
    public function start(Order $order)
    {
        return view('payments.start',
            compact('order'));
    }

    public function verify()
    {
        //
    }
}