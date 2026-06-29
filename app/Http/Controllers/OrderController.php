<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Course;

class OrderController extends Controller
{
    public function buy(Course $course)
    {
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $course->price,
            'status' => 'pending'
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'course_id' => $course->id,
            'price' => $course->price
        ]);

        return redirect()
            ->route('payment.start', $order);
    }
}