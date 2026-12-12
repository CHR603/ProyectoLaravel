# Primer proyecto Laravel

Actividad del **Tema 2 – Frameworks Laravel** (Desarrollo Web en Entorno Servidor).
Proyecto Laravel 12 ejecutándose en un entorno Docker con Nginx y PHP.

## Objetivo

Crear un proyecto Laravel desde cero, entender su estructura (patrón MVC) y practicar con rutas y vistas Blade.

## Tecnologías

- [Laravel 12](https://laravel.com/)
- PHP (contenedor `php`)
- Nginx como servidor web
- Docker / Docker Compose
- Composer
- Blade (motor de plantillas)

## Requisitos

- Docker y Docker Compose instalados
- Git

## Instalación y puesta en marcha

1. Clona el repositorio:

   ```bash
   git clone https://github.com/CHR603/ProyectoLaravel.git
   cd ProyectoLaravel
   ```

2. Levanta los contenedores:

   ```bash
   docker compose up -d
   ```

3. Instala las dependencias dentro del contenedor PHP:

   ```bash
   docker compose exec php bash
   composer install
   cp .env.example .env
   php artisan key:generate
   exit
   ```

4. Abre el navegador en: **http://localhost:8080**

> En este entorno **no** se usa `php artisan serve`: el acceso se hace siempre a través de Nginx en el puerto 8080.

### Cómo se creó el proyecto

Dentro del contenedor `php`, en `/var/www/html` (carpeta `src`, vacía):

```bash
composer create-project laravel/laravel:^12.0 .
```

## Vistas creadas

Todas están en `resources/views/` como plantillas Blade (HTML5 básico, con un título y un párrafo descriptivo):

| Vista | Archivo |
|-------|---------|
| Inicio | `resources/views/home.blade.php` |
| Sobre nosotros | `resources/views/about.blade.php` |
| Contacto | `resources/views/contact.blade.php` |

## Rutas

Definidas en `routes/web.php` con `Route::view()`, ya que son páginas estáticas sin lógica:

```php
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
```

| URL | Vista | Nombre de ruta |
|-----|-------|----------------|
| `/` | `home` | `home` |
| `/about` | `about` | `about` |
| `/contact` | `contact` | `contact` |

Para comprobar las rutas registradas:

```bash
docker compose exec php php artisan route:list
```

## Estructura básica del proyecto

| Carpeta / archivo | Descripción |
|-------------------|-------------|
| `app/Models/` | Modelos (M) |
| `resources/views/` | Vistas Blade (V) |
| `app/Http/Controllers/` | Controladores (C) |
| `routes/web.php` | Rutas web |
| `config/` | Configuración del sistema |
| `database/` | Migraciones, seeders y factories |
| `public/` | Carpeta pública (`index.php`, CSS, JS) |
| `storage/` | Logs, caché y archivos subidos |
| `tests/` | Tests unitarios y funcionales |
| `.env` | Variables de entorno |
| `artisan` | CLI de Laravel |

## Autor

- **Nombre:** Christian Velasco
- **GitHub:** [CHR603](https://github.com/CHR603)
- **Módulo:** Desarrollo Web en Entorno Servidor (DWES) – Curso 26/27
