@extends('layouts.app')

@section('title', 'Fotos')

@section('content')

<h1 style="font-size: 2rem; margin-bottom: 1rem;">Galería de Fotos 📷</h1>

<div style="background: white; border-radius: 10px; padding: 1.5rem; margin-bottom: 1.5rem;">
    <p style="color: #666;">
        Explora nuestra colección de imágenes destacadas de diferentes lugares del mundo.
    </p>
</div>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">

    <div style="background: white; border-radius: 10px; overflow: hidden;">
        <div style="background: #2d1b4e; height: 120px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">🌅</div>
        <div style="padding: 1rem;">
            <h3>Amanecer</h3>
            <p style="color: #666; font-size: 0.85rem;">Fotografía matutina del horizonte</p>
        </div>
    </div>

    <div style="background: white; border-radius: 10px; overflow: hidden;">
        <div style="background: #0d2b45; height: 120px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">🌊</div>
        <div style="padding: 1rem;">
            <h3>Océano</h3>
            <p style="color: #666; font-size: 0.85rem;">Las olas del mar en calma</p>
        </div>
    </div>

    <div style="background: white; border-radius: 10px; overflow: hidden;">
        <div style="background: #1a2e1a; height: 120px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">🏔️</div>
        <div style="padding: 1rem;">
            <h3>Montaña</h3>
            <p style="color: #666; font-size: 0.85rem;">Picos nevados al atardecer</p>
        </div>
    </div>

    <div style="background: white; border-radius: 10px; overflow: hidden;">
        <div style="background: #3d1a2a; height: 120px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">🌸</div>
        <div style="padding: 1rem;">
            <h3>Primavera</h3>
            <p style="color: #666; font-size: 0.85rem;">Flores en plena floración</p>
        </div>
    </div>

    <div style="background: white; border-radius: 10px; overflow: hidden;">
        <div style="background: #0f1826; height: 120px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">🌃</div>
        <div style="padding: 1rem;">
            <h3>Ciudad</h3>
            <p style="color: #666; font-size: 0.85rem;">Luces nocturnas urbanas</p>
        </div>
    </div>

    <div style="background: white; border-radius: 10px; overflow: hidden;">
        <div style="background: #1a3020; height: 120px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">🌿</div>
        <div style="padding: 1rem;">
            <h3>Bosque</h3>
            <p style="color: #666; font-size: 0.85rem;">Sendero entre árboles antiguos</p>
        </div>
    </div>

</div>

@endsection