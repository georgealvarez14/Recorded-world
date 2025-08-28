# 🚀 Configuración del Proyecto Después de Clonar desde GitHub

## ❌ **PROBLEMAS COMUNES AL CLONAR DESDE GITHUB:**

### **1. Archivos de Configuración Faltantes**
- `src/config/database.php` - **NO está en GitHub** (por seguridad)
- `vendor/` - Dependencias de Composer no incluidas
- `uploads/` - Archivos de usuario no incluidos

### **2. Base de Datos No Configurada**
- La base de datos `registro` no existe
- Las tablas no están creadas
- No hay datos de prueba

## ✅ **SOLUCIÓN PASO A PASO:**

### **Paso 1: Configurar Base de Datos**
```bash
# Ejecutar en tu navegador:
http://localhost/Recorded-world/public/setup_database.php
```

**Este script:**
- ✅ Crea la base de datos `registro`
- ✅ Ejecuta el archivo `registro.sql`
- ✅ Crea todas las tablas necesarias
- ✅ Inserta datos de prueba

### **Paso 2: Verificar Configuración de Base de Datos**

#### **Opción A: Usar el archivo existente (RECOMENDADO)**
El archivo `src/config/database.php` ya existe y está configurado para XAMPP:
- Host: `localhost`
- Base de datos: `registro`
- Usuario: `root`
- Contraseña: `(vacía)`

#### **Opción B: Crear desde el ejemplo**
Si necesitas cambiar la configuración:
1. Copia `src/config/database.example.php`
2. Renómbralo a `database.php`
3. Modifica los valores según tu configuración

### **Paso 3: Instalar Dependencias (si las hay)**
```bash
# En la carpeta del proyecto:
composer install
```

### **Paso 4: Verificar el Sistema**
```bash
# Probar PHP:
http://localhost/Recorded-world/public/test.php

# Probar Base de Datos:
http://localhost/Recorded-world/public/test_db.php

# Panel Principal:
http://localhost/Recorded-world/public/index_simple.php
```

## 🔧 **ARCHIVOS CLAVE PARA GITHUB:**

### **Archivos INCLUIDOS en GitHub:**
- ✅ `src/config/database.example.php` - Configuración de ejemplo
- ✅ `registro.sql` - Estructura de base de datos
- ✅ `public/setup_database.php` - Script de configuración automática
- ✅ `public/test.php` - Prueba de PHP
- ✅ `public/test_db.php` - Prueba de base de datos
- ✅ `public/index_simple.php` - Panel principal

### **Archivos NO INCLUIDOS en GitHub (.gitignore):**
- ❌ `src/config/database.php` - Configuración local (seguridad)
- ❌ `vendor/` - Dependencias de Composer
- ❌ `uploads/` - Archivos de usuario
- ❌ `logs/` - Archivos de log
- ❌ Archivos temporales y de sistema

## 📋 **CHECKLIST DE CONFIGURACIÓN:**

### **Después de clonar desde GitHub:**
- [ ] Verificar que XAMPP esté funcionando
- [ ] Ejecutar `setup_database.php`
- [ ] Verificar conexión con `test_db.php`
- [ ] Probar PHP con `test.php`
- [ ] Acceder al panel principal con `index_simple.php`

### **Si hay problemas:**
- [ ] Verificar que Apache esté funcionando (puerto 80)
- [ ] Verificar que MySQL esté funcionando (puerto 3306)
- [ ] Verificar que la base de datos `registro` exista
- [ ] Verificar credenciales de MySQL

## 🆘 **SOLUCIONES PARA PROBLEMAS COMUNES:**

### **Error: "Base de datos no existe"**
```bash
# Solución: Ejecutar setup_database.php
http://localhost/Recorded-world/public/setup_database.php
```

### **Error: "Conexión rechazada"**
```bash
# Verificar XAMPP:
1. Abrir XAMPP Control Panel
2. Iniciar Apache
3. Iniciar MySQL
4. Verificar que estén en verde
```

### **Error: "Tabla no existe"**
```bash
# Solución: Ejecutar setup_database.php
# Este script crea todas las tablas desde registro.sql
```

## 🎯 **RESUMEN:**

**El problema de visualización SÍ está relacionado con GitHub** porque:

1. **Archivos de configuración** están en `.gitignore` por seguridad
2. **Base de datos** no se incluye en el repositorio
3. **Dependencias** pueden no estar incluidas
4. **Configuración local** se pierde al clonar

**La solución es usar los archivos de configuración automática** que creé:
- `setup_database.php` - Configura todo automáticamente
- `test.php` y `test_db.php` - Verifican que todo funcione
- `index_simple.php` - Panel principal funcional

---

## 🚀 **PRÓXIMOS PASOS:**

1. **Ejecuta:** `http://localhost/Recorded-world/public/setup_database.php`
2. **Verifica:** `http://localhost/Recorded-world/public/test_db.php`
3. **Accede:** `http://localhost/Recorded-world/public/index_simple.php`

**¡Tu proyecto funcionará perfectamente después de estos pasos!** 🎉
