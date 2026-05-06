# Menus - Actividad 11 con Laravel Blade

## Descripcion
Proyecto Laravel que implementa el sistema de plantillas Blade
con una vista primaria y tres vistas secundarias que la heredan.

## Secciones
- Inicio
- Fotos
- Contacto

## Caracteristicas
- Layout primario con menu de navegacion reutilizable
- Seccion activa resaltada en el menu con Request::routeIs()
- Footer compartido visible en todas las vistas
- Rutas con nombre gestionadas por MenuController

## Como ejecutar
1. Clonar el repositorio
2. Ejecutar `composer install`
3. Copiar `.env.example` a `.env`
4. Ejecutar `php artisan key:generate`
5. Ejecutar `php artisan serve`

## Desarrollado por
- Nombre: Alan Santiago Alvarado Franco
- Materia: Desarrollo de Aplicaciones Web
- Semestre: 6