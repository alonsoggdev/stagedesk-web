# stagedesk-web

Página de presentación de [StageDeck](https://github.com/alonsoggdev/stagedesk), hecha con CodeIgniter 4.

## En local

Requisitos: PHP 8.2 o posterior (con `intl`, `mbstring` y `curl`) y Composer.

```
composer install
php spark serve
```

y abre <http://localhost:8080>. `composer test` pasa las pruebas.

## En producción

1. Sube el proyecto y ejecuta `composer install --no-dev --optimize-autoloader`.
2. Apunta el dominio a la carpeta `public/`, nunca a la raíz del proyecto.
3. Copia `env` a `.env` y define `CI_ENVIRONMENT = production` y `app.baseURL = 'https://tu-dominio/'`.
4. Da permiso de escritura a `writable/`.

Necesita un alojamiento con PHP; GitHub Pages no vale.

## Cómo está montada

- `app/Controllers/Home.php` prepara la página y `app/Views/` la dibuja.
- `app/Libraries/Releases.php` lee las versiones de GitHub y las guarda diez minutos en caché.
- `app/Config/StageDeck.php` tiene el repositorio, los enlaces y la versión pendiente de publicar.
- `public/` contiene los estilos, el JavaScript, las fuentes y las capturas.

Las fuentes Inter, Space Grotesk y JetBrains Mono tienen licencia SIL Open Font License.
