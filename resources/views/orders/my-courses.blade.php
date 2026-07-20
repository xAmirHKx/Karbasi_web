@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>دوره‌های خریداری شده</h2>

    @forelse($orders as $order)

        @foreach($order->orderItems as $item)

            <div class="card mb-3">

                <div class="card-body">

                    <h5>{{ $item->course->title }}</h5>

                    <p>قیمت: {{ number_format($item->price) }} تومان</p>

                </div>

            </div>

        @endforeach

    @empty

        <div class="alert alert-info">

            هنوز دوره‌ای خریداری نکرده‌اید.

        </div>

    @endforelse

</div>

@endsection