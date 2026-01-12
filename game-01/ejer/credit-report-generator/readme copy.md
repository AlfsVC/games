# Game 01 - Generador de Reportes Crediticios

## Contexto

Tienes un sistema de suscripciones que almacena información crediticia de usuarios. Cada suscriptor puede tener múltiples reportes asociados a diferentes períodos, y cada reporte puede contener información sobre préstamos, otras deudas y tarjetas de crédito.

La base de datos de ejemplo se encuentra en el archivo `database.sql`.

## Challenge

Desarrollar en **Laravel** un generador de reportes que exporte un archivo **XLSX** con la siguiente información:

| Campo | Descripción |
|-------|-------------|
| ID | Identificador del reporte |
| Nombre Completo | Nombre del suscriptor |
| DNI | Documento de identidad |
| Email | Correo electrónico |
| Teléfono | Número de contacto |
| Compañía | Banco o entidad asociada a la deuda |
| Tipo de deuda | Préstamo, Tarjeta de crédito u Otra deuda |
| Situación | Estado del crédito (NOR, CPP, DEF, PER) |
| Atraso | Días de vencimiento |
| Entidad | Entidad financiera o comercial |
| Monto total | Monto de la deuda |
| Línea total | Línea de crédito aprobada (aplica para tarjetas) |
| Línea usada | Línea de crédito utilizada (aplica para tarjetas) |
| Reporte subido el | Fecha de creación del reporte |
| Estado | Estado general del registro |

### Filtros requeridos

- **Rango de fechas**: El reporte debe poder filtrarse por fecha de creación.

## Consideraciones importantes

El documento generado puede crecer exponencialmente en contenido. Debes considerar:

1. **Optimización de memoria**: ¿Cómo manejarías un reporte con millones de registros sin agotar la memoria del servidor?

    Para evitar el consumo excesivo de memoria, el reporte se genera mediante streaming utilizando FromQuery y lectura por bloques (WithChunkReading).
    De esta manera, los registros no se cargan todos en memoria al mismo tiempo, sino que se procesan en chunks de tamaño controlado (por ejemplo, 1000 filas).
    Esto permite generar archivos XLSX con millones de registros manteniendo un uso de memoria constante y estable en el servidor.

2. **Optimización de consultas**: ¿Cómo estructurarías las consultas a la base de datos para evitar problemas de rendimiento?

     Las consultas se estructuran utilizando joins directos entre las tablas principales (subscriptions, subscription_reports y las tablas de deudas), evitando múltiples consultas o cargas innecesarias de modelos.
    Además, se utiliza UNION ALL para unificar los distintos tipos de deuda en una sola consulta optimizada, reduciendo el número de accesos a la base de datos.
    El filtrado por rango de fechas se realiza directamente en la base de datos y se apoya en columnas indexadas para mejorar el rendimiento.

3. **Escalabilidad**: ¿Qué estrategias implementarías pensando en que el volumen de datos puede multiplicarse en el futuro?

    Pensando en escalabilidad, el proceso de generación del reporte puede ejecutarse de forma asíncrona mediante colas (ShouldQueue), evitando bloqueos o timeouts en solicitudes HTTP.
    En escenarios de alto volumen, el archivo generado podría almacenarse en un sistema externo como S3 y notificar al usuario cuando esté listo para su descarga.
    Esta estrategia permite escalar el sistema horizontalmente y manejar grandes volúmenes de datos sin afectar la disponibilidad del servicio.

## Entregables

- Código funcional en Laravel

> 🚨 Buscamos a alguien que pueda anticipar problemas futuros mientras desarrolla.

