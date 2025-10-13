<?php
/**
 * Configuración de Email para el Sistema
 * 
 * IMPORTANTE: Configura estos valores antes de usar el sistema de correos
 */

// Configuración SMTP para Gmail
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'tu-email@gmail.com'); // Cambiar por tu email de Gmail
define('SMTP_PASSWORD', 'tu-password-de-aplicacion'); // Contraseña de aplicación de Gmail
define('SMTP_FROM_EMAIL', 'noreply@sistemaeventos.com');
define('SMTP_FROM_NAME', 'Sistema de Gestión de Eventos');

// Email del administrador para notificaciones
define('ADMIN_EMAIL', 'admin@sistemaeventos.com'); // Cambiar por email del administrador

// Configuración de la aplicación
define('APP_NAME', 'Sistema de Gestión de Eventos');
define('APP_URL', 'http://localhost/Recorded-world/public/');

/**
 * INSTRUCCIONES PARA CONFIGURAR GMAIL:
 * 
 * 1. Ve a tu cuenta de Gmail
 * 2. Activa la verificación en 2 pasos
 * 3. Ve a "Contraseñas de aplicaciones"
 * 4. Genera una nueva contraseña para "Mail"
 * 5. Usa esa contraseña en SMTP_PASSWORD
 * 
 * ALTERNATIVA - Usar otro proveedor SMTP:
 * - Outlook: smtp-mail.outlook.com, puerto 587
 * - Yahoo: smtp.mail.yahoo.com, puerto 587
 * - Otros proveedores SMTP
 */

/**
 * FUNCIONES DE CORREO DISPONIBLES:
 * 
 * 1. Correo de confirmación al usuario (automático)
 * 2. Notificación al administrador (automático)
 * 3. Respuesta del administrador al usuario (manual)
 * 
 * TODOS LOS CORREOS INCLUYEN:
 * - Diseño HTML profesional
 * - Información completa del sistema
 * - Enlaces de navegación
 * - Datos de contacto
 * - Branding del sistema
 */
?>


