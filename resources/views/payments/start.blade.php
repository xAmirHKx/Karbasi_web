@extends('layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="card">

            <div class="card-body">

                <h3>پرداخت سفارش</h3>

                <p>مبلغ قابل پرداخت:</p>

                <h4>{{ number_format($order->total_price) }} تومان</h4>

                <form action="{{ route('payment.verify', $order) }}" method="POST">
                    @csrf

                    <button class="btn btn-success">
                        پرداخت
                    </button>
                </form>

            </div>

        </div>

    </div>

@endsection