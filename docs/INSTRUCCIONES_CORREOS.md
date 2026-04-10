# 📧 Configuración del Sistema de Correos Automáticos

## 🚀 Funcionalidades Implementadas

### ✅ Correos Automáticos Disponibles:

1. **📨 Correo de Confirmación al Usuario**
   - Se envía automáticamente cuando alguien envía un mensaje de contacto
   - Incluye confirmación de recepción y próximos pasos
   - Diseño profesional con información del sistema

2. **🔔 Notificación al Administrador**
   - Se envía automáticamente cuando llega un nuevo mensaje
   - Incluye todos los datos del mensaje y enlace al panel
   - Permite respuesta rápida desde el panel de administración

3. **💬 Respuesta del Administrador al Usuario**
   - Se envía cuando el administrador responde un mensaje
   - Incluye la respuesta personalizada y datos del administrador
   - Diseño profesional con información de contacto

## ⚙️ Configuración Requerida

### 1. Configurar Gmail (Recomendado)

**Paso 1: Activar Verificación en 2 Pasos**
1. Ve a tu cuenta de Gmail
2. Configuración → Seguridad → Verificación en 2 pasos
3. Actívala si no está activada

**Paso 2: Generar Contraseña de Aplicación**
1. Ve a Configuración → Seguridad → Contraseñas de aplicaciones
2. Selecciona "Mail" como aplicación
3. Genera una nueva contraseña
4. **COPIA ESTA CONTRASEÑA** (no la contraseña de tu Gmail)

**Paso 3: Configurar el Sistema**
1. Abre el archivo `config_email.php`
2. Cambia estos valores:
   ```php
   define('SMTP_USERNAME', 'tu-email@gmail.com'); // Tu email de Gmail
   define('SMTP_PASSWORD', 'contraseña-de-aplicacion'); // La contraseña generada
   define('ADMIN_EMAIL', 'admin@tu-dominio.com'); // Email del administrador
   ```

### 2. Configurar Otros Proveedores SMTP

**Outlook/Hotmail:**
```php
define('SMTP_HOST', 'smtp-mail.outlook.com');
define('SMTP_PORT', 587);
```

**Yahoo:**
```php
define('SMTP_HOST', 'smtp.mail.yahoo.com');
define('SMTP_PORT', 587);
```

**Otros proveedores:**
- Consulta la documentación de tu proveedor
- Usa las credenciales SMTP proporcionadas

## 🎯 Flujo Completo del Sistema

### Cuando alguien envía un mensaje de contacto:

1. **📝 Usuario llena formulario** en `/index.php?accion=contactanos`
2. **💾 Se guarda en base de datos** (tabla `mensajes_contacto`)
3. **📧 Correo automático al usuario** - Confirmación de recepción
4. **🔔 Correo automático al administrador** - Notificación de nuevo mensaje
5. **✅ Mensaje de éxito** en la página web

### Cuando el administrador responde:

1. **👨‍💼 Administrador responde** desde el panel de administración
2. **💾 Se actualiza en base de datos** (campo `respuesta` y `respondido_por`)
3. **📧 Correo automático al usuario** - Respuesta del administrador
4. **✅ Confirmación al administrador** - "Respuesta enviada exitosamente"

## 🔧 Archivos Modificados

### Nuevos Archivos:
- `src/controllers/EmailController.php` - Controlador de correos
- `config_email.php` - Configuración de correos
- `src/vistas/contactanos.php` - Formulario de contacto público

### Archivos Modificados:
- `public/index.php` - Acciones de envío y respuesta de mensajes
- `src/vistas/pagina_principal.php` - Enlaces a formulario de contacto

## 📋 Características de los Correos

### 🎨 Diseño Profesional:
- **HTML responsive** con gradientes y colores del sistema
- **Iconos Font Awesome** para mejor presentación
- **Información completa** del sistema y contacto
- **Enlaces de navegación** para fácil acceso

### 📧 Contenido Incluido:
- **Datos del remitente** y consulta
- **Información del sistema** y contacto
- **Próximos pasos** claramente explicados
- **Enlaces directos** al sistema
- **Branding** consistente

### 🔒 Seguridad:
- **Validación de emails** antes del envío
- **Sanitización de contenido** para prevenir inyecciones
- **Configuración segura** de SMTP
- **Manejo de errores** robusto

## 🚨 Solución de Problemas

### Error: "Authentication failed"
- Verifica que la contraseña de aplicación sea correcta
- Asegúrate de que la verificación en 2 pasos esté activada

### Error: "Connection refused"
- Verifica que el host SMTP sea correcto
- Confirma que el puerto sea el adecuado (587 para TLS)

### Los correos no llegan:
- Revisa la carpeta de spam
- Verifica que las direcciones de email sean válidas
- Comprueba los logs de error de PHP

### PHPMailer no funciona:
- El sistema tiene fallback a `mail()` básico de PHP
- Funciona sin PHPMailer instalado

## 📞 Soporte

Si tienes problemas con la configuración:
1. Revisa los logs de error de PHP
2. Verifica la configuración SMTP
3. Prueba con diferentes proveedores de email
4. Consulta la documentación de tu proveedor SMTP

---

**¡Sistema de correos automáticos completamente funcional!** 🎉


