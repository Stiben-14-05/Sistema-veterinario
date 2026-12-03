# Sistema de Gestión Veterinaria

Aplicación web desarrollada en **Laravel** bajo el patrón arquitectónico **MVC** para la administración de pacientes (mascotas), citas médicas y usuarios con control de acceso por roles (`admin`, `veterinario`, `propietario`).

---

## Requisitos Previos
* PHP >= 8.2
* Composer
* Node.js y NPM
* MySQL / MariaDB (Laragon, XAMPP o similar)

---

## Instalación desde un clon nuevo

Sigue estos pasos en la terminal para ejecutar el proyecto localmente:

1. **Clonar el repositorio e ingresar a la carpeta:**
   ```bash
   git clone https://github.com/Stiben-14-05/Sistema-veterinario.git
   cd sistema-veterinario
   ```

2. **Instalar dependencias de PHP y JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Configurar las variables de entorno:**
   Copia el archivo de ejemplo y genera la clave de la aplicación:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configurar la base de datos (SQLite):**
   El proyecto utiliza **SQLite** por defecto (ya configurado en `.env.example` como `DB_CONNECTION=sqlite`). Crea el archivo vacío de base de datos si no se genera automáticamente:
   ```bash
   touch database/database.sqlite

5. **Ejecutar migraciones y datos de prueba (Seeders):**
   ```bash
   php artisan migrate --seed
   ```

6. **Levantar el servidor de desarrollo:**
   Ejecuta el comando integrado de Laravel para iniciar el servidor y compilar los recursos en paralelo:
   ```bash
   composer run dev
   ```

---

## Credenciales de Prueba

El comando `php artisan migrate --seed` genera automáticamente los siguientes usuarios para validar cada rol del sistema:

| Rol | Correo Electrónico | Contraseña |
| :--- | :--- | :--- |
| **Administrador** | `admin@veterinaria.com` | `Admin12345` |
| **Veterinario** | `veterinario@veterinaria.com` | `Vet12345` |
| **Propietario** | `propietario@veterinaria.com` | `Prop1-123` |
| **Propietario** | `propietario2@veterinaria.com` | `Prop2-123` |
