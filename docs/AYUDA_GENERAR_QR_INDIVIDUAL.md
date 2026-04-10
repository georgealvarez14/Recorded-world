# 🎯 AYUDA PARA GENERAR QR INDIVIDUALES

## ✅ **SISTEMA SIMPLIFICADO**

He simplificado el sistema para que sea más fácil generar QR individuales.

---

## 🚀 **CÓMO GENERAR QR INDIVIDUALES:**

### **Paso 1: Ir a la página de generación**
```
http://localhost/Recorded-world/public/index.php?accion=qr_generar
```

### **Paso 2: Seleccionar tipo de persona**
- **Estudiante** → Para estudiantes
- **Docente** → Para profesores
- **Acudiente** → Para padres de familia
- **Administrador** → Para administradores

### **Paso 3: Seleccionar grado (solo estudiantes)**
- Si seleccionaste "Estudiante", elige el grado
- Si seleccionaste otro tipo, este campo se deshabilita

### **Paso 4: Buscar y seleccionar persona**
- Escribe el nombre en el campo de búsqueda
- Haz clic en la persona que quieres
- Aparecerá una tarjeta con la información

### **Paso 5: Generar QR**
- Haz clic en el botón **"Generar QR"** (verde)
- El sistema generará el QR automáticamente
- Te mostrará un mensaje de confirmación

---

## 🎯 **FUNCIONALIDADES:**

### **✅ Generación Automática:**
- **Primera vez:** Genera QR nuevo
- **Ya existe:** Sobrescribe el QR existente automáticamente
- **Sin confirmación:** No necesitas confirmar nada

### **✅ Mantenimiento de Selecciones:**
- **Tipo de persona:** Se mantiene seleccionado
- **Grado:** Se mantiene seleccionado
- **No te devuelve** al dashboard principal

### **✅ Mensajes Claros:**
- **✅ Éxito:** "QR generado exitosamente para [Nombre]"
- **✅ Sobrescritura:** "QR sobrescrito exitosamente para [Nombre]"
- **❌ Error:** "Error al generar QR: [Descripción]"

---

## 🔧 **SOLUCIÓN DE PROBLEMAS:**

### **Si no aparece la persona:**
1. **Verifica** que seleccionaste el tipo correcto
2. **Verifica** que seleccionaste el grado correcto (para estudiantes)
3. **Escribe** el nombre completo o parte del nombre
4. **Espera** unos segundos para que cargue

### **Si el botón "Generar QR" no funciona:**
1. **Verifica** que seleccionaste una persona
2. **Recarga** la página y vuelve a intentar
3. **Verifica** que estás logueado como administrador

### **Si no se genera el QR:**
1. **Verifica** que tienes permisos de escritura en la carpeta `uploads/qr/personas/`
2. **Verifica** que la base de datos esté funcionando
3. **Revisa** los mensajes de error que aparecen

---

## 📋 **ESTRUCTURA DE ARCHIVOS:**

### **QR generados se guardan en:**
```
uploads/qr/personas/
├── persona_1_Juan_Perez_20250101_120000.png
├── persona_2_Maria_Garcia_20250101_120001.png
└── ...
```

### **Base de datos actualizada:**
- **Tabla:** `persona`
- **Campo:** `codigo_qr` (ruta del archivo)
- **Campo:** `fecha_creacion` (fecha de generación)

---

## 🎉 **BENEFICIOS DEL SISTEMA SIMPLIFICADO:**

- **✅ Más rápido:** No necesitas confirmar sobrescritura
- **✅ Más fácil:** Solo seleccionar y hacer clic
- **✅ Más claro:** Mensajes directos de éxito/error
- **✅ Más eficiente:** Mantiene tus selecciones
- **✅ Más confiable:** Genera QR automáticamente

**¡Ahora puedes generar QR individuales de forma rápida y sencilla!**


