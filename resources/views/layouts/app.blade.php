<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MenuApp</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        nav {
            background: #1a1d2e;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand { color: #6c63ff; font-size: 1.3rem; font-weight: bold; }
        .nav-links { list-style: none; display: flex; gap: 0.5rem; }
        .nav-links a {
            color: #9ba3c2;
            text-decoration: none;
            padding: 0.4rem 1rem;
            border-radius: 6px;
        }
        .nav-links a.active { background: #6c63ff; color: white; }
        main { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
        footer {
            background: #1a1d2e;
            color: #9ba3c2;
            text-align: center;
            padding: 1rem;
            margin-top: 3rem;
            font-size: 0.85rem;
        }
        footer strong { color: white; }
    </style>
</head>
<body>
<nav>
    <div class="brand">MenuApp</div>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="{{ Request::routeIs('home') ? 'active' : '' }}">Inicio</a></li>
        <li><a href="{{ route('photos') }}" class="{{ Request::routeIs('photos') ? 'active' : '' }}">Fotos</a></li>
        <li><a href="{{ route('contact') }}" class="{{ Request::routeIs('contact') ? 'active' : '' }}">Contacto</a></li>
    </ul>
</nav>
<main>
    @yield('content')
</main>
<footer>
    <p>Actividad 11 - Desarrollado por <strong>Alan</strong> | Programacion Web 2025</p>
</footer>
</body>
</html>