# 📚 Mini Biblioteca - Gestión de Autores y Libros (Laravel)

Aplicación web desarrollada en **Laravel** para la gestión de una biblioteca con relación uno a muchos entre **Autores** y **Libros**, incluyendo sistema de autenticación y panel protegido para administradores.

---

## 🚀 Requisitos previos

Antes de instalar el proyecto, asegúrate de tener instalado en tu entorno:
* **PHP** >= 8.2
* **Composer**
* **MySQL / MariaDB**
* **Node.js y NPM** (opcional, si se compilan assets)

---

## 🛠️ Pasos de instalación

Sigue estos pasos desde la terminal para desplegar el proyecto en local o en servidor:

### 1. Clonar el repositorio
```bash
git clone https://github.com/alba-montoro/DWES-Mini-Biblioteca-Alba.git
cd DWES-Mini-Biblioteca-Alba
```

### 2. Instalar dependencias de PHP
```bash
composer install
```

### 3. Configurar el archivo de entorno (`.env`)
Copia el archivo de ejemplo `.env.example` para crear tu propio `.env`:
```bash
cp .env.example .env
```
Abre el archivo `.env` y configura los datos de conexión a tu base de datos MySQL y las credenciales del administrador:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=admin-biblio
DB_PASSWORD=adminBiblio

ADMIN_EMAIL=admin@admin.es
ADMIN_PASSWORD=Una.Clave8MuySegura
```

### 4. Generar la clave de la aplicación
```bash
php artisan key:generate
```

### 5. Ejecutar las migraciones y los seeders
Este comando creará las tablas (`users`, `autor`, `libro`, etc.) e insertará el usuario administrador de pruebas:
```bash
php artisan migrate --seed
```
*(Si las migraciones ya estaban ejecutadas y solo necesitas crear el usuario administrador, lanza `php artisan db:seed`).*

### 6. Permisos de carpetas (en entornos Linux / Ubuntu)
Si despliegas en un servidor Apache/Nginx en Linux, asigna permisos de escritura a las carpetas de almacenamiento y caché:
```bash
sudo chmod -R 775 storage bootstrap/cache
```

### 7. Iniciar el servidor de desarrollo
Si trabajas en local sin servidor web configurado, arranca el servidor integrado de Artisan:
```bash
php artisan serve
```
La aplicación estará disponible en `http://127.0.0.1:8000` (o en la ruta correspondiente de tu servidor web).

---

## 🔐 Credenciales de Administrador (Pruebas)

Para acceder a las rutas protegidas de gestión de autores y libros, inicia sesión con las siguientes credenciales:

* **Correo electrónico:** `admin@admin.es`
* **Contraseña:** `Una.Clave8MuySegura`

*(Nota: Estas credenciales corresponden a los valores configurados por defecto en el `.env` / Seeder del proyecto).*

---

## 📋 Funcionalidades principales

* **Autenticación y Roles:** Control de acceso mediante middleware personalizado (`admin`) para proteger las operaciones de creación, edición y borrado.
* **Gestión de Autores (`/autor`):** Listado y creación de autores con validación de clave única compuesta (`nombre` + `apellidos`) y control de fecha de nacimiento anterior al día actual.
* **Gestión de Libros (`/libro`):** Listado con carga de relaciones (`with('autor')`) y alta de nuevos libros asociados a un autor existente con validación de ISBN único.