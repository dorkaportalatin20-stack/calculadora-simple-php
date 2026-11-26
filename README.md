# 🧮 Calculadora Simple en PHP

## Descripción
Script en PHP que funciona como una calculadora básica. Permite al usuario ingresar dos números y seleccionar una operación matemática para obtener el resultado. Cada operación está programada en su propia función.

## Funcionalidades
- ✅ Suma
- ✅ Resta
- ✅ Multiplicación
- ✅ División (con validación para evitar dividir entre cero)

## Tecnologías utilizadas
- **PHP** — Lógica de las operaciones mediante funciones
- **HTML** — Estructura del formulario
- **CSS** — Diseño y estilo visual

## Cómo usar
1. Abre el archivo `calculadora.php` en un servidor local como XAMPP
2. Ingresa el primer número
3. Ingresa el segundo número
4. Selecciona la operación que deseas realizar
5. Pulsa el botón **Calcular**
6. El resultado aparecerá en pantalla

## Estructura del código
- `sumar($a, $b)` — Función que realiza la suma
- `restar($a, $b)` — Función que realiza la resta
- `multiplicar($a, $b)` — Función que realiza la multiplicación
- `dividir($a, $b)` — Función que realiza la división con validación

## Ejemplo de uso
| Número 1 | Operación | Número 2 | Resultado |
|----------|-----------|----------|-----------|
| 10       | Suma      | 5        | 15        |
| 20       | Resta     | 8        | 12        |
| 6        | Multipli  | 4        | 24        |
| 50       | División  | 10       | 5         |

> ⚠️ Nota: Si intentas dividir entre cero, el sistema mostrará un mensaje de error.

## Autor
Desarrollado como asignatura de Informática
