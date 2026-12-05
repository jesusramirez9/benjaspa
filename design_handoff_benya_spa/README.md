# Handoff: Benya Spa — Landing + Portal de clientas + Panel del spa

## Overview
Sistema web para **Benya Spa** (estética, belleza y salud, Perú). Tiene tres partes:
1. **Landing pública** con servicios, precios, test de recomendación, reserva por WhatsApp, formulario de contacto, Club Benya, gift cards, FAQ, ubicación y horarios.
2. **Portal de clientas (Club Benya)**: registro/login, tarjeta de sellos (10.ª sesión gratis), paquete activo, próximas sesiones, progreso de medidas, recibos, beneficios (referidos, cupones, gift cards), cuidados post‑sesión, recordatorios por WhatsApp.
3. **Panel del spa (staff)**: agenda, fichas de clientas (registrar sesión → sello + recibo + medidas), venta de paquetes, bandeja de consultas, edición de precios, imágenes, teléfonos, ubicación y horarios.

**Stack objetivo (versiones exactas):** PHP 8.5.13 · Laravel 13.45 · Livewire 4.4.11 · Tailwind CSS 4 · Laravel Fortify (autenticación) · MySQL. Alpine.js (incluido con Livewire) para micro‑interacciones.

## About the Design Files
Los archivos `.dc.html` de esta carpeta son **referencias de diseño hechas en HTML**: prototipos que muestran el aspecto y comportamiento esperados, **no código de producción**. En el prototipo todo se guarda en `localStorage`; en producción debe ir a base de datos. La tarea es **recrear estos diseños en Laravel 13.45 + Livewire 4.4.11 + Tailwind CSS 4 (PHP 8.5.13)** con sus patrones habituales (Blade components, Livewire components, Form Requests, Policies, Eloquent).

Abre los `.dc.html` en un navegador para verlos funcionar (necesitan `support.js` en la misma carpeta). Accesos demo: clienta `maria@correo.com / benya123`, staff `spa@benyaspa.pe / admin123`.

## Fidelity
**Alta fidelidad (hi‑fi).** Colores, tipografías, espaciados, radios y copys son finales. Recrear fielmente con utilidades de Tailwind.

---

## Design Tokens

### Colores (Tailwind 4: declarar en `resources/css/app.css` dentro de `@theme`, p. ej. `--color-benya-rose: #a24f59;` → clase `bg-benya-rose`)
| token | hex | uso |
|---|---|---|
| `cream` | `#fbf4f1` | fondo general |
| `blush` | `#f3e3de` | bandas, fondos suaves, tabs |
| `blush-2` | `#f7ebe7` | chips, ítem seleccionado |
| `blush-3` | `#f0dcd6` | fondo de imágenes |
| `line` | `#f0e0db` | bordes de tarjetas |
| `line-2` | `#ecd9d3` / `#e6d0ca` | divisores / bordes de inputs |
| `rose` | `#a24f59` | primario (botones, precios, acentos) |
| `rose-dark` | `#7d3741` | hover primario |
| `rose-light` | `#b4626a` | inicio de gradiente gift card |
| `cocoa` | `#3e231e` | títulos, sidebar, tarjetas oscuras |
| `ink` | `#4a2b25` | texto base |
| `muted` | `#6e4c45` / `#7d5c55` / `#8a6a63` | texto secundario (de más a menos contraste) |
| `gold` | `#b0894f` | eyebrows/etiquetas en fondo claro |
| `gold-light` | `#e3c48f` | acentos sobre `cocoa` |
| `gold-pale` | `#f3d9b0` | acentos sobre `rose` |
| `whatsapp` | `#25a35a` (hover `#1e8a4b`) | botones WhatsApp |
| `ok-bg`/`ok` | `#e7f6ec` / `#1f6b3f` | badge “Confirmada / Disponible” |
| `warn-bg`/`warn` | `#fbf0dc` / `#8a5a12` | badge “Por confirmar / Leída” |
| `err-bg`/`err` | `#fbe4e4` / `#a8323f` | errores |

### Tipografía (Google Fonts)
- **Display:** `Cormorant Garamond` 500/600, itálica 500/600 → títulos, precios, números. Los acentos en títulos van en *itálica* color `rose` (o `gold-light` sobre oscuro).
- **Texto/UI:** `Jost` 300/400/500/600.
- Escala: H1 hero `clamp(46px,6vw,76px)` lh 1.02 · H2 sección `clamp(38px,4.5vw,54px)` lh 1.05 · H1 portal 48px · precio grande 40–56px 600 · cuerpo 15–18px lh 1.6 · eyebrow 12px, `letter-spacing:.3em` (.2em en portal), MAYÚSCULAS, 500, color `gold`.
- Logotipo textual: “BENYA SPA” Jost 400, `letter-spacing:.28em`; subtítulo “ESTÉTICA, BELLEZA Y SALUD” 10px `.22em` color `rose` (o `gold-light` sobre oscuro).

### Radios, sombras, espaciado
- Radios: inputs 12px · tarjetas 22–28px · bloques grandes 32–36px · botones/chips `9999px` · arco del hero `280px 280px 24px 24px` · arco de maquillaje `24px 24px 240px 240px`.
- Sombras: hero img `0 30px 60px -30px rgba(122,55,65,.35)` · tarjeta flotante `0 14px 40px -16px rgba(122,55,65,.35)` · hover pack `0 24px 48px -28px rgba(122,55,65,.4)`.
- Contenedor: `max-w-[1200px] mx-auto px-6`. Secciones `pt-20 pb-10` (80/40px). Gaps de grid 20–28px.
- Botón primario: `bg-rose text-white rounded-full px-7 py-[15px] text-[15px] font-medium hover:bg-rose-dark whitespace-nowrap`. Secundario: borde 1px `rose`, texto `rose`, hover `bg-[#f3e1dc]`.
- Placeholder de imagen sin contenido: `repeating-linear-gradient(45deg,#f3e3de 0 12px,#f8ece8 12px 24px)` + etiqueta monoespaciada.

---

## Screens / Views

### A. Landing (`Benya Spa v2.dc.html`) — ruta `/`
Responsive y fluida (grids `repeat(auto-fit,minmax(min(100%,Npx),1fr))`). Todos los precios, imágenes, teléfonos, dirección y horarios vienen de la BD (tabla `settings`, `services`).

1. **Header sticky** (`bg-cream/90 backdrop-blur border-b`): logotipo · nav (Packs reductores, ¿Cuál es para mí?, Facial, Maquillaje, Club Benya) · link “Mi cuenta” (→ login/portal) · botón “Agenda tu cita” (→ `#reserva`).
2. **Hero** 2 columnas: eyebrow “Centro de estética corporal y facial”; H1 “Moldea tu cuerpo y *siéntete increíble*”; párrafo; botones “Ver tratamientos” / “Escríbenos al WhatsApp”; 2 datos: “S/ {mín. de packs}” Packs reductores desde · “50 min” Por sesión liporeductora. Derecha: imagen `hero` en arco 4:5 + tarjeta flotante “TECNOLOGÍA / que moldea tu silueta”.
3. **Banda de beneficios** (`bg-blush`, 4 columnas): Reduce medidas · Mejora la firmeza · Activa la circulación · Bienestar.
4. **Tratamientos corporales “Programas de 10 sesiones”** (2 tarjetas):
   - *Carboxiterapia — Corporal completa* (blanca, imagen izq.): chips de zonas (Abdomen y cintura, Espalda alta y baja, Piernas, Caderas, Brazos), beneficios, precio `carboxi` (S/ 299.90), link “Reservar” (WhatsApp con texto).
   - *Liporeductor Intensivo* (fondo `cocoa`): badge “Abdomen · cintura · 50 min”, lista de 8 ítems (10 sesiones de Carboxiterapia, Gel criogénico, Drenaje linfático, Gimnasia pasiva, Lipocream, Infrarrojo Láser, Lipohidrolipoclasia; 02 sesiones de LipoLáser), precio `lipo` en `gold-light`, botón dorado “Reservar”.
5. **Packs reductores** (grid 4): número en círculo `rose`, “Pack Reductor” itálica, título, zonas, tecnología, chip “N sesiones”, precio. 01 Abdomen & Cintura · Lipoláser · 5 · S/200 | 02 Abdomen, Cintura & Laterales · Ultracavitación y Lipoláser · 6 · S/300 | 03 Espalda Total · Vacunterapia · 7 · S/380 | 04 Espalda + Brazos · Ultracavitación y Vacunterapia · 8 · S/450.
6. **Test “¿Qué tratamiento es para mí?”** (tarjeta blanca 2 col.): 7 chips (Abdomen y cintura → Liporeductor; Rollitos laterales → Pack 02; Espalda → Pack 03; Espalda y brazos → Pack 04; Celulitis o flacidez → Carboxiterapia; Piel del rostro → Facial Glow; Un evento especial → Maquillaje + Peinado). Derecha: resultado con nombre, por qué, detalle, precio (de BD) y “Reservar este tratamiento” (preselecciona el servicio en el formulario de reserva y hace scroll). Estado vacío: “Elige una opción para ver tu recomendación”.
7. **Antes y después**: 3 pares de fotos (Liporeductor, Carboxiterapia, Facial Glow). En producción: galería administrable (`before_after` con 2 imágenes + servicio).
8. **Facial Glow Navideño** (bloque con gradiente `#f6e4dc→#f1d6cf`, toggle on/off desde admin): badge “Especial Navidad”, 12 ítems incluidos (Leche limpiadora, Exfoliación facial, Punta de diamante, Vaporizador, Paleta ultrasónica, Extracción de impurezas, Alta frecuencia*, Mascarilla de colágeno, Máscara LED, Sérum de vitaminas, Hidratación facial, Protector solar; *Según evaluación), precio `facial` + tachado `facialReg`, botón “Agenda con anticipación”.
9. **Studio Makeup · Teresa Balvin — Pack Promoción** (toggle on/off): imagen en arco, Opción 1 Maquillaje de Promoción (`makeup1`), Opción 2 Maquillaje + Peinado Básico (`makeup2`).
10. **Club Benya + Gift card** (2 col.): tarjeta de 10 sellos (oscura) y beneficios (renovar paquete, referir amiga, cumpleaños); gift card con montos S/100/200/300/Facial Glow → “Regalar por WhatsApp”.
11. **Testimonios** (3 tarjetas con ★★★★★, cita en Cormorant itálica, foto circular 44px, nombre y tratamiento). En producción: tabla `testimonials` administrable.
12. **Reserva en línea** `#reserva`: select tratamiento, fecha, hora (09:00–19:00 cada hora), nombre → abre `wa.me/51{wa1}?text=` con: “Hola Benya Spa, quiero reservar una cita. Tratamiento / Fecha / Hora / Nombre”. (Opcional en producción: crear también un `appointment` con estado `pending`.)
13. **FAQ** acordeón (6 preguntas; la última usa los teléfonos de `settings`).
14. **Formulario de contacto** `#consulta`: Nombre*, WhatsApp, Correo (opcional; al menos uno de los dos), Servicio de interés (select), Mensaje* → crea `inquiry` (estado `new`). Muestra “Gracias, {nombre}. Te responderemos muy pronto.” + “Enviar otra consulta”.
15. **Ubicación y horarios**: mapa (`https://www.google.com/maps?q={dirección}&output=embed` en iframe) o placeholder si no hay dirección; dirección + referencia; horarios Lun–Vie / Sáb / Dom (“Por confirmar” / “Con cita previa” por defecto).
16. **Contacto** (bloque `rose`): “#BenyaSpaPiensaEnTi”, “Agenda tu cita hoy”, 2 tarjetas WhatsApp + teléfono fijo.
17. **Footer** y **botón flotante WhatsApp** (fijo abajo a la derecha, `bg-whatsapp`).
18. **Popup cupón de bienvenida** (a los 6 s, una vez por visitante — cookie): “10% de descuento en tu primera cita”, nombre + WhatsApp → muestra código `BENYA10` y botón para usarlo por WhatsApp. En producción guardar como `lead`.

### B. Autenticación (Fortify) — `/login`, `/register`, `/forgot-password`
Layout 2 columnas: izquierda `bg-cocoa` con logotipo, H1 “Tu espacio en *Club Benya*”, texto y 5 círculos de sello; derecha formulario (máx. 420px) con tabs “Ingresar / Crear cuenta” (`bg-blush` pill, tab activa blanca).
- Login: Correo, Contraseña, botón “Ingresar”. Añadir link “¿Olvidaste tu contraseña?”.
- Registro: Nombre y apellido, Correo, WhatsApp (9 dígitos, se guarda con prefijo 51), Contraseña (mín. 8 en producción). Al registrarse: crear `client_profile`, código de referido único `{NOMBRE}-{3 chars}` y cupón `BENYA10`. Campo opcional “Código de referido” para acreditar a quien la invitó.
- Errores en caja `err-bg`.
- Tras login: `role=client` → `/mi-cuenta`; `role=staff|admin` → `/panel`.

### C. Portal de clienta (`Benya Spa Portal.dc.html`, rol clienta) — `/mi-cuenta/*`
Layout: sidebar fija 250px `bg-cocoa` (logotipo + “CLUB BENYA”, nav, nombre, “Cerrar sesión”) + main `px-12 py-11 max-w-[1180px]`. Ítem activo `bg-white/10 text-white`; inactivo `text-[#cbb2ab]`.
1. **Inicio**: “Hola, {nombre}”. Fila 1 (3 tarjetas): *Próxima sesión* (`bg-rose`: fecha larga en Cormorant 38px, hora · servicio, badge estado, botón “Separar sesión”) · *Paquete activo* (nombre, barra de progreso, “X de N sesiones”, “Te quedan N”; si quedan ≤3 → link “Renovar mi paquete” a WhatsApp) · *Tarjeta de sellos* (`bg-cocoa`, 10 círculos en grid 5×2: ✓ dorado los ganados, número los pendientes, el 10.º “Regalo”; texto “Te faltan N sesiones para tu sesión de regalo” / “¡Tu próxima sesión es de regalo!”). Fila 2: *Mi progreso desde el inicio* (diferencias de cintura, abdomen y peso) · *Recordatorios por WhatsApp* (switch + vista previa del mensaje en burbuja verde).
2. **Mis sesiones**: lista (bloque de fecha mes/día, servicio, día y hora, badge estado, “Cancelar”) + formulario “Separar nueva sesión” (tratamiento, fecha ≥ hoy, hora) → crea cita `pending`. Nota: “El spa confirmará tu sesión y te llegará un recordatorio por WhatsApp un día antes.”
3. **Mi progreso**: 3 tarjetas (Cintura/Abdomen/Peso: diferencia grande, “inicio → actual”), gráfico de barras de cintura por sesión (última barra `rose`, resto `#e8c8c2`; etiqueta “S1 · 14 nov”), tabla Fecha/Cintura/Abdomen/Peso (más reciente arriba).
4. **Recibos**: tabla N.º (monoespaciada) · Fecha · Concepto · Pago · Monto · “Ver” → modal de recibo (logotipo, N.º, clienta, fecha, concepto, medio de pago, total). En producción añadir “Descargar PDF” (barryvdh/laravel-dompdf).
5. **Beneficios**: bloque `rose` “Refiere a una amiga — Ambas reciben una sesión extra” con código y “Compartir por WhatsApp”; *Mis cupones* (código, descripción, badge Disponible/Usado); *Mis gift cards* (tarjeta con gradiente `#b4626a→#7d3741`, monto en `gold-pale`).
6. **Cuidados**: tarjetas por tecnología (Carboxiterapia; Lipoláser y Ultracavitación; Vacunterapia y Drenaje; Facial Glow), 4 recomendaciones cada una con borde izquierdo dorado; las del tratamiento de la clienta primero, con badge “Tu tratamiento” y borde `rose`.

### D. Panel del spa (rol staff/admin) — `/panel/*`
Mismo layout con sidebar (“PANEL DEL SPA”).
1. **Agenda**: citas futuras de todas las clientas ordenadas por fecha: bloque fecha, clienta, hora · servicio, badge, “Confirmar” (si pendiente), “Enviar recordatorio” (link `wa.me/{teléfono clienta}` con mensaje), “Ver ficha”.
2. **Clientas**: lista izquierda (260px; nombre, “N/9 sellos · Paquete activo|Sin paquete”) + ficha: cabecera (nombre, correo · teléfono, sellos, paquete). **Registrar sesión** (tratamiento, cintura/abdomen/peso, monto cobrado, medio de pago [Incluido en paquete, Yape, Plin, Efectivo, Tarjeta]) → reglas abajo. El botón cambia a “Canjear sesión de regalo” si tiene 9 sellos. **Vender paquete** (select con precio actual) → asigna paquete + recibo. **Últimos recibos** (4).
3. **Consultas**: bandeja (punto `rose` si es nueva, nombre con elipsis, fecha, servicio, extracto) + detalle (nombre, contacto, badge estado, servicio, fecha, mensaje, “Responder por WhatsApp”, “Responder por correo” (mailto), “Marcar como respondida”, “Eliminar”). Abrir una nueva → estado `read`. Contador de nuevas en el menú: “Consultas (2)”.
4. **Precios**: 10 filas (etiqueta + sección + input con prefijo “S/”): carboxi, lipo, pack1–pack4, facial, facialReg, makeup1, makeup2. Botones “Guardar y publicar”, “Descartar cambios”, “Restaurar precios originales”. Validación: numérico ≥ 0.
5. **Imágenes**: grid de 9 tarjetas (hero, carboxi, lipo, pack1–4, facial, makeup) con vista 4:3, estado “Imagen original/personalizada”, “Cambiar imagen” (upload) y “Restaurar”. Redimensionar a máx. 1600px (Intervention Image) y guardar en `storage/app/public/site`.
6. **Contacto y horarios**: grupos Teléfonos (WhatsApp principal* — usado en todos los botones; WhatsApp secundario; Teléfono fijo), Ubicación (Dirección, Referencia), Horarios (Lun–Vie, Sábado, Domingo). Vista previa del mapa sticky. Validación: WhatsApp principal 9 dígitos.

---

## Reglas de negocio
- **Sellos:** cada sesión registrada suma 1 sello (máx. 9). Si la clienta tiene 9 al registrar, la sesión es **de regalo**: recibo S/ 0.00 “{tratamiento} · Sesión de regalo Club Benya”, sellos → 0, no descuenta del paquete.
- **Paquetes:** al registrar una sesión de un tratamiento con paquete activo (`used < total`), `used++`. Si monto > 0 se emite recibo. Paquete activo = el primero con sesiones restantes.
- **Recibos:** correlativo `B001-0000` (serie configurable).
- **Medidas:** si se ingresa alguna, se guarda un registro; las vacías heredan la última.
- **Citas:** estados `pending` (Por confirmar) → `confirmed` (Confirmada) → `done` / `cancelled`. Registrar sesión marca como `done` la cita del día de ese servicio.
- **Recordatorios:** si `reminders_enabled`, enviar WhatsApp 24 h antes (Scheduler `->hourly()` + Job). Proveedor: WhatsApp Cloud API (Meta) o Twilio; dejar un `WhatsAppChannel` de notificación intercambiable. Mientras no exista API, el panel usa links `wa.me`.
- **Referidos:** al registrarse con código válido, crear cupón “1 sesión extra” para ambas y `referrals_count++` de quien refiere.
- **Cupón bienvenida `BENYA10`:** 10% en primera cita, un uso por clienta.
- Todo dato editable desde el panel invalida la caché de la landing (`Cache::forget('site.settings')`).

## Modelo de datos (migraciones sugeridas)
- `users` (Fortify): name, email, password, phone, role enum(`client`,`staff`,`admin`), remember_token, email_verified_at.
- `client_profiles`: user_id, stamps tinyint, referral_code unique, referred_by nullable, referrals_count, reminders_enabled bool, birthday nullable.
- `services`: key unique (carboxi, lipo, pack1…), name, category (corporal, pack, facial, makeup), sessions, price decimal(8,2), regular_price nullable, description, includes json, zones json, technology, image_path, is_active, sort.
- `client_packages`: user_id, service_id, total_sessions, used_sessions, price_paid, purchased_at.
- `appointments`: user_id, service_id, date, time, status, notes, reminded_at.
- `treatment_sessions`: user_id, service_id, client_package_id nullable, staff_id, is_free bool, performed_at.
- `measurements`: user_id, treatment_session_id nullable, waist, abdomen, weight, measured_at.
- `receipts`: user_id, number unique, concept, amount, payment_method enum(yape, plin, cash, card, club), issued_at.
- `coupons`: user_id nullable, code, description, discount_type, value, used_at.
- `gift_cards`: code unique, amount, service_id nullable, purchaser_name, recipient_user_id nullable, redeemed_at.
- `inquiries`: name, phone, email, service_label, message, status enum(new, read, answered), answered_by.
- `settings` (key/value o columnas): whatsapp_primary, whatsapp_secondary, phone, address, address_reference, hours_weekdays, hours_saturday, hours_sunday, image_hero, show_christmas_promo, show_makeup, show_welcome_popup.
- `testimonials`, `before_afters` (opcional, administrables).
- `care_guides`: title, technology, items json, service_ids json.

## Arquitectura Laravel sugerida
- **Versiones:** PHP 8.5.13, Laravel 13.45, Livewire 4.4.11, Tailwind CSS 4 (CSS-first, `@tailwindcss/vite`, sin `tailwind.config.js`).
- **Rutas:** `/` (Livewire `Landing`), Fortify (`/login`, `/register`, `/forgot-password`, `/reset-password`), `/mi-cuenta` middleware `auth, role:client`, `/panel` middleware `auth, role:staff,admin`.
- **Fortify:** `Fortify::loginView`, `registerView`, `requestPasswordResetLinkView`, `resetPasswordView` con las vistas Blade descritas; `CreateNewUser` crea perfil, código de referido y cupón; `LoginResponse` personalizado que redirige según rol. Activar `Features::resetPasswords()` y opcionalmente `emailVerification()`.
- **Livewire (páginas full‑page):**
  - Público: `Landing` con subcomponentes `TreatmentQuiz`, `BookingForm`, `ContactForm`, `WelcomeCouponModal`, `Faq`.
  - Clienta: `Client\Dashboard`, `Client\Appointments`, `Client\Progress`, `Client\Receipts` (+ `ReceiptModal`), `Client\Benefits`, `Client\CareGuides`.
  - Staff: `Staff\Agenda`, `Staff\Clients` (+ `RegisterSessionForm`, `SellPackageForm`), `Staff\Inquiries`, `Staff\Prices`, `Staff\Images` (`WithFileUploads`), `Staff\ContactSettings`.
- **Servicios:** `LoyaltyService::registerSession(User, Service, array $data)` en transacción (sellos, paquete, recibo, medidas, cita). `ReceiptNumberGenerator`. `WhatsAppLink::to($phone, $text)` helper.
- **Policies:** clienta solo ve sus datos; staff gestiona todo; admin además precios/imágenes/ajustes.
- **Blade components:** `x-benya.button`, `x-benya.card`, `x-benya.eyebrow`, `x-benya.badge`, `x-benya.input`, `x-benya.stamp-card`, `x-benya.sidebar`, `x-benya.price`.
- **Toasts:** evento Livewire `notify` + Alpine (pill `bg-cocoa text-white` centrado abajo, 2.6 s).
- **Seeders:** servicios con precios actuales, ajustes de contacto, usuario admin, 3 clientas demo (ver datos en el prototipo).

## Interactions & Behavior
- Scroll suave a anclas. Hover de botones: cambio de color (sin animaciones extra).
- Test: selección única; chip activo `bg-rose text-white`.
- Acordeón FAQ: una abierta a la vez, signo +/−.
- Modal recibo/popup: overlay `rgba(62,35,30,.45)`, cerrar al hacer clic fuera o en ×.
- Switch recordatorios: 48×28, verde `#25a35a` activo / `#d9c9c4` inactivo.
- Responsive: landing totalmente fluida; portal pensado para escritorio (sidebar 250px). En móvil, convertir la sidebar en barra superior o drawer.

## Assets
`img/` — fotos recortadas de los flyers del spa (baja resolución, **reemplazar por originales**): `lipo.png` (hero y liporeductor), `carboxi.png`, `pack1-4.png`, `facial.png`, `makeup.png`. `menu-1…5.png` son los flyers originales con toda la info de servicios y precios.

## Files
- `Benya Spa v2.dc.html` — landing (referencia principal).
- `Benya Spa Portal.dc.html` — login/registro, portal de clienta y panel del spa.
- `Benya Spa.dc.html` — primera versión de la landing (solo referencia).
- `support.js`, `image-slot.js` — runtime para abrir los prototipos.
- `img/` — imágenes.
- `PROMPT.md` — prompt listo para pegar en Claude Code.
