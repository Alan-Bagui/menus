@extends('layouts.app')

@section('title', 'Contacto')

@section('content')

<h1 style="font-size: 2rem; margin-bottom: 1rem;">Contacto ✉️</h1>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">

    {{-- Formulario --}}
    <div style="background: white; border-radius: 10px; padding: 1.5rem;">
        <h2 style="margin-bottom: 1rem;">Envíanos un mensaje</h2>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-size: 0.85rem; color: #666; margin-bottom: 0.3rem;">Nombre completo</label>
            <input type="text" placeholder="Juan Pérez"
                style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px; font-size: 0.9rem;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-size: 0.85rem; color: #666; margin-bottom: 0.3rem;">Correo electrónico</label>
            <input type="email" placeholder="juan@correo.com"
                style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px; font-size: 0.9rem;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-size: 0.85rem; color: #666; margin-bottom: 0.3rem;">Mensaje</label>
            <textarea placeholder="Escribe tu mensaje aquí..."
                style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px; font-size: 0.9rem; height: 120px; resize: vertical;"></textarea>
        </div>

        <button style="background: #6c63ff; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 6px; cursor: pointer; font-size: 0.9rem;">
            ✉️ Enviar mensaje
        </button>
    </div>

    {{-- Información --}}
    <div style="background: white; border-radius: 10px; padding: 1.5rem;">
        <h2 style="margin-bottom: 1rem;">Información de contacto</h2>

        <div style="display: flex; gap: 0.8rem; margin-bottom: 1rem; align-items: flex-start;">
            <div style="background: #ede9fe; border-radius: 8px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">📍</div>
            <div>
                <p style="font-weight: 600;">Dirección</p>
                <p style="color: #666; font-size: 0.85rem;">Av. Universidad 1234, Monterrey</p>
            </div>
        </div>

        <div style="display: flex; gap: 0.8rem; margin-bottom: 1rem; align-items: flex-start;">
            <div style="background: #ede9fe; border-radius: 8px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">📞</div>
            <div>
                <p style="font-weight: 600;">Teléfono</p>
                <p style="color: #666; font-size: 0.85rem;">+52 81 1234 5678</p>
            </div>
        </div>

        <div style="display: flex; gap: 0.8rem; margin-bottom: 1rem; align-items: flex-start;">
            <div style="background: #ede9fe; border-radius: 8px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">📧</div>
            <div>
                <p style="font-weight: 600;">Email</p>
                <p style="color: #666; font-size: 0.85rem;">contacto@menuapp.dev</p>
            </div>
        </div>

        <div style="display: flex; gap: 0.8rem; align-items: flex-start;">
            <div style="background: #ede9fe; border-radius: 8px; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">🕐</div>
            <div>
                <p style="font-weight: 600;">Horario</p>
                <p style="color: #666; font-size: 0.85rem;">Lunes a Viernes: 9:00 – 18:00 hrs</p>
            </div>
        </div>
    </div>

</div>

@endsection