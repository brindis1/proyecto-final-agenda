# Agenda de Contactos Full Stack (Vue 3 + PHP REST API + MySQL)

Proyecto Final de **Programación Web**: aplicación web desacoplada para la gestión personal de contactos con autenticación mediante token propietario en base de datos, carga de imágenes y aislamiento de datos por usuario.

## Integrantes y Roles

> Actualiza esta sección con los nombres reales de los integrantes del equipo y sus cuentas de GitHub.

| Integrante | Rol | Responsabilidades |
| --- | --- | --- |
| Integrante 1 | Back-End & Base de Datos | Esquema MySQL, PDO, autenticación por token, endpoints PHP y publicación en hosting |
| Integrante 2 | Front-End Core & Auth | Configuración de Vue 3, Router, Pinia, `config.json`, login, registro y perfil |
| Integrante 3 | Front-End Contactos & UI | Vistas CRUD de contactos, carga de imágenes, validaciones y publicación en GitHub Pages |

## Arquitectura del Monorepo

```text
/
├── frontend/                  # Aplicación Vue 3 (Composition API, Vue Router, Pinia)
│   ├── public/config.json     # URL dinámica del API (sin recompilar)
│   ├── src/
│   │   ├── config/api.js      # Lectura dinámica de ./config.json
│   │   ├── router/            # Rutas protegidas y de invitados
│   │   ├── services/          # Cliente HTTP (fetch + Bearer token)
│   │   ├── stores/            # Estado global de autenticación con Pinia
│   │   ├── utils/             # Validaciones de formularios e imágenes
│   │   ├── components/        # Navbar, AlertBanner, ConfirmModal, AvatarImg
│   │   └── views/             # Login, Registro, Listado, Detalle, Crear/Editar, Perfil
│   └── vite.config.js         # Configurado con base: './' para GitHub Pages
├── backend/                   # API REST en PHP nativo con PDO y MySQL
│   ├── database.sql           # Script de creación de tablas usuarios y contactos
│   └── api/
│       ├── .htaccess          # Reenvío de cabecera Authorization en Apache
│       ├── config/            # database.php, cors.php, auth.php, helpers.php
│       ├── auth/              # login, registrar, perfil, editar, logout
│       ├── contactos/         # listar, detalle, crear, actualizar, eliminar
│       └── uploads/           # Imágenes de usuarios y contactos
└── README.md
```

## Requisitos Técnicos Implementados

### Back-End (`/backend`)
- **PHP 7.4+ / 8+ con PDO** y sentencias preparadas (`prepare`, `execute`) en todas las consultas.
- **CORS habilitado** (`api/config/cors.php`) para peticiones cruzadas desde GitHub Pages y respuestas `OPTIONS` 200.
- **Autenticación por token propietario** (`bin2hex(random_bytes(32))`) almacenado en MySQL con expiración de 24 horas validada mediante `NOW()`.
- **Aislamiento por `usuario_id`**: ningún usuario puede consultar, editar o eliminar contactos de otro usuario.
- **Subida de imágenes** (`JPG`, `PNG`, `WEBP`, máx. 5 MB) validada por MIME real (`finfo`) y `getimagesize()`, almacenada en `/api/uploads/usuarios/` y `/api/uploads/contactos/` devolviendo URL pública completa.
- **Sanitización y seguridad**: limpieza con `strip_tags()` y `htmlspecialchars()`, hashing de contraseñas con `password_hash()` / `password_verify()`, y ocultamiento de errores internos de SQL.

### Front-End (`/frontend`)
- **Vue 3** (`<script setup>`), **Vue Router** (`createWebHashHistory` compatible con GitHub Pages) y **Pinia** (+ `localStorage`).
- Lectura dinámica del API desde `/frontend/public/config.json` mediante `fetch('./config.json')` en `src/config/api.js`.
- Envío automático del header `Authorization: Bearer TOKEN` en rutas protegidas.
- Validación previa en formularios e imágenes (`JPG`, `PNG`, `WEBP`) y previsualización local antes de subir.
- Confirmación previa antes de eliminar contactos.

## Puesta en Marcha

### 1. Base de Datos y Back-End
1. Crea la base de datos ejecutando `backend/database.sql` en MySQL o MariaDB.
2. Configura las variables de entorno `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` en tu hosting/servidor, o ajusta los valores por defecto en `backend/api/config/database.php`.
3. Sube la carpeta `backend/` a tu hosting PHP o VPS (por ejemplo AlwaysData, AwardSpace, Railway o Render) asegurando permisos de escritura en `backend/api/uploads/usuarios/` y `backend/api/uploads/contactos/`.

### 2. Front-End
1. Edita `frontend/public/config.json` con la URL pública real de tu API:
   ```json
   {
     "API_URL": "https://tu-dominio.alwaysdata.net/api"
   }
   ```
2. Instala dependencias y ejecuta en desarrollo o compila para producción:
   ```bash
   cd frontend
   npm install
   npm run dev
   npm run build
   ```
3. Publica en **GitHub Pages** usando el flujo automático incluido en `.github/workflows/deploy-frontend.yml`:
   - En GitHub, entra a **Settings → Pages → Build and deployment → Source** y selecciona **GitHub Actions**.
   - Cada `git push` a `master` o `main` compilará `frontend/` y publicará `frontend/dist/` automáticamente en `https://brindis1.github.io/proyecto-final-agenda/`.

## Endpoints del API

| Método | Endpoint | Formato de envío | Descripción |
| --- | --- | --- | --- |
| `POST` | `/api/auth/login.php` | `application/json` | Inicia sesión y devuelve token |
| `POST` | `/api/auth/registrar.php` | `multipart/form-data` | Registra un nuevo usuario |
| `GET` | `/api/auth/perfil.php` | Bearer Token | Devuelve datos del usuario autenticado |
| `POST` | `/api/auth/editar.php` | `multipart/form-data` + Token | Actualiza perfil y foto |
| `POST` | `/api/auth/logout.php` | `application/json` + Token | Invalida el token en base de datos |
| `GET` | `/api/contactos/listar.php` | Bearer Token | Lista contactos del usuario |
| `GET` | `/api/contactos/detalle.php?id=1` | Query + Token | Obtiene detalle de un contacto |
| `POST` | `/api/contactos/crear.php` | `multipart/form-data` + Token | Crea un contacto (`nombre` y `telefono` obligatorios; `foto` opcional) |
| `POST` | `/api/contactos/actualizar.php` | `multipart/form-data` + Token | Actualiza un contacto existente |
| `POST` | `/api/contactos/eliminar.php` | `application/json` + Token | Elimina un contacto propio |

