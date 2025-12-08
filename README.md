# Project Manager Backend

API REST para gestión de proyectos, tareas y usuarios.

## Requisitos

- PHP >= 8.2
- Composer
- Symfony 7.4
- MySQL/MariaDB

## Instalación

1. Clonar el repositorio
2. Instalar dependencias:
   ```bash
   composer install
   ```

3. Configurar variables de entorno:
   ```bash
   cp .env .env.local
   ```
   Editar `.env.local` con tus credenciales de base de datos.

4. **Generar claves JWT** (requerido para autenticación):
   
   **Método oficial (recomendado):**
   ```bash
   php bin/console lexik:jwt:generate-keypair
   ```
   
   **Si falla en Windows, usar OpenSSL directamente:**
   ```bash
   mkdir -p config/jwt
   openssl genpkey -out config/jwt/private.pem -aes256 -algorithm rsa -pkeyopt rsa_keygen_bits:4096 -pass pass:project_manager_jwt_passphrase
   openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem -passin pass:project_manager_jwt_passphrase
   ```
   
   Esto generará las claves en `config/jwt/private.pem` y `config/jwt/public.pem`.

5. Configurar la variable de entorno `JWT_PASSPHRASE` en `.env.local`:
   ```
   JWT_PASSPHRASE=project_manager_jwt_passphrase
   ```

6. Ejecutar migraciones:
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

## Uso

Iniciar el servidor:
```bash
symfony server:start
# o
php -S localhost:8000 -t public
```

## Endpoints

- `POST /api/login` - Autenticación (público)
- `GET /api/users` - Listar usuarios (privado)
- `POST /api/users` - Crear usuario (privado)
- `GET /api/projects` - Listar proyectos (privado)
- `POST /api/projects` - Crear proyecto (privado)
- `GET /api/tasks` - Listar tareas (privado)
- `POST /api/tasks` - Crear tarea (privado)

## Autenticación

Las rutas privadas requieren un token JWT. Para obtenerlo:

1. Hacer login: `POST /api/login` con `email` y `password`
2. Recibir el token en la respuesta
3. Incluir el token en el header: `Authorization: Bearer {token}`

