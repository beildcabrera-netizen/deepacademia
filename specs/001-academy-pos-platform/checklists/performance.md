# Checklist de Calidad de Requisitos de Rendimiento: Sistema Unificado Academia + POS

**Propósito**: Validar que los requisitos de rendimiento están completos, medibles y consistentes
**Creado**: 2026-07-26
**Feature**: [spec.md](../spec.md)

**Nota**: Este checklist es generado por el comando `/speckit.checklist`. Evalúa la calidad de los requisitos de rendimiento en la especificación, NO la implementación.

---

## Tiempos de Respuesta

- [ ] CHK323: Tiempo de respuesta para login: definido y medible (NFR-04: barcode <200ms)
- [ ] CHK324: Tiempo de respuesta para generación de PDF: definido (FR-039: <2 segundos)
- [ ] CHK325: Tiempo de respuesta para escaneo de barcode: definido (SC-002: <200ms)
- [ ] CHK326: Tiempo de respuesta para consulta de KPIs del dashboard: definido
- [ ] CHK327: Tiempo de respuesta para listados paginados: definido
- [ ] CHK328: Tiempo de respuesta para apertura de caja: definido

## Concurrencia

- [ ] CHK329: Número máximo de usuarios concurrentes: definido (NFR-01: 20 users)
- [ ] CHK330: Se define si 20 usuarios es por módulo o total del sistema
- [ ] CHK331: Se define comportamiento bajo carga máxima (¿degrada graceful? ¿rechaza?)
- [ ] CHK332: Se define que operaciones de caja se serializan con DB::transaction (edge case de concurrencia)
- [ ] CHK333: Se define que escaneos de barcode concurrentes no causan race conditions

## Capacidad de Base de Datos

- [ ] CHK334: Se define volumen esperado de transacciones por día
- [ ] CHK335: Se define volumen esperado de alumnos activos
- [ ] CHK336: Se define volumen esperado de productos en catálogo
- [ ] CHK337: Se define retención de datos históricos (NFR-03: 2 years operational)
- [ ] CHK338: Se define estrategia de archival para datos antiguos (>2 años)

## Caché

- [ ] CHK339: Se define driver de caché (file, según corrección)
- [ ] CHK340: Se define TTL para caché de datos de dashboard (FR-032a)
- [ ] CHK341: Se define invalidación de caché cuando datos cambian
- [ ] CHK342: Se define que caché de dashboard muestra datos stale cuando backend está lento

## Offline y Conectividad

- [ ] CHK343: Se define comportamiento cuando base de datos es inalcanzable (FR-041: full-screen error, retry 5s)
- [ ] CHK344: Se define comportamiento cuando red se pierde durante venta (FR-042: venta local, cola de sync)
- [ ] CHK345: Se define límite de ventas offline acumulables antes de bloquear
- [ ] CHK346: Se define estrategia de resolución de conflictos durante sync (FR-043)
- [ ] CHK347: Se define que sync de offline funciona con cola de reintento
- [ ] CHK348: Se define que datos offline se almacenan de forma segura (¿cifrado local?)

## Impresión

- [ ] CHK349: Se define tiempo máximo para generar PDF de recibo (FR-039: 2s)
- [ ] CHK350: Se define fallback cuando impresora térmica no está disponible (FR-040)
- [ ] CHK351: Se define que fallback a PDF no bloquea la UI
- [ ] CHK352: Se define que múltiples impresiones simultáneas no causan conflictos

## Exportación de Reportes

- [ ] CHK353: Se define tiempo máximo para exportación de reportes a Excel
- [ ] CHK354: Se define tiempo máximo para exportación de reportes a PDF
- [ ] CHK355: Se define comportamiento cuando exportación excede tiempo límite
- [ ] CHK356: Se define que exportaciones grandes se procesan en background (¿job en cola?)

## Backup

- [ ] CHK357: Se define tiempo máximo para backup (NFR-02: 5 minutes)
- [ ] CHK358: Se define comportamiento cuando backup excede tiempo límite
- [ ] CHK359: Se define que backup no afecta rendimiento del sistema en uso
- [ ] CHK360: Se define que restore de backup completa en tiempo razonable

## WhatsApp

- [ ] CHK361: Se define tiempo máximo para envío individual de WhatsApp
- [ ] CHK362: Se define comportamiento cuando API de WhatsApp está lenta o caída
- [ ] CHK363: Se define que envíos masivos se procesan en background sin bloquear UI
- [ ] CHK364: Se define retry automático para envíos fallidos de WhatsApp

## Escalabilidad

- [ ] CHK365: Se define estrategia de escalabilidad horizontal (¿más servidores? ¿más workers?)
- [ ] CHK366: Se define que RoadRunner Octane maneja concurrencia correctamente con caché file
- [ ] CHK367: Se define que cola de sync (FR-042/043) escala con volumen de ventas offline
- [ ] CHK368: Se define que base de datos MariaDB soporta el volumen esperado de 2 años

## Monitoreo

- [ ] CHK369: Se define métricas de rendimiento a monitorear (tiempo respuesta, uso de DB, memoria)
- [ ] CHK370: Se define alertas cuando métricas exceden umbrales
- [ ] CHK371: Se define que logs de rendimiento no afectan rendimiento del sistema

## Recursos

- [ ] CHK372: Se define memoria máxima por worker de RoadRunner
- [ ] CHK373: Se define timeout máximo para operaciones de base de datos
- [ ] CHK374: Se define timeout máximo para requests HTTP
- [ ] CHK375: Se define tamaño máximo de archivos de backup

## Consistencia

- [ ] CHK376: Tiempos límite definidos en spec son mutuamente consistentes (2s PDF + 200ms barcode no conflicto)
- [ ] CHK377: Número de usuarios concurrentes (20) es consistente con capacidad de MariaDB
- [ ] CHK378: Ventana de backup (5min) es consistente con volumen esperado de datos
- [ ] CHK379: TTL de caché de dashboard es consistente con frecuencia de actualización esperada
