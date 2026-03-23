# PAS Opportunities - Manual de Despliegue (Railway)

Este documento detalla los pasos para desplegar la plataforma **PAS Opportunities** en Railway.

## Requisitos Previos

- Cuenta en [Railway.app](https://railway.app)
- Repositorio de GitHub conectado
- Proyecto de Firebase (para FCM)

## 1. Configuración de Servicios en Railway

Debes crear los siguientes recursos en tu proyecto de Railway:
1. **PostgreSQL**: Base de datos principal.
2. **Redis**: Para colas y caché.
3. **Servicio Laravel**: Desde el repositorio de GitHub.

## 2. Variables de Entorno (.env)

Configura las siguientes variables en el dashboard de Railway:

### Base de Datos & Cache
```env
DB_CONNECTION=pgsql
CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
```

### Laravel Reverb (WebSockets)
```env
REVERB_APP_ID=your-app-id
REVERB_APP_KEY=your-app-key
REVERB_APP_SECRET=your-app-secret
REVERB_HOST=your-railway-url.up.railway.app
REVERB_PORT=443
REVERB_SCHEME=https
```

### Firebase (Push Notifications)
```env
FIREBASE_PROJECT_ID=your-project-id
FIREBASE_SERVER_KEY=your-fcm-server-key
```

### App Configuration
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-railway-url.up.railway.app
APP_KEY=base64:your-secret-key
```

## 3. Despliegue Automático

El archivo `railway.json` y el `Procfile` se encargarán de:
1. Ejecutar las migraciones (`php artisan migrate --force`).
2. Levantar el servidor web.
3. Iniciar el servidor de WebSockets (Reverb).
4. Iniciar el worker de colas para procesar las oportunidades.

## 4. App Móvil (Flutter)

Para conectar la app móvil al entorno de producción:
1. Edita `lib/src/services/auth_service.dart`.
2. Actualiza la `baseUrl` con tu URL de Railway.
3. Compila la app para Android/iOS.
