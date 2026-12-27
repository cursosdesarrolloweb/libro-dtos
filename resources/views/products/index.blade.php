@use('App\Support\Money')
@extends('layout')
@section('title', 'Productos')
@section('content')
    <table>
        <tr><th>Producto</th><th>Precio</th><th></th></tr>
        @foreach ($products as $product)
            <tr>
                <td>{{ $product->name }}<br><small>{{ $product->description }}</small></td>
                <td>{{ Money::format($product->price) }}</td>
                <td>
                    @if ($product->is_available)
                        <form method="post" action="{{ route('cart.store', $product) }}">
                            @csrf
                            <button>Añadir al carrito</button>
                        </form>
                    @else
                        No disponible
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endsection
