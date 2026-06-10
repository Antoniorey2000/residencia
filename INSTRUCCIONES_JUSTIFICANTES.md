# Sistema de Justificantes - Instrucciones de Uso

## Resumen de Cambios

Se ha implementado un sistema completo de justificantes para Trabajo Social con integración automática en la asistencia del maestro.

---

## 1. Panel Trabajo Social - Nuevas Funciones

### 1.1 Botón "Cerrar Sesión"
- **Ubicación**: Parte inferior del drawer (menú móvil o lateral)
- **Función**: Cierra la sesión del usuario y redirige a login
- **Permanece siempre visible** en el navigation drawer

### 1.2 Nueva Opción: "Crear Justificante"
- **Ubicación**: Menú de navegación principal
- **Orden**: Segunda opción (después de "Validar Justificantes")
- **Acceso**: Solo rol "Trabajo Social"

---

## 2. Pantalla "Crear Justificante"

### 2.1 Sección de Filtros
- **Filtro por Grado**: Dropdown con todos los grados registrados
- **Filtro por Grupo**: Dropdown con grupos del grado seleccionado
- Ambos filtros son opcionales (por defecto "Todos")

### 2.2 Datos del Justificante

#### Selección de Alumno
- Lista desplegable con todos los alumnos
- Filtra automáticamente por grado/grupo seleccionado
- Muestra: Nombre, Apellido, Email/Matrícula
- Campo **requerido**

#### Fecha del Justificante
- Selector de fecha interactivo
- Rango: 30 días en el futuro desde hoy
- Formato: DD/MM/YYYY
- Campo **requerido**

#### Motivo del Justificante
- Campo de texto de 4 líneas
- Acepta: cita médica, trámite administrativo, etc.
- Campo **requerido**
- Máximo 1000 caracteres

#### Documento Adjunto (Opcional)
- No implementado aún (reservado para futuras versiones)
- Solo se aceptarán imágenes y PDF

### 2.3 Botones de Acción
- **Limpiar**: Borra todos los campos
- **Crear Justificante**: Envía el justificante a la BD

### 2.4 Estados y Validaciones
- Mensaje de error si falta algún campo requerido
- Confirmación exitosa en verde cuando se crea
- Mensaje de error en rojo si hay problemas

---

## 3. Flujo de Justificante

```
Trabajo Social crea justificante
    ↓
Justificante se guarda en BD (estado: PENDIENTE)
    ↓
Trabajo Social revisa y aprueba
    ↓
Estado cambia a APROBADO
    ↓
Justificante se REFLEJA AUTOMÁTICAMENTE en asistencia del maestro
    ↓
En esa fecha, el alumno aparece como "JUSTIFICADA (Bloqueado)"
    ↓
Maestro NO puede cambiar el estado (está deshabilitado)
```

---

## 4. Vista del Maestro - Cambios en Asistencia

### 4.1 Indicador Visual de Justificante
- **Color**: Verde
- **Texto**: "JUSTIFICADA"
- **Tooltip**: "Alumno justificado - No se puede modificar"

### 4.2 Comportamiento del Dropdown
- Si hay justificante **APROBADO** para esa fecha:
  - Dropdown está **DESHABILITADO**
  - Muestra "JUSTIFICADA" en verde
  - No permite cambiar a otro estado
  
- Si NO hay justificante:
  - Dropdown funciona normalmente
  - Permite seleccionar: PRESENTE, FALTA, RETARDO, JUSTIFICADA

### 4.3 Por Fecha Específica
- El bloqueo es **POR FECHA ESPECÍFICA**
- Si un alumno tiene justificante el 10 de octubre:
  - 10/10: Bloqueado como JUSTIFICADA ✅
  - 11/10: Editable normalmente ✅
  - 09/10: Editable normalmente ✅

---

## 5. Base de Datos - Tablas Involucradas

### 5.1 Tabla `justificantes_ausencia`
```sql
- id: ID del justificante
- alumno_usuario_id: ID del alumno
- remitente_usuario_id: ID de quien crea (Trabajo Social)
- motivo: Descripción del justificante
- fechas_reportadas: JSON con fechas solicitadas
- estado: PENDIENTE | APROBADO | RECHAZADO
- fechas_autorizadas: JSON con fechas aprobadas
- ts_respuesta_usuario_id: ID de Trabajo Social que aprueba
```

### 5.2 Tabla `asistencia_docente`
```sql
Al aprobar justificante:
- estado: Se actualiza a "JUSTIFICADA"
- observaciones: "Justificado por Trabajo Social"
- fecha: La fecha del justificante
```

---

## 6. API Endpoints Utilizados

### 6.1 POST `/api/justificantes.php` (Crear)
```
POST /api/justificantes.php
{
  "action": "crear",
  "alumno_usuario_id": "4",
  "remitente_usuario_id": "5",
  "motivo": "Cita médica",
  "fechas": ["2024-12-20"]
}
```

### 6.2 GET `/api/justificantes.php` (Verificar por Fecha)
```
GET /api/justificantes.php?action=verificar_por_fecha&alumno_usuario_id=4&fecha=2024-12-20
Respuesta:
{
  "success": true,
  "justificado": true
}
```

### 6.3 GET `/api/justificantes.php?action=listar_por_alumno&alumno_usuario_id=4`
Lista todos los justificantes de un alumno

---

## 7. Flujo de Seguridad y Permisos

| Acción | Rol | Permiso |
|--------|-----|---------|
| Ver "Crear Justificante" | Trabajo Social | ✅ Sí |
| Ver "Crear Justificante" | Docente | ❌ No |
| Ver "Crear Justificante" | Alumno | ❌ No |
| Crear justificante | Trabajo Social | ✅ Sí |
| Editar asistencia bloqueada | Docente | ❌ No (si tiene justificante) |

---

## 8. Consultas y Reportes

### 8.1 Ver Justificantes Pendientes
- Pantalla: "Validar Justificantes" → Revisa los pendientes
- Panel: "Revisión Justificantes" → Aprueba/rechaza

### 8.2 Historial de Justificantes
- Consultar en "Revisión Justificantes"
- Filtrar por estado (PENDIENTE, APROBADO, RECHAZADO)

---

## 9. Validaciones Implementadas

✅ **Cliente (Flutter)**
- Campo alumno requerido
- Campo fecha requerido
- Campo motivo requerido
- Rango de fechas permitido
- Filtros funcionan correctamente

✅ **Servidor (PHP)**
- Validación de IDs de usuario
- Validación de formato de fecha (YYYY-MM-DD)
- Validación de contenido (sin SQL injection)
- Actualización automática en asistencia

---

## 10. Notas Importantes

⚠️ **Estado del Justificante**
- Al crearse: Estado = PENDIENTE
- Debe ser aprobado por Trabajo Social
- Al aprobar: Se actualiza a APROBADO
- Se refleja automáticamente en asistencia

⚠️ **Fechas**
- Se pueden crear justificantes para fechas futuras
- El maestro NO ve el justificante hasta que Trabajo Social lo apruebe
- Una vez aprobado, se bloquea automáticamente ese día

⚠️ **Múltiples Justificantes**
- Un alumno puede tener múltiples justificantes
- Cada uno con fechas diferentes
- El sistema verifica por alumno + fecha específica

---

## 11. Próximas Mejoras (Futuro)

- [ ] Carga de documentos adjuntos (PDF, IMG)
- [ ] Límite de justificantes por alumno/semestre
- [ ] Notificaciones a maestros cuando se aprueba
- [ ] Reporte estadístico de justificantes
- [ ] Exportar justificantes a PDF

---

## 12. Soporte Técnico

### Problemas Comunes

**P: El alumno no aparece en la lista**
R: Verifica que esté registrado en la BD y asignado a un grado/grupo

**P: El justificante no se refleja en asistencia**
R: Verifica que esté APROBADO (no solo PENDIENTE)

**P: El maestro puede editar un justificante**
R: Recarga la página. El caché del navegador puede causar esto.

**P: No me aparece la opción "Crear Justificante"**
R: Verifica que tu rol sea "Trabajo Social"

---

Documento generado: 2024-12-XX
Versión: 1.0
