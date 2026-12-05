Construye en este repositorio la aplicación web completa de **Benya Spa** con estas versiones exactas (fíjalas en `composer.json` / `package.json`):

- **PHP 8.5.13**
- **Laravel 13.45**
- **Livewire 4.4.11**
- **Tailwind CSS 4** (configuración CSS-first con `@import "tailwindcss";` y `@theme` en `resources/css/app.css`, plugin `@tailwindcss/vite`; sin `tailwind.config.js`)
- **Laravel Fortify** (versión compatible con Laravel 13) para la autenticación
- Base de datos MySQL

Lee primero `README.md` de esta carpeta: contiene los tokens de diseño, cada pantalla con sus textos exactos, las reglas de negocio, el modelo de datos y la arquitectura sugerida. Abre `Benya Spa v2.dc.html` y `Benya Spa Portal.dc.html` en el navegador como referencia visual y de comportamiento (son prototipos HTML; no copies su código, recréalo con Blade/Livewire/Tailwind).

Entregables, en este orden:
1. Instalación y configuración: Tailwind 4 con la paleta `benya` declarada en `@theme` (`--color-benya-rose: #a24f59;` etc.) y fuentes `--font-display: "Cormorant Garamond"` + `--font-sans: "Jost"`; usa las convenciones de Livewire 4 (componentes y páginas full-page); Fortify con vistas personalizadas (login/registro en pestañas, recuperar contraseña) y redirección por rol (`client` → `/mi-cuenta`, `staff|admin` → `/panel`); middleware `role`.
2. Migraciones, modelos, relaciones, factories y seeders (servicios con precios actuales, ajustes de contacto, admin `spa@benyaspa.pe`, 3 clientas demo).
3. Landing pública `/` con todas las secciones del README, con precios, imágenes, teléfonos, dirección, horarios y toggles leídos desde la BD (con caché). Formulario de contacto que guarda consultas, reserva que crea cita pendiente y abre WhatsApp, test de recomendación, popup de cupón.
4. Portal de clienta: Inicio, Mis sesiones, Mi progreso, Recibos (con PDF), Beneficios, Cuidados.
5. Panel del spa: Agenda, Clientas (registrar sesión con `LoyaltyService` en transacción, vender paquete), Consultas, Precios, Imágenes (upload con redimensionado), Contacto y horarios.
6. Recordatorios por WhatsApp 24 h antes (Job + Scheduler) con un canal de notificación intercambiable; mientras no haya credenciales, usar links `wa.me`.
7. Policies, Form Requests con mensajes en español, tests Pest de: registro (crea perfil + cupón + código de referido), sello y sesión de regalo, consumo de paquete, numeración de recibos, permisos por rol.

Todo el texto de la interfaz en español (Perú), moneda `S/` con 2 decimales. Respeta la fidelidad visual del README (colores hex, tipografías, radios, espaciados).
