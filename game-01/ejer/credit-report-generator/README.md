
---
## Alfonso vega celis
## ⚙️ Decisiones técnicas

### 1️⃣ Optimización de memoria
Para manejar reportes con millones de registros sin agotar la memoria del servidor:

- Se utiliza `FromQuery` en lugar de cargar colecciones completas.
- Se implementa lectura por bloques con `WithChunkReading`.
- Los datos se procesan en chunks (1000 registros por bloque).
- El archivo XLSX se genera mediante streaming.

Esto garantiza un uso de memoria constante y controlado.

---

### 2️⃣ Optimización de consultas
Para evitar problemas de rendimiento en base de datos:

- Se utilizan **joins directos** entre tablas relacionadas.
- Se unifican los distintos tipos de deuda usando `UNION ALL`.
- El filtrado por fechas se realiza directamente en la base de datos.
- Se evita el problema de N+1 queries.
- Se define un `orderBy` para asegurar consistencia en la lectura por chunks.

---

### 3️⃣ Escalabilidad
Pensando en el crecimiento futuro del sistema:

- El export es compatible con ejecución asíncrona usando colas (`ShouldQueue`).
- Se puede mover la generación del archivo a background para evitar timeouts.
- El archivo generado puede almacenarse en servicios externos (ej. S3).
- El sistema puede escalar horizontalmente sin afectar la estabilidad.

---



## Generar el reporte
http://127.0.0.1:8000/api/export-credit-report?from=2026-01-01&to=2026-12-31
