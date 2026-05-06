@extends('layouts.app')

@section('title', 'Inicio')

@section('content')

<h1 style="font-size: 2rem; margin-bottom: 1rem;">Bienvenido</h1>

<div style="background: white; border-radius: 10px; padding: 1.5rem; margin-bottom: 1rem;">
    <h2 style="margin-bottom: 0.5rem;">Que es este proyecto?</h2>
    <p style="color: #666; line-height: 1.7;">
        Este proyecto fue desarrollado como parte de la Actividad 11
        del curso de Programacion Web. Demuestra el uso del sistema de
        plantillas Blade de Laravel.
    </p>
</div>

<div style="background: white; border-radius: 10px; padding: 1.5rem; margin-bottom: 1rem;">
    <h2 style="margin-bottom: 0.5rem;">Como funciona?</h2>
    <p style="color: #666; line-height: 1.7;">
        Todas las paginas comparten el mismo menu y footer gracias al
        layout principal. Cada vista usa extends y section
        para inyectar su contenido.
    </p>
</div>

@endsection