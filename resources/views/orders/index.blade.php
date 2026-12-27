@use('App\Support\Money')
@extends('layout')
@section('title', 'Pedidos')
@section('content')
    <table>
        <tr><th>Pedido</th><th>Cliente</th><th>Estado</th><th>Total</th></tr>
        @foreach ($orders as $order)
            <tr>
                <td><a href="{{ route('orders.show', $order) }}">{{ $order->id }}</a></td>
                <td>{{ $order->user_id }}</td>
                <td><span class="{{ $order->status->color() }}">{{ $order->status->label() }}</span></td>
                <td>{{ Money::format($order->total) }}</td>
            </tr>
        @endforeach
    </table>
@endsection
