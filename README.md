# FoodBridge

Plataforma web de rescate y donación de alimentos próximos a vencer en Huancayo, Junín.
Conecta a donantes (comercios y personas) con organizaciones sociales y voluntarios.

## Funciones
- Roles: administrador, donante, organización social y voluntario.
- CRUD de donaciones, organizaciones, puntos de recojo y categorías.
- Flujo de estados: publicada, reservada, en camino, entregada y vencida.
- Verificación de organizaciones por el administrador.
- Contacto por WhatsApp entre las partes involucradas.
- Panel con métricas de impacto (kg rescatados, donaciones entregadas).

## Tecnologías
Laravel (PHP), MySQL 8, Docker, nginx y Bootstrap 5.

## Ejecución
    docker compose up -d --build
    docker compose exec app php artisan migrate --seed

Abrir http://localhost:8080

Usuarios de prueba (contraseña `password`): admin@foodbridge.test, donante@foodbridge.test, org@foodbridge.test, voluntario@foodbridge.test

## Autora
Joselyn Thania Cruz Borda · Programación Web · Universidad Continental
