# Album de Fotos - Mi Cuaderno

Aplicación web para organizar fotos en álbumes personalizados.

## Requisitos

- PHP 8.0 o superior
- Node.js 18 o superior
- MySQL/MariaDB
- Composer

## Base de Datos

1. Importa el archivo `album.sql` en tu base de datos MySQL
2. Configura las credenciales en `backend/.env`

## Inicio Rápido

### Opción 1: Iniciar todo junto (recomendado)

```bash
start.bat
```

Este script iniciará automáticamente el backend y el frontend.

### Opción 2: Iniciar por separado

#### Backend (PHP)

```bash
start-backend.bat
```

O manualmente:
```bash
cd backend
php -S 0.0.0.0:8000
```

El backend estará disponible en: `http://localhost:8000/api`

#### Frontend (Vue)

```bash
start-frontend.bat
```

O manualmente:
```bash
cd frontend
npm install
npm run dev
```

El frontend estará disponible en: `http://localhost:5173`

## Credenciales de Prueba

- **Email:** demo@email.com
- **Contraseña:** password

## Solución de Problemas

### Error: "No se pudo conectar con el servidor"

Este error significa que el backend PHP no está corriendo.

**Solución:**
1. Ejecuta `start-backend.bat` para iniciar el backend
2. O ejecuta `start.bat` para iniciar ambos servidores
3. Verifica que el puerto 8000 esté disponible
4. Asegúrate de que PHP esté instalado y en el PATH

### Error de base de datos

Verifica que:
1. MySQL/MariaDB esté corriendo
2. La base de datos `album_db` exista
3. Las credenciales en `backend/.env` sean correctas

## Estructura del Proyecto

```
Album_fotos/
├── backend/
│   ├── controllers/
│   ├── models/
│   ├── config/
│   ├── routes/
│   ├── .env
│   └── index.php
├── frontend/
│   ├── src/
│   │   ├── components/
│   │   ├── services/
│   │   ├── stores/
│   │   └── router/
│   ├── package.json
│   └── .env
└── album.sql
```

## API Endpoints

- `POST /api/auth/register` - Registrar usuario
- `POST /api/auth/login` - Iniciar sesión
- `GET /api/auth/verify` - Verificar token
- `GET /api/albumes` - Obtener álbumes
- `POST /api/albumes` - Crear álbum
- `PUT /api/albumes/{id}` - Editar álbum
- `DELETE /api/albumes/{id}` - Eliminar álbum
- `POST /api/albumes/{id}/fotos` - Subir foto
- `DELETE /api/fotos/{id}` - Eliminar foto
- `PUT /api/fotos/{id}/favorita` - Marcar favorita
- `GET /api/user/profile` - Obtener perfil
- `PUT /api/user/profile` - Actualizar perfil
- `PUT /api/user/password` - Cambiar contraseña
