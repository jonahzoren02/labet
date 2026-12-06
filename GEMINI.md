# Reglas de Proyecto: Laravel 13 + Filament v5

## 1. Ahorro estricto de tokens (Prioridad Máxima)
- Sé directo y conciso. Cero saludos, cero explicaciones largas, cero resúmenes al finalizar.
- NO explores ni busques archivos por tu cuenta. Lee únicamente los archivos que mencione explícitamente con `@`.
- Haz solo el cambio puntual solicitado. No refactorices código vecino ni agregues mejoras no pedidas.
- NO ejecutes comandos `php artisan` ni pruebas automáticas en terminal sin pedir confirmación primero.
- Si una tarea requiere modificar más de 2 archivos, escribe primero un plan de máximo 3 líneas y espera mi aprobación.

## 2. Convenciones de Laravel 13 y Filament v5
- Usa PHP 8.3+ con tipado estricto (`declare(strict_types=1);` cuando aplique) y sintaxis moderna de Laravel 13.
- En Filament v5, respeta la estructura estándar de `app/Filament/Resources/`, `Schemas`, `Tables` y `Actions`.
- No inventes namespaces antiguos de Filament v2/v3 ni imports inexistentes. Si tienes duda de un import, pregunta antes de adivinar.
- Mantén la lógica de negocio fuera de los Resources de Filament (usa Actions o Services si se solicita).
