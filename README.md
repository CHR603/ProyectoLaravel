> **Nota:** este README está en construcción. Sufrirá modificaciones y se irá actualizando a lo largo del proyecto, a medida que se completen nuevas actividades y temas.

# Primer proyecto Laravel

Actividad del **Tema 3 – Vistas con Blade** (Desarrollo Web en Entorno Servidor).
Proyecto Laravel 12 ejecutándose en un entorno Docker con Nginx y PHP.

## Objetivo

Construir un mini-sitio web para una tienda de pádel (**PadelPro**) con las páginas Home, Services y Contact, usando Blade con un layout común, partials y componentes, y aplicando un CSS básico.

## Tecnologías

- [Laravel 12](https://laravel.com/)
- PHP (contenedor `php`)
- Nginx como servidor web
- Docker / Docker Compose
- Composer
- Blade (motor de plantillas)
- HTML5 y CSS3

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

## Estructura de la aplicación

La estructura de vistas sigue la organización del tema: las páginas en `landing/`, el layout en `landing/layouts/`, los fragmentos reutilizables en `_partials/` y los componentes en `components/`.

```
resources/views
├── _partials
│   ├── nav.blade.php
│   └── footer.blade.php
├── components
│   └── card.blade.php
└── landing
    ├── layouts
    │   └── landing.blade.php
    ├── index.blade.php
    ├── services.blade.php
    └── contact.blade.php

public/assets
├── css
│   └── style.css
└── images
```

## Vistas creadas

| Vista | Archivo | Contenido |
|-------|---------|-----------|
| Home | `resources/views/landing/index.blade.php` | Nombre de la tienda (H1) e imagen de portada centrada |
| Services | `resources/views/landing/services.blade.php` | Rejilla de tarjetas con las palas (componente `<x-card>`) |
| Contact | `resources/views/landing/contact.blade.php` | Mapa (imagen estática), teléfono (`tel:`), email (`mailto:`), dirección y horario |

## Layout, partials y componentes

| Elemento | Archivo | Descripción |
|----------|---------|-------------|
| Layout | `resources/views/landing/layouts/landing.blade.php` | Estructura común: título, CSS, cabecera, contenido y pie. Las vistas lo usan con `@extends('landing.layouts.landing')` |
| Partial | `resources/views/_partials/nav.blade.php` | Barra de navegación (Home, Services, Contact), con enlaces generados con `route()` |
| Partial | `resources/views/_partials/footer.blade.php` | Pie de página con el año actual |
| Componente | `resources/views/components/card.blade.php` | Tarjeta de producto (componente anónimo) |

El componente `card` recibe estos datos como atributos:

| Atributo | Descripción |
|----------|-------------|
| `title` | Nombre de la pala |
| `image` | Nombre del archivo de imagen en `public/assets/images/` |
| `price` | Precio en euros |
| `feature` | Forma de la pala (diamante, redonda...) |
| `duration` | Duración de la pala |
| `url` | Enlace a la web del fabricante |

La descripción breve se escribe entre las etiquetas `<x-card>` y `</x-card>` (slot principal). Ejemplo de uso:

```blade
<x-card title="Head Alpha Pro"
        image="pala3.jpg"
        price="199"
        feature="Redonda"
        duration="24 meses"
        url="https://www.head.com">
    Pala cómoda y equilibrada, ideal para mejorar el nivel de juego.
</x-card>
```

## Rutas

Definidas en `routes/web.php` con `Route::view()`, ya que son páginas estáticas sin lógica:

```php
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing.index')->name('home');
Route::view('/services', 'landing.services')->name('services');
Route::view('/contact', 'landing.contact')->name('contact');
```

| URL | Vista | Nombre de ruta |
|-----|-------|----------------|
| `/` | `landing.index` | `home` |
| `/services` | `landing.services` | `services` |
| `/contact` | `landing.contact` | `contact` |

Para comprobar las rutas registradas:

```bash
docker compose exec php php artisan route:list
```

## Recursos estáticos

Los recursos se guardan en `public/assets/` y se enlazan con la función `asset()`:

| Recurso | Ubicación |
|---------|-----------|
| Hoja de estilos | `public/assets/css/style.css` |
| Imágenes | `public/assets/images/` |

## Estructura básica del proyecto

| Carpeta / archivo | Descripción |
|-------------------|-------------|
| `app/Models/` | Modelos (M) |
| `resources/views/` | Vistas Blade (V) |
| `app/Http/Controllers/` | Controladores (C) |
| `routes/web.php` | Rutas web |
| `config/` | Configuración del sistema |
| `database/` | Migraciones, seeders y factories |
| `public/` | Carpeta pública (`index.php`, CSS, JS, imágenes) |
| `storage/` | Logs, caché y archivos subidos |
| `tests/` | Tests unitarios y funcionales |
| `.env` | Variables de entorno |
| `artisan` | CLI de Laravel |

## Autor

- **Nombre:** Christian Velasco
- **GitHub:** [CHR603](https://github.com/CHR603)
- **Módulo:** Desarrollo Web en Entorno Servidor (DWES) – Curso 26/27