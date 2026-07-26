# Checklist de Calidad de Requisitos de Seguridad: Sistema Unificado Academia + POS

**Propósito**: Validar que los requisitos de seguridad están completos, medibles y consistentes
**Creado**: 2026-07-26
**Feature**: [spec.md](../spec.md)

**Nota**: Este checklist es generado por el comando `/speckit.checklist`. Evalúa la calidad de los requisitos de seguridad en la especificación, NO la implementación.

---

## Autenticación

- [ ] CHK260: Se define mecanismo de autenticación (Sanctum cookie-based SPA)
- [ ] CHK261: Se define política de contraseñas (longitud mínima, complejidad, expiración)
- [ ] CHK262: Se define rate limiting en endpoint de login (número de intentos, ventana de tiempo)
- [ ] CHK263: Se define comportamiento después de N intentos fallidos (bloqueo temporal, notificación)
- [ ] CHK264: Se define logout que invalida sesión correctamente
- [ ] CHK265: Se define expiración de sesión por inactividad

## Autorización

- [ ] CHK266: Se definen los 4 roles con permisos explícitos para cada uno
- [ ] CHK267: Se define que Receptionist no puede asignar rol Admin (FR-028)
- [ ] CHK268: Se define que Receptionist no puede crear empleados con salary_type != hourly|daily (FR-029)
- [ ] CHK269: Se definen permisos granulares: can_force_close_cash, can_approve_discounts (FR-030)
- [ ] CHK270: Se define que permisos granulares son por usuario, no por rol
- [ ] CHK271: Se define que solo Admin puede gestionar usuarios y roles
- [ ] CHK272: Se define control de acceso por módulo (academia vs store vs attendance)
- [ ] CHK273: Se define que endpoints críticos requieren autenticación (middleware Sanctum)

## Protección de Datos

- [ ] CHK274: Se define que passwords nunca se almacenan en texto plano (hash con bcrypt/argon2)
- [ ] CHK275: Se define que datos sensibles (CI, teléfono) se almacenan con cifrado o hashing
- [ ] CHK276: Se define que backups se almacenan de forma segura (¿ubicación? ¿cifrado?)
- [ ] CHK277: Se define que tokens de sesión se invalidan al logout
- [ ] CHK278: Se define que información de error no expone datos internos (stack traces, queries)

## CSRF y XSS

- [ ] CHK279: Se define protección CSRF en formularios (token CSRF)
- [ ] CHK280: Se define que la API usa cookies HttpOnly y Secure
- [ ] CHK281: Se define sanitización de entrada para prevenir XSS
- [ ] CHK282: Se define que el frontend escapa output correctamente

## Rate Limiting

- [ ] CHK283: Se define rate limiting en endpoints de autenticación
- [ ] CHK284: Se define rate limiting en endpoints de envío de WhatsApp
- [ ] CHK285: Se define rate limiting en endpoints de exportación de reportes
- [ ] CHK286: Se define respuesta 429 con mensaje informativo

## Gestión de Sesiones

- [ ] CHK287: Se define que una sesión por usuario a la vez (o máximo N sesiones)
- [ ] CHK288: Se define que sesiones expiradas se limpian periódicamente
- [ ] CHK289: Se define que cambio de contraseña invalida sesiones existentes

## Auditoría y Logging

- [ ] CHK290: Se define logging de intentos de login exitosos y fallidos
- [ ] CHK291: Se define logging de operaciones críticas (cierre de caja, ajustes de crédito, anulaciones)
- [ ] CHK292: Se define que logs de auditoría incluyen: usuario, acción, timestamp, IP
- [ ] CHK293: Se define retención de logs de auditoría (¿cuánto tiempo se conservan?)
- [ ] CHK294: Se define que logs de auditoría no se pueden modificar o eliminar

## Validación de Entrada

- [ ] CHK295: Se define validación de formato de email (RFC 5322, FR-045)
- [ ] CHK296: Se define validación de CI (formato, unicidad)
- [ ] CHK297: Se define validación de teléfono (formato internacional)
- [ ] CHK298: Se define validación de montos monetarios (rango, decimales)
- [ ] CHK299: Se define validación de porcentajes de descuento (0-100)
- [ ] CHK300: Se define que todos los campos obligatorios son validados antes de procesar

## Protección de Datos en Tránsito

- [ ] CHK301: Se define que toda comunicación es HTTPS
- [ ] CHK302: Se define que cookies usan flag Secure
- [ ] CHK303: Se define que cookies usan flag HttpOnly
- [ ] CHK304: Se define que cookies usan SameSite=Lax o Strict

## Backup y Recuperación

- [ ] CHK305: Se define que backups se almacenan fuera del servidor de aplicación
- [ ] CHK306: Se define que restores requieren autenticación de Admin
- [ ] CHK307: Se define que operaciones de backup se registran en backup_logs (FR-038)

## Seguridad de Impresión

- [ ] CHK308: Se define que datos impresos en tickets/receipts no incluyen información sensible completa (¿últimos 4 dígitos de CI? ¿nombre completo?)

## Seguridad de WhatsApp

- [ ] CHK309: Se define que templates de WhatsApp no incluyen datos sensibles (CI completa, passwords)
- [ ] CHK310: Se define que envíos masivos tienen límite para prevenir abuso
- [ ] CHK311: Se define que números de teléfono se validan antes de enviar

## Conformidad

- [ ] CHK312: Se define política de retención de datos personales (¿cuánto tiempo se conservan datos de alumnos dados de baja?)
- [ ] CHK313: Se define que usuarios pueden solicitar eliminación de sus datos (right to be forgotten)
- [ ] CHK314: Se define que datos de menores de edad tienen protección adicional (¿edad mínima para registro?)
- [ ] CHK315: Se define que el sistema cumple con regulaciones locales de protección de datos

## Seguridad de Red

- [ ] CHK316: Se define que el sistema funciona detrás de HTTPS
- [ ] CHK317: Se define que la API no acepta conexiones HTTP (redirección a HTTPS)
- [ ] CHK318: Se define que headers de seguridad están configurados (HSTS, X-Frame-Options, etc.)

## Seguridad de Infraestructura

- [ ] CHK319: Se define que credenciales de base de datos no están en código fuente
- [ ] CHK320: Se define que archivos .env no son accesibles públicamente
- [ ] CHK321: Se define que debug mode está desactivado en producción
- [ ] CHK322: Se define que logs de aplicación no se muestran al usuario final
