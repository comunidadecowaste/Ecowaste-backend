<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ecowaste - Tienda</title>

    {{-- 👇 CSS de la TIENDA --}}
    <link rel="stylesheet" href="{{ asset('assets/store/index.css') }}">
</head>
<body>
    <div id="root"></div>

    {{-- 👇 JS de la TIENDA --}}
    <script type="module" src="{{ asset('assets/store/index.js') }}"></script>
</body>
</html>