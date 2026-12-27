<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Tienda</title>
    <style>
        body { max-width: 760px; margin: 0 auto; padding: 24px; font: 16px/1.5 system-ui, sans-serif; color: #121212; }
        nav { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 24px; }
        a { color: inherit; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #ddd; text-align: left; }
        button, input, select { padding: 6px 12px; font: inherit; }
        form { margin: 12px 0; } label { display: block; margin-bottom: 8px; }
        .status { padding: 12px; background: #dcfce7; } .error { padding: 12px; background: #fee2e2; }
        .bg-yellow-100 { background: #fef9c3; } .text-yellow-800 { color: #854d0e; }
        .bg-blue-100 { background: #dbeafe; } .text-blue-800 { color: #1e40af; }
        .bg-green-100 { background: #dcfce7; } .text-green-800 { color: #166534; }
        .bg-red-100 { background: #fee2e2; } .text-red-800 { color: #991b1b; }
        td span, p span { padding: 2px 8px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('products.index') }}">Productos</a>
        <a href="{{ route('cart.show') }}">Carrito</a>
        <a href="{{ route('orders.index') }}">Pedidos</a>
        <a href="{{ route('panel.products.index') }}">Panel</a>
        <a href="{{ route('profile.edit') }}">Perfil</a>
    </nav>
    <h1>@yield('title')</h1>
    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif
    @foreach ($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach
    @yield('content')
</body>
</html>
