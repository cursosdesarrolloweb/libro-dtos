@use('App\Enums\ProductStatus')
@extends('layout')
@section('title', $product->exists ? 'Editar '.$product->name : 'Producto nuevo')
@section('content')
    <form method="post" action="{{ $product->exists ? route('panel.products.update', $product) : route('panel.products.store') }}">
        @csrf
        @method($product->exists ? 'put' : 'post')
        <label>Nombre <input name="name" value="{{ old('name', $product->name) }}"></label>
        <label>Precio en euros <input type="number" name="price" step="0.01" min="0.01" value="{{ old('price', $product->exists ? number_format($product->price / 100, 2, '.', '') : '') }}"></label>
        <label>Descripción <input name="description" value="{{ old('description', $product->description) }}"></label>
        <label>Estado
            <select name="status">
                <option value="">Elige un estado</option>
                @foreach (ProductStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $product->status?->value) === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </label>
        <label>Se publica <input type="datetime-local" name="available_from" value="{{ old('available_from', $product->available_from?->setTimezone('Europe/Madrid')->format('Y-m-d\TH:i')) }}"></label>
        <label><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product->is_available))> A la venta</label>
        <button>Guardar</button>
    </form>
@endsection
