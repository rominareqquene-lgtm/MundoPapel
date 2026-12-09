# Mundo Papel

Sistema web para administrar los productos y las categorías de una papelería. Está hecho con Laravel, MySQL, Blade y Bootstrap 5.

## Qué hace

- Muestra un panel con el total de productos, los disponibles, los de pocas existencias y las categorías.
- Registra, lista, busca, filtra, edita y elimina productos.
- Registra, lista, edita y elimina categorías.
- Impide guardar datos vacíos, precios negativos o cantidades negativas.
- Trae productos de prueba generados con Faker.

Un producto tiene pocas existencias cuando su stock es de 5 unidades o menos. Ese número está en `Producto::STOCK_BAJO`.

## Requisitos

- PHP 8.3 o superior
- Composer
- MySQL o MariaDB (XAMPP sirve)
- Las extensiones habituales de Laravel: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json` y `fileinfo`

## Puesta en marcha

1. Crear la base de datos:

```sql
CREATE DATABASE mundopapel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Instalar dependencias y preparar el entorno:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

3. En `.env`, revisar la conexión. Con XAMPP normalmente queda así:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mundopapel
DB_USERNAME=root
DB_PASSWORD=
```

4. Crear las tablas y cargar los datos de prueba:

```bash
php artisan migrate --seed
```

5. Abrir el sistema:

```bash
php artisan serve
```

Entrar a [http://127.0.0.1:8000](http://127.0.0.1:8000).

La zona horaria de las fechas está en `APP_TIMEZONE` dentro de `.env`. El valor inicial es `America/Guayaquil`. Si estás en otra ciudad, cámbialo, por ejemplo a `America/Bogota`.

## Dónde está cada parte

| Carpeta o archivo | Para qué sirve |
| --- | --- |
| `database/migrations` | Crea las tablas `categorias` y `productos`. |
| `app/Models` | Representa cada tabla y la relación entre ellas. |
| `app/Http/Controllers` | Recibe la petición, valida y guarda o consulta. |
| `routes/web.php` | Conecta cada dirección con un controlador. |
| `resources/views` | Pantallas HTML hechas con Blade. |
| `database/factories` y `database/seeders` | Generan los datos de prueba. |
| `public/css/mundopapel.css` | Colores y diseño propios. |
| `public/vendor` | Bootstrap 5 y sus iconos, guardados en el proyecto. |

Laravel también crea tablas de usuarios, caché y trabajos. Mundo Papel no las muestra en pantalla. Las tablas del sistema son `categorias` y `productos`.

## Relación de las tablas

Una categoría tiene muchos productos. Cada producto pertenece a una categoría mediante `categoria_id`. No se puede eliminar una categoría que todavía tenga productos.
