<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Clientes & Pedidos</title>
    <style>
        body { font-family: sans-serif;  margin: 0; padding: 0}
        .sidebar { width: 200px; background-color: #333; color: white; height: 100vh; padding-top: 20px; position: fixed; }
        .content { margin-left: 200px; padding: 20px; }
        .nav-link { display: block; padding: 10px 15px; text-decoration: none; color: white; }
        .nav-link:hover { background-color: #575757; }
        .active-link { background-color: #007bff; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>📊 Menú</h3>
        <a href="/estudiantes" class="nav-link @if(Request::is('estudiantes')) active-link @endif">
            Estudiantes
        </a>
        <a href="/materias" class="nav-link @if(Request::is('materias')) active-link @endif">
            Materias
        </a>
        <a href="/notas" class="nav-link @if(Request::is('notas')) active-link @endif">
            Notas
        </a>
    </div>

    <div class="content">
        @yield('content')
    </div>

</body>
</html>