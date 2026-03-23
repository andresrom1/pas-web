# Guía de Ejecución Local - PAS Opportunities

Para probar todo el sistema en tu máquina local, sigue estos pasos en orden.

## 1. Requisitos Previos

Asegúrate de tener instalados:
- **PHP 8.2+** y **Composer**
- **Node.js** y **NPM**
- **Flutter SDK**
- Un servidor de Base de Datos (MySQL, PostgreSQL o SQLite)
- **Redis** (recomendado para colas y WebSockets localmente)

---

## 2. Backend & Frontend Web (Laravel + Vue)

Ubícate en la carpeta del proyecto Laravel (`infrared-pinwheel`):

1.  **Instalar dependencias:**
    ```bash
    composer install
    npm install
    ```
2.  **Configurar Entorno (.env):**
    Copia el archivo `.env.example` a `.env` y configura tu base de datos. Asegúrate de tener:
    ```env
    BROADCAST_CONNECTION=reverb
    QUEUE_CONNECTION=database # O redis si lo tienes
    ```
3.  **Base de Datos & Clave:**
    ```bash
    php artisan key:generate
    php artisan migrate:fresh --seed
    ```
4.  **Ejecutar Servicios (Abre 4 terminales diferentes):**
    - **Terminal 1 (Web Server):** `php artisan serve`
    - **Terminal 2 (WebSockets):** `php artisan reverb:start`
    - **Terminal 3 (Procesar Colas):** `php artisan queue:work`
    - **Terminal 4 (Vite/Vue):** `npm run dev`

---

## 3. App Móvil (Flutter)

Ubícate en la carpeta `pas_mobile`:

### Paso Crítico: Configurar la IP
Para que tu teléfono vea a tu computadora:
1.  Busca la IP local de tu PC (en Windows: `ipconfig`). Ejemplo: `192.168.1.50`.
2.  Abre el archivo `lib/src/services/auth_service.dart`.
3.  Cambia la `baseUrl` para usar tu IP y el puerto de Laravel:
    ```dart
    final Dio _dio = Dio(BaseOptions(
      baseUrl: 'http://192.168.1.50:8000/api', // Reemplaza con tu IP
      headers: {'Accept': 'application/json'},
    ));
    ```

### Ejecutar:
1.  Conecta tu teléfono con depuración USB activa.
2.  Ejecuta:
    ```bash
    flutter pub get
    flutter run
    ```

---

## 4. Datos de Prueba
Si usaste `--seed` al migrar, puedes entrar con:
- **Email:** `pas@example.com`
- **Password:** `password`

Para simular una nueva oportunidad desde el backend, puedes usar este comando de Artisan (si lo implementaste) o disparar el Webhook desde una herramienta como Postman al endpoint:
`POST /api/webhooks/opportunity`
