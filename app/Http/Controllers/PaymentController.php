<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function start(Order $order)
    {
        return view('payments.start', compact('order'));
    }

    public function verify(Order $order)
    {
        Payment::create([
            'order_id' => $order->id,
            'amount' => $order->total_price,
            'status' => 'success',
            'transaction_id' => uniqid('TRX-'),
        ]);

        $order->update([
            'status' => 'paid',
        ]);

        $courseId = $order->orderItems()->first()->course_id;

        return redirect()
            ->route('courses.show', $courseId)
            ->with('success', 'پرداخت با موفقیت انجام شد.');
    }
}