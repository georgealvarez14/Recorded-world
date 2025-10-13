# 🔍 DEBUG SIMPLE ACTIVADO

## ✅ **DEBUG TEMPORAL EN SERVIDOR**

He agregado un debug simple que te mostrará exactamente qué datos está recibiendo el servidor.

---

## 🧪 **CÓMO PROBAR:**

### **Paso 1: Ir a la página de generación QR**
```
http://localhost/Recorded-world/public/index.php?accion=qr_generar
```

### **Paso 2: Abrir la consola del navegador**
- Presiona **F12** para abrir las herramientas de desarrollador
- Ve a la pestaña **"Console"**

### **Paso 3: Seleccionar y generar QR**
- Selecciona **"Estudiante"** y un **grado**
- Selecciona una **persona**
- Haz clic en **"Generar QR"**

### **Paso 4: Ver los resultados**

#### **En la consola del navegador verás:**
```
Valores que se enviarán:
tipo_persona: EST
grado: 1
id_user: 123
```

#### **En la página verás:**
```
🔍 DEBUG SERVIDOR
POST recibido:
Array
(
    [accion] => generar_qr_individual
    [id_user] => 123
    [tipo_persona] => EST
    [grado] => 1
)
```

---

## 🔍 **QUÉ VERIFICAR:**

### **Si ves los valores correctos:**
- **Consola:** Muestra `tipo_persona: EST` y `grado: 1` ✅
- **Servidor:** Muestra `[tipo_persona] => EST` y `[grado] => 1` ✅

**Entonces:** El JavaScript está funcionando correctamente.

### **Si NO ves los valores:**
- **Consola:** Muestra valores vacíos o undefined ❌
- **Servidor:** No muestra `tipo_persona` o `grado` ❌

**Entonces:** Hay un problema con el JavaScript.

---

## 📋 **INFORMACIÓN QUE NECESITO:**

**Por favor, copia y pega exactamente:**

1. **Lo que aparece en la consola del navegador**
2. **Lo que aparece en la página de debug del servidor**

**¡Prueba ahora y dime qué ves!**


