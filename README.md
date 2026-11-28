# Nacho Blog/Artista

Aplicación Laravel simple para un artista (admin único) con sitio público.

## Funcionalidades
- **Perfil artista**: nombre, apellidos, alias, descripción del trabajo, “Sobre mí”, avatar/portada, galería de fotos.
- **Sencillos**: título, descripción, fecha de publicación, género, portada, archivo de audio; publicar/borrador.
- **Público**: home con perfil/fotos/sencillos, detalle de sencillo, reproducción en streaming y botón de descarga.
- **Admin**: autenticación Breeze; solo admin puede gestionar contenido (registro público deshabilitado).

## Requisitos
- PHP 8.3+, Composer, Node/npm, MySQL/MariaDB.
- Bucket S3 compatible (Cloudflare R2 recomendado) para audio/imágenes.

## Instalación local
```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
```

Configura `.env` (DB MySQL y R2):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nacho
DB_USERNAME=root
DB_PASSWORD=123456

FILESYSTEM_DISK=r2
R2_ACCESS_KEY_ID=...
R2_SECRET_ACCESS_KEY=...
R2_BUCKET=nacho
R2_ENDPOINT=https://<accountid>.r2.cloudflarestorage.com
R2_URL=https://<public-or-cdn-domain>

ADMIN_EMAIL=admin@nacho.test
ADMIN_PASSWORD=tu_clave_segura
```

Luego:
```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Admin: `/login` con `ADMIN_EMAIL/ADMIN_PASSWORD`.

## R2 / media
- Los archivos se guardan en el disco `r2` (`artist/`, `photos/`, `singles/audio`, `singles/covers`).
- Para que `<audio>` y `<img>` públicos funcionen, configura `R2_URL` con la URL pública del bucket (dominio R2 público o CDN) o usa un bucket público.
- Límite audio: 20MB; formatos validados: mp3/wav/m4a/aac.

## Pruebas
```bash
# requiere DB nacho_test y credenciales de phpunit.xml
php artisan test --compact
```
