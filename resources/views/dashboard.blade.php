<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ecowaste - Dashboard</title>

    {{-- 👇 CSS del DASHBOARD --}}
    <link rel="stylesheet" href="{{ asset('assets/dashboard/index.css') }}">
</head>
<body>
    <div id="root"></div>

    {{-- 👇 JS del DASHBOARD --}}
    <script type="module" src="{{ asset('assets/dashboard/index.js') }}"></script>
</body>
</html>