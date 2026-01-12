## Gilded Rose Refactoring Kata
Esta es mi solución a la Kata de Gilded Rose, enfocada en transformar un código legado con múltiples condicionales en una arquitectura limpia, escalable y profesional.

## Refactorización: Patrón Strategy
El problema principal del código original era el incumplimiento del principio de "Abierto/Cerrado" (OCP). Cada vez que se añadía un objeto nuevo, había que modificar una lógica central llena de if anidados.

He implementado el Patrón Strategy, donde cada tipo de objeto tiene su propia lógica de actualización aislada:

Aislamiento: Si la lógica del "Aged Brie" cambia, solo se toca su clase correspondiente.

Extensibilidad: Añadir los objetos "Conjured" fue tan simple como crear una nueva estrategia sin riesgo de romper el resto del sistema.

Claridad: La clase GildedRose ahora es solo un coordinador que delega el trabajo.
## Nuevas Funcionalidades
Ítems "Conjured" (Invocados)
Se ha implementado con éxito el requerimiento de los objetos invocados:

Se degradan en calidad el doble de rápido que los objetos normales.

Cumplen con la regla de degradación doble una vez que el sellIn es menor a 0.

## Estructura de Archivos
Plaintext

src/
└── Updaters/            # Estrategias de actualización
    ├── ItemUpdater.php   # Interfaz (Contrato)
    ├── DefaultUpdater.php
    ├── AgedBrieUpdater.php
    ├── SulfurasUpdater.php
    ├── BackstageUpdater.php
    └── ConjuredUpdater.php
## Calidad de Software

PHPUnit: Tests unitarios y de aprobación (Approval Tests) para garantizar que no haya regresiones.

ECS (Easy Coding Standard): El código sigue estrictamente el estándar PSR-12.

Strict Typing: Todo el código utiliza tipos estrictos para evitar errores en tiempo de ejecución.

## Comandos Útiles
Bash

# Instalar dependencias
composer install

# Ejecutar la suite de tests
composer tests

# Corregir el estilo del código automáticamente
composer fix-cs