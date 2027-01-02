# MediBook · cuaderno de turnos y citas médicas

Sistema de citas médicas para una clínica o red de consultorios de Santa Cruz de la Sierra (Bolivia): **web pública** con buscador de doctor y horario libre, y **panel por rol** (paciente, doctor, recepción y administración). PHP puro (≥ 8.1), MySQL, Tailwind compilado y JavaScript ligero, sin frameworks.

> Todos los datos (doctores, pacientes, CI, teléfonos, precios y perfiles de redes) son **ficticios**. Los cobros son **simulados**: no se mueve dinero real. MediBook no da diagnósticos ni atiende urgencias.

## Identidad
Metáfora propia: el **cuaderno de turnos**: renglones, espiral y boletos perforados. Paleta ciruela de tinta, mostaza de resaltador y jade de sello sobre papel crema; tipografía Fraunces (títulos) y DM Sans (texto).

## Qué incluye
- **Web pública**: hero, cinta de especialidades, buscador con boletos de horario libre, doctores, preguntas, cierre por WhatsApp, mascota **Turnito** (chat con respuestas guiadas, en ventana) y **seguimiento de turno** con espera estimada.
- **Panel**: citas (reservar, reprogramar, cancelar, siguiente paso), sala de turnos del día, pacientes, doctores, disponibilidad semanal, especialidades, historial clínico y recetas simples, cobros simulados, avisos, reportes, usuarios y roles, auditoría y ajustes.
- **Privacidad por rol en el servidor**: el paciente solo ve lo suyo; el doctor, sus citas, pacientes e historial; recepción no ve historiales clínicos; administración ve todo. Hay pruebas para cada caso.
- **Idea propia**: turno numerado con **espera estimada** (según la duración de cada consulta y la cola de cada doctor), visible en la sala y en el seguimiento público.
- Un hueco único en la base de datos impide dos citas activas con el mismo doctor a la misma hora, aunque fallen las reglas de la aplicación.
- **Arma tu chequeo**: el visitante junta consultas (o elige un plan), ve el total con los precios vigentes y un descuento referencial (5% con dos, 10% con tres o más) y lo pide por WhatsApp.
- **Aviso de horario liberado**: el paciente toca «Avísame si se libera antes» y recibe un aviso interno cuando su doctor libera un horario anterior (cancelación o reprogramación).

## Capturas
![Portada](docs/screenshots/portada.png)
![Arma tu chequeo](docs/screenshots/chequeo.png)
![Ingreso](docs/screenshots/login.png)
![Registro](docs/screenshots/registro.png)
![Panel de administración](docs/screenshots/panel.png)

## Puesta en marcha
```bash
composer install
npm install && npm run css        # el CSS compilado ya viene en el repositorio
cp .env.example .env              # ajusta DB_* y DEMO_CLAVE
php bin/migrar.php                # migraciones versionadas en database/migrations
php bin/sembrar.php               # datos de ejemplo (solo con APP_ENV=local)
composer serve                    # http://127.0.0.1:50450
```
Con `APP_ENV=local` y `DEMO_CLAVE` definida, la pantalla de ingreso muestra el **acceso rápido por rol** (las cuentas salen de variables de entorno y no existen en producción).

## Pruebas y calidad
```bash
php bin/lint.php                  # sintaxis de todo el proyecto
DB_NAME=medibook_test vendor/bin/phpunit
```
Las pruebas solo corren sobre una base cuyo nombre termina en `_test`; la vacían y la siembran al empezar.

## Estructura
`public/` (entrada y assets) · `src/Core` (núcleo) · `src/Panel` (motor de módulos) · `src/Modulos` (definición de cada módulo) · `src/Services` (reglas de citas y agenda) · `src/Http` (controladores y rutas) · `views/` · `database/migrations/` · `tests/`.

## Límites honestos
Sin envío real de correos ni WhatsApp (los avisos son internos), sin pasarela de pago, sin recordatorios automáticos. Las imágenes son ilustraciones SVG propias, no fotografías.
