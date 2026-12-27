@use('App\Support\Money')
@extends('layout')
@section('title', 'Panel de productos')
@section('content')
    <p><a href="{{ route('panel.products.create') }}">Producto nuevo</a></p>
    <table>
        <tr><th>Producto</th><th>Precio</th><th>Estado</th><th>Se publica</th><th>A la venta</th><th></th></tr>
        @foreach ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ Money::format($product->price) }}</td>
                <td>{{ $product->status->label() }}</td>
                <td>{{ $product->available_from?->setTimezone('Europe/Madrid')->format('d/m/Y H:i') ?? 'Sin fecha' }}</td>
                <td>{{ $product->is_available ? 'Sí' : 'No' }}</td>
                <td><a href="{{ route('panel.products.edit', $product) }}">Editar</a></td>
            </tr>
        @endforeach
    </table>
@endsection
