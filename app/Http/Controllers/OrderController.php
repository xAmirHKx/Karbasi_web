<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Course;

class OrderController extends Controller
{
    public function buy(Course $course)
    {
        $exists = OrderItem::where('course_id', $course->id)
    ->whereHas('order', function ($q) {
        $q->where('user_id', auth()->id())
          ->where('status', 'paid');
    })
    ->exists();

if ($exists) {
    return back()->with('error', 'شما قبلاً این دوره را خریداری کرده‌اید.');
}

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

    public function myCourses()
{
    $orders = Order::with('orderItems.course')
        ->where('user_id', auth()->id())
        ->where('status', 'paid')
        ->get();

    return view('orders.my-courses', compact('orders'));
}
}