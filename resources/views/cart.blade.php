@use('App\Support\Money')
@extends('layout')
@section('title', 'Carrito')
@section('content')
    @if ($products->isEmpty())
        <p>El carrito está vacío.</p>
    @else
        <form method="post" action="{{ route('orders.store') }}">
            @csrf
            <table>
                <tr><th>Producto</th><th>Precio</th><th>Cantidad</th></tr>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ Money::format($product->price) }}</td>
                        <td>
                            <input type="hidden" name="items[{{ $loop->index }}][product_id]" value="{{ $product->id }}">
                            <input type="number" name="items[{{ $loop->index }}][quantity]" value="{{ $cart[$product->id] }}">
                            <button form="remove-{{ $product->id }}">Quitar</button>
                        </td>
                    </tr>
                @endforeach
            </table>
            <p>Los gastos de envío son 4,99 €. A partir de 50 €, el envío es gratis.</p>
            <label>Calle <input name="shipping_address[street]" value="{{ old('shipping_address.street', 'Calle Mayor, 1') }}"></label>
            <label>Ciudad <input name="shipping_address[city]" value="{{ old('shipping_address.city', 'Cádiz') }}"></label>
            <label>Código postal <input name="shipping_address[zip]" value="{{ old('shipping_address.zip', '11001') }}"></label>
            <p>Si necesitas la factura con otra dirección, escríbela aquí:</p>
            <label>Calle <input name="billing_address[street]" value="{{ old('billing_address.street') }}"></label>
            <label>Ciudad <input name="billing_address[city]" value="{{ old('billing_address.city') }}"></label>
            <label>Código postal <input name="billing_address[zip]" value="{{ old('billing_address.zip') }}"></label>
            <button>Confirmar pedido</button>
        </form>
        @foreach ($products as $product)
            <form id="remove-{{ $product->id }}" method="post" action="{{ route('cart.destroy', $product) }}">
                @csrf
                @method('delete')
            </form>
        @endforeach
    @endif
@endsection
