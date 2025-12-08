# 🚀 Project Manager API

<div align="center">

## 🎯 PRUEBA TÉCNICA

### Desarrollado para <a href="https://quasardynamics.com/" target="_blank" rel="noopener noreferrer">Quasar Dynamics</a>

<a href="https://quasardynamics.com/" target="_blank" rel="noopener noreferrer"><img src="https://img.shields.io/badge/Quasar%20Dynamics-Consultoría%20Tecnológica-FF6B6B?style=for-the-badge" alt="Quasar Dynamics"></a>

**API REST completa para gestión de proyectos, tareas y usuarios**  
Desarrollada con PHP 8.2+, Symfony 7.4, JWT Authentication y Doctrine ORM

</div>

---

## 📋 Sobre esta Prueba Técnica

Este proyecto ha sido desarrollado como **prueba técnica** para **<a href="https://quasardynamics.com/" target="_blank" rel="noopener noreferrer">Quasar Dynamics</a>**, una consultoría tecnológica especializada en:

- 💻 **Desarrollo de software a medida** - Aplicaciones web escalables y funcionales
- 🚀 **Innovación tecnológica** - Realidad extendida (XR), VR, AR, MR
- 🎬 **Producción audiovisual** - Vídeo y modelado 3D de alto impacto

**Quasar Dynamics** - *Non sufficit orbis* (El mundo no es suficiente)  
> Transformamos visión tecnológica en resultados reales.

📍 **Valencia, España** | 🌐 <a href="https://quasardynamics.com/" target="_blank" rel="noopener noreferrer">quasardynamics.com</a> | 📧 info@quasardynamics.com

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![Symfony](https://img.shields.io/badge/Symfony-7.4-000000?style=flat&logo=symfony&logoColor=white)](https://symfony.com/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![JWT](https://img.shields.io/badge/JWT-Authentication-000000?style=flat&logo=json-web-tokens&logoColor=white)](https://jwt.io/)
[![GitHub](https://img.shields.io/badge/GitHub-Repository-181717?style=flat&logo=github&logoColor=white)](https://github.com/AndresLabat/Project-manager-backend)

---

## ✨ Características Principales

- 🔐 **Autenticación JWT** - Sistema de autenticación seguro con tokens
- 👥 **Gestión de Usuarios** - CRUD completo con roles (admin/user)
- 📁 **Gestión de Proyectos** - Creación y administración de proyectos
- ✅ **Gestión de Tareas** - Asignación, seguimiento y filtrado de tareas
- 🔍 **Filtrado Avanzado** - Filtros por estado, proyecto y usuario asignado
- 🛡️ **Validación de Datos** - Validación completa de entrada con mensajes claros
- 🔒 **Control de Acceso** - Protección basada en roles (RBAC)
- 📊 **Perfil de Usuario** - Endpoint dedicado para gestión del propio perfil

---

## 🛠️ Stack Tecnológico

- **Framework:** Symfony 7.4
- **PHP:** 8.2+
- **Base de Datos:** MySQL/MariaDB
- **ORM:** Doctrine 3.5
- **Autenticación:** Lexik JWT Authentication Bundle
- **Validación:** Symfony Validator Component

---

## 📋 Requisitos Previos

- PHP >= 8.2
- Composer
- MySQL/MariaDB >= 8.0
- OpenSSL (para generar claves JWT)
- Extensiones PHP: `pdo_mysql`, `openssl`, `sodium` (recomendado)

---

## 🚀 Instalación y Configuración

### 1. Clonar el Repositorio

```bash
git clone https://github.com/AndresLabat/Project-manager-backend.git
cd Project-manager-backend
```

### 2. Instalar Dependencias

```bash
composer install
```

### 3. Configurar Variables de Entorno

Copia el archivo `.env` y crea `.env.local`:

```bash
cp .env .env.local
```

Edita `.env.local` y configura tu base de datos:

```env
DATABASE_URL="mysql://usuario:password@127.0.0.1:3306/project_manager?serverVersion=8.0&charset=utf8mb4"
```

### 4. Generar Claves JWT

**Método Recomendado (Linux/Mac):**

```bash
php bin/console lexik:jwt:generate-keypair
```

**Método Alternativo (Windows o si falla el anterior):**

```bash
mkdir -p config/jwt

# Generar clave privada
openssl genpkey -out config/jwt/private.pem -aes256 -algorithm rsa -pkeyopt rsa_keygen_bits:4096 -pass pass:your_secret_passphrase

# Generar clave pública
openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem -passin pass:your_secret_passphrase
```

**Configurar el passphrase en `.env.local`:**

```env
JWT_PASSPHRASE=your_secret_passphrase
```

### 5. Crear Base de Datos y Ejecutar Migraciones

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### 6. Poblar Base de Datos con Datos de Prueba

```bash
php bin/console app:seed-database
```

Esto creará:
- 1 usuario admin: `admin@test.com` / `Admin1234`
- 2 usuarios regulares: `john@test.com`, `jane@test.com` / `User1234`
- 1 proyecto de prueba
- 2 tareas de ejemplo

### 7. Iniciar el Servidor

```bash
# Con Symfony CLI (recomendado)
symfony server:start

# O con PHP built-in server
php -S localhost:8000 -t public
```

La API estará disponible en: `http://localhost:8000`

---

## 📚 Documentación de la API

### 🔑 Autenticación

Todas las rutas (excepto `/api/login`) requieren autenticación JWT.

#### Login

```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@test.com",
  "password": "Admin1234"
}
```

**Respuesta:**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9..."
}
```

**Uso del Token:**
Incluir en el header de todas las peticiones:
```
Authorization: Bearer {token}
```

---

### 👥 Endpoints de Usuarios

| Método | Endpoint | Descripción | Permisos |
|--------|----------|-------------|----------|
| `GET` | `/api/users` | Listar todos los usuarios | Autenticado |
| `GET` | `/api/users/{id}` | Obtener usuario por ID | Autenticado |
| `POST` | `/api/users` | Crear nuevo usuario | Admin |
| `PUT` | `/api/users/{id}` | Actualizar usuario | Admin |
| `DELETE` | `/api/users/{id}` | Eliminar usuario | Admin |

**Nota:** Los usuarios siempre se crean con rol `user` por defecto. Solo un admin puede cambiar el rol.

**Ejemplo - Crear Usuario:**
```json
POST /api/users
Authorization: Bearer {token}

{
  "name": "Nuevo Usuario",
  "email": "nuevo@test.com",
  "password": "Password123"
}
```

---

### 📁 Endpoints de Proyectos

| Método | Endpoint | Descripción | Permisos |
|--------|----------|-------------|----------|
| `GET` | `/api/projects` | Listar todos los proyectos | Autenticado |
| `GET` | `/api/projects/{id}` | Obtener proyecto por ID | Autenticado |
| `POST` | `/api/projects` | Crear nuevo proyecto | Admin |
| `PUT` | `/api/projects/{id}` | Actualizar proyecto | Admin |
| `DELETE` | `/api/projects/{id}` | Eliminar proyecto | Admin |
| `POST` | `/api/projects/{id}/users/{userId}` | Agregar usuario al proyecto | Admin |
| `DELETE` | `/api/projects/{id}/users/{userId}` | Remover usuario del proyecto | Admin |

**Ejemplo - Crear Proyecto:**
```json
POST /api/projects
Authorization: Bearer {token}

{
  "name": "Mi Proyecto",
  "description": "Descripción del proyecto",
  "startDate": "2024-01-01",
  "endDate": "2024-12-31"
}
```

---

### ✅ Endpoints de Tareas

| Método | Endpoint | Descripción | Permisos |
|--------|----------|-------------|----------|
| `GET` | `/api/tasks` | Listar todas las tareas | Autenticado |
| `GET` | `/api/tasks?status=pending&projectId=1&userId=2` | Filtrar tareas | Autenticado |
| `GET` | `/api/tasks/{id}` | Obtener tarea por ID | Autenticado |
| `POST` | `/api/tasks` | Crear nueva tarea | Admin |
| `PUT` | `/api/tasks/{id}` | Actualizar tarea | Admin |
| `DELETE` | `/api/tasks/{id}` | Eliminar tarea | Admin |
| `POST` | `/api/tasks/{id}/assign` | Asignar usuario a tarea | Admin |
| `POST` | `/api/tasks/{id}/unassign` | Desasignar usuario de tarea | Admin |

**Filtros Disponibles:**
- `status`: `pending`, `in_progress`, `completed`, `cancelled`
- `projectId`: ID del proyecto
- `userId`: ID del usuario asignado

**Ejemplo - Crear Tarea:**
```json
POST /api/tasks
Authorization: Bearer {token}

{
  "title": "Nueva Tarea",
  "description": "Descripción de la tarea",
  "status": "pending",
  "projectId": 1,
  "dueDate": "2024-12-31"
}
```

---

### 👤 Endpoints de Perfil

| Método | Endpoint | Descripción | Permisos |
|--------|----------|-------------|----------|
| `GET` | `/api/profile` | Obtener perfil del usuario autenticado | Autenticado |
| `PUT` | `/api/profile` | Actualizar perfil propio (nombre, email, password) | Autenticado |

**⚠️ Importante sobre el cambio de email:**
- El endpoint de perfil muestra el password (hasheado) y permite actualizarlo
- **Si cambias tu email, el token JWT actual se invalidará automáticamente**
- Deberás hacer login nuevamente con tu nuevo email para obtener un nuevo token
- Esto es por seguridad, ya que el token contiene el email antiguo en su payload

**Ejemplo - Actualizar Perfil:**
```json
PUT /api/profile
Authorization: Bearer {token}

{
  "name": "Nuevo Nombre",
  "email": "nuevo@test.com",
  "password": "NuevaPassword123"
}
```

---

## 🔒 Seguridad y Validaciones

### Control de Acceso

- **Rutas Públicas:** Solo `/api/login`
- **Rutas Autenticadas:** Todos los endpoints `GET` requieren autenticación
- **Rutas de Admin:** Todos los endpoints `POST`, `PUT`, `DELETE` requieren rol `admin`

### Validaciones Implementadas

- ✅ **Email:** Formato válido, normalizado a minúsculas
- ✅ **Password:** Mínimo 8 caracteres, debe contener letras y números
- ✅ **Nombre:** Mínimo 2 caracteres, máximo 255
- ✅ **Rol:** Solo `admin` o `user` permitidos
- ✅ **Estado de Tarea:** Solo `pending`, `in_progress`, `completed`, `cancelled`
- ✅ **Fechas:** Formato válido (YYYY-MM-DD)

### Reglas de Negocio

- Los usuarios siempre se crean con rol `user` por defecto
- Solo los admins pueden cambiar roles de otros usuarios
- Los usuarios no pueden cambiar su propio rol
- Los admins no pueden cambiar passwords de otros usuarios (solo el propio)
- Cambiar el email invalida el token JWT actual

---

## 📁 Estructura del Proyecto

```
project_manager_backend/
├── config/
│   ├── jwt/              # Claves JWT (private.pem, public.pem)
│   ├── packages/         # Configuración de bundles
│   └── routes/           # Definición de rutas
├── migrations/           # Migraciones de base de datos
├── public/               # Punto de entrada (index.php)
├── src/
│   ├── Command/          # Comandos de consola
│   ├── Controller/       # Controladores de la API
│   ├── Entity/           # Entidades Doctrine
│   ├── Manager/          # Lógica de negocio
│   ├── Repository/       # Repositorios de datos
│   ├── Seeder/           # Seeder de base de datos
│   └── Service/          # Servicios (validación, etc.)
└── tests/                # Tests unitarios
```

---

## 🧪 Datos de Prueba

Después de ejecutar el seeder, tendrás acceso a:

**Usuario Admin:**
- Email: `admin@test.com`
- Password: `Admin1234`

**Usuarios Regulares:**
- Email: `john@test.com` / Password: `User1234`
- Email: `jane@test.com` / Password: `User1234`

---

## 🎯 Características Técnicas Destacadas

- ✅ **Arquitectura MVC** con separación de responsabilidades
- ✅ **Repository Pattern** para acceso a datos
- ✅ **Service Layer** para lógica de negocio reutilizable
- ✅ **Validación centralizada** en `ValidationService`
- ✅ **Manejo de errores** consistente en toda la API
- ✅ **Respuestas JSON** estandarizadas
- ✅ **Migraciones de base de datos** versionadas
- ✅ **Seeder** para datos de prueba

---

## 📝 Ejemplo de Uso Completo

```bash
# 1. Login y obtener token
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@test.com","password":"Admin1234"}'

# 2. Usar el token para listar usuarios
curl -X GET http://localhost:8000/api/users \
  -H "Authorization: Bearer {token}"

# 3. Crear un nuevo proyecto
curl -X POST http://localhost:8000/api/projects \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Mi Proyecto",
    "description": "Descripción",
    "startDate": "2024-01-01",
    "endDate": "2024-12-31"
  }'
```

---

## 🐛 Solución de Problemas

### Error: "JWT Token not found"
- Verifica que estés enviando el header: `Authorization: Bearer {token}`
- Asegúrate de que el token no haya expirado (TTL: 1 hora)

### Error: "Access Denied"
- Verifica que tengas el rol necesario (`admin` para POST/PUT/DELETE)
- Los usuarios regulares solo pueden hacer GET

### Error al generar claves JWT
- En Windows, usa el método alternativo con OpenSSL
- Verifica que OpenSSL esté instalado y en el PATH

---

## 📄 Licencia

Este proyecto ha sido desarrollado como **prueba técnica** para <a href="https://quasardynamics.com/" target="_blank" rel="noopener noreferrer">Quasar Dynamics</a>.

**Repositorio:** [github.com/AndresLabat/Project-manager-backend](https://github.com/AndresLabat/Project-manager-backend)

---

## 🎯 Objetivo de la Prueba Técnica

Esta API REST demuestra las siguientes capacidades técnicas implementadas para **Quasar Dynamics**:

- ✅ Arquitectura limpia y escalable con Symfony
- ✅ Implementación de autenticación JWT segura
- ✅ Control de acceso basado en roles (RBAC)
- ✅ Validación y normalización de datos
- ✅ Filtrado avanzado y consultas optimizadas
- ✅ Buenas prácticas de desarrollo (SOLID, Repository Pattern)
- ✅ Documentación completa y profesional
- ✅ Código mantenible y bien estructurado

---

## 👨‍💻 Autor

**Andrés Labat Beltrán**

Desarrollado usando Symfony 7.4

- 🔗 **GitHub:** [@AndresLabat](https://github.com/AndresLabat)
- 📧 **Email:** [andreslabat89@gmail.com](mailto:andreslabat89@gmail.com)
- 💼 **LinkedIn:** [andreslabat](https://www.linkedin.com/in/andreslabat)

**Prueba Técnica para:** <a href="https://quasardynamics.com/" target="_blank" rel="noopener noreferrer">Quasar Dynamics</a>  
**Tecnologías:** PHP 8.2+, Symfony 7.4, Doctrine ORM, JWT Authentication, MySQL  
**Repositorio:** [github.com/AndresLabat/Project-manager-backend](https://github.com/AndresLabat/Project-manager-backend)

### 🛠️ Herramientas de Desarrollo Utilizadas

Durante el desarrollo de esta prueba técnica se han utilizado las siguientes herramientas:

- **XAMPP** - Entorno de desarrollo local (Apache, MySQL, PHP)
- **DBeaver** - Gestión y administración de base de datos
- **Postman** - Testing y documentación de endpoints API

---

**¿Listo para empezar?** 🚀 Ejecuta `php bin/console app:seed-database` y comienza a probar la API!
