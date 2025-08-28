# 🚀 Sistema de Peticiones de Eventos - Aprobación Automática

## 🎯 **Funcionalidad Implementada:**

Cuando un **administrador aprueba una petición de evento**, el sistema automáticamente:

1. ✅ **Aprueba la petición** (cambia estado a 'APROBADA')
2. ✅ **Crea el evento** en la tabla `evento` de la base de datos
3. ✅ **Genera un código único** para el evento (formato: EVT + año + número)
4. ✅ **Determina el tipo de jornada** basado en la hora del evento
5. ✅ **Genera un QR** para el evento (si la librería está disponible)
6. ✅ **Registra todo en la base de datos** usando transacciones

## 🔧 **Componentes del Sistema:**

### **1. Controlador Principal: `PeticionEventoController.php`**
- **Ubicación:** `src/controllers/PeticionEventoController.php`
- **Funciones principales:**
  - `aprobarPeticion()` - Aprueba y crea evento
  - `rechazarPeticion()` - Rechaza petición
  - `generarCodigoEvento()` - Genera código único
  - `determinarTipoJornada()` - Determina jornada por hora
  - `generarQREvento()` - Genera QR del evento

### **2. Modificaciones en `index.php`**
- **Caso:** `aprobar_peticion_admin`
- **Caso:** `rechazar_peticion_admin`
- **Integración:** Con el nuevo controlador

### **3. Vista Actualizada: `peticiones_eventos.php`**
- **Mensajes:** De éxito y error
- **Controlador:** Usa el nuevo sistema
- **Filtros:** Por estado y búsqueda

## 📊 **Flujo de Aprobación:**

```
1. Docente envía petición → Tabla: peticiones_evento
2. Admin revisa petición → Vista: peticiones_eventos.php
3. Admin aprueba petición → Función: aprobarPeticion()
4. Sistema crea evento → Tabla: evento
5. Sistema genera QR → Carpeta: uploads/qr/eventos/
6. Sistema actualiza estado → Petición marcada como 'APROBADA'
```

## 🗄️ **Estructura de Base de Datos:**

### **Tabla: `peticiones_evento`**
```sql
- id (int) - ID único
- docente_id (int) - ID del docente solicitante
- nombre_evento (varchar) - Nombre del evento
- descripcion (text) - Descripción del evento
- fecha_propuesta (date) - Fecha propuesta
- hora_propuesta (time) - Hora propuesta
- ubicacion (varchar) - Ubicación del evento
- materia (varchar) - Materia relacionada
- estado (enum) - PENDIENTE/APROBADA/RECHAZADA
- fecha_peticion (datetime) - Fecha de la petición
```

### **Tabla: `evento`**
```sql
- cod_evento (varchar) - Código único del evento
- nom_evento (varchar) - Nombre del evento
- descripcion (varchar) - Descripción
- fecha_inicio (date) - Fecha de inicio
- fecha_final (date) - Fecha de finalización
- hora (time) - Hora del evento
- ubicacion (varchar) - Ubicación
- materia (varchar) - Materia
- tipo_jornada (varchar) - MAÑANA/TARDE/NOCHE
- qr (varchar) - Ruta del archivo QR
```

## 🔑 **Generación de Códigos de Evento:**

### **Formato:** `EVT + año + número`
- **Ejemplo:** `EVT25001` (Evento 1 del año 2025)
- **Ejemplo:** `EVT25002` (Evento 2 del año 2025)
- **Lógica:** Incrementa automáticamente por año

### **Código de Generación:**
```php
private function generarCodigoEvento() {
    $prefix = 'EVT';
    $year = date('y'); // Año actual en formato corto
    
    // Obtener último código del año
    $stmt = $this->pdo->prepare("
        SELECT cod_evento FROM evento 
        WHERE cod_evento LIKE ? 
        ORDER BY cod_evento DESC LIMIT 1
    ");
    $stmt->execute([$prefix . $year . '%']);
    $ultimo = $stmt->fetch();
    
    if ($ultimo) {
        $numero = intval(substr($ultimo['cod_evento'], 5)) + 1;
    } else {
        $numero = 1;
    }
    
    return $prefix . $year . str_pad($numero, 3, '0', STR_PAD_LEFT);
}
```

## 🌅 **Determinación de Jornada:**

### **Lógica Automática:**
```php
private function determinarTipoJornada($hora) {
    $hora_int = intval(substr($hora, 0, 2));
    
    if ($hora_int >= 6 && $hora_int < 12) {
        return 'MAÑANA';
    } elseif ($hora_int >= 12 && $hora_int < 18) {
        return 'TARDE';
    } else {
        return 'NOCHE';
    }
}
```

### **Rangos de Horas:**
- **MAÑANA:** 06:00 - 11:59
- **TARDE:** 12:00 - 17:59
- **NOCHE:** 18:00 - 05:59

## 📱 **Generación de QR:**

### **Características:**
- **Contenido:** Código del evento
- **Formato:** PNG
- **Ubicación:** `uploads/qr/eventos/`
- **Nomenclatura:** `evento_CODIGO_Nombre_Evento.png`

### **Manejo de Errores:**
- Si la librería QR no está disponible, genera ruta por defecto
- Crea directorios automáticamente si no existen
- Logs de error para debugging

## 🧪 **Archivos de Prueba:**

### **1. `test_peticion_evento.php`**
- Crea petición de evento de prueba
- Verifica tablas y datos
- Muestra peticiones y eventos existentes

### **2. `setup_database.php`**
- Configura base de datos completa
- Crea todas las tablas necesarias
- Inserta datos de prueba

## 🎯 **Casos de Uso:**

### **Escenario 1: Aprobación Exitosa**
1. Admin ve petición pendiente
2. Click en botón "Aprobar"
3. Sistema crea evento automáticamente
4. Mensaje de éxito con código del evento
5. Petición marcada como aprobada

### **Escenario 2: Rechazo**
1. Admin ve petición pendiente
2. Click en botón "Rechazar"
3. Petición marcada como rechazada
4. No se crea evento

### **Escenario 3: Error en Proceso**
1. Sistema detecta error
2. Transacción se revierte
3. Mensaje de error mostrado
4. Petición mantiene estado original

## 🔒 **Seguridad y Validaciones:**

### **Validaciones Implementadas:**
- ✅ **Autenticación:** Solo admins pueden aprobar/rechazar
- ✅ **Transacciones:** Rollback automático en caso de error
- ✅ **SQL Injection:** Uso de prepared statements
- ✅ **Estados:** Solo peticiones pendientes pueden procesarse
- ✅ **Logs:** Registro de errores para debugging

### **Manejo de Errores:**
- **Base de datos:** Rollback automático
- **QR:** Fallback a ruta por defecto
- **Validaciones:** Verificación de datos antes de procesar
- **Logs:** Registro detallado de errores

## 📋 **Próximos Pasos para Testing:**

### **1. Configurar Base de Datos:**
```
http://localhost/Recorded-world/public/setup_database.php
```

### **2. Probar Sistema de Peticiones:**
```
http://localhost/Recorded-world/public/test_peticion_evento.php
```

### **3. Acceder como Admin:**
```
http://localhost/Recorded-world/public/index.php?accion=peticiones_eventos_admin
```

### **4. Aprobar Petición de Prueba:**
- Ver petición pendiente
- Click en botón "Aprobar"
- Verificar que se crea evento
- Verificar que se genera QR

## 🎉 **Beneficios del Sistema:**

### **Para Administradores:**
- ✅ **Aprobación automática** de eventos
- ✅ **Generación automática** de códigos únicos
- ✅ **QR automático** para cada evento
- ✅ **Transacciones seguras** con rollback
- ✅ **Mensajes claros** de éxito/error

### **Para el Sistema:**
- ✅ **Integridad de datos** garantizada
- ✅ **Códigos únicos** sin duplicados
- ✅ **Jornadas automáticas** basadas en hora
- ✅ **QRs organizados** por eventos
- ✅ **Logs detallados** para debugging

---

## 🚀 **Resumen:**

**El sistema ahora funciona completamente automático:** cuando un admin aprueba una petición de evento, se crea automáticamente en la tabla de eventos con código único, QR generado y jornada determinada automáticamente.

**¡No más trabajo manual para crear eventos!** 🎯
