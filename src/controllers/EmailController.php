<?php
/**
 * Controlador de Email
 * Maneja el envío de correos automáticos del sistema
 */

class EmailController {
    
    private $smtp_host;
    private $smtp_port;
    private $smtp_username;
    private $smtp_password;
    private $from_email;
    private $from_name;
    private $admin_email;
    
    public function __construct() {
        // Cargar configuración de email
        if (file_exists('../../config_email.php')) {
            require_once '../../config_email.php';
        }
        
        // Configurar parámetros SMTP
        $this->smtp_host = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
        $this->smtp_port = defined('SMTP_PORT') ? SMTP_PORT : 587;
        $this->smtp_username = defined('SMTP_USERNAME') ? SMTP_USERNAME : 'tu-email@gmail.com';
        $this->smtp_password = defined('SMTP_PASSWORD') ? SMTP_PASSWORD : 'tu-password-app';
        $this->from_email = defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : 'noreply@sistemaeventos.com';
        $this->from_name = defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'Sistema de Gestión de Eventos';
        $this->admin_email = defined('ADMIN_EMAIL') ? ADMIN_EMAIL : 'admin@sistemaeventos.com';
        
        // Configuración de PHPMailer si está disponible
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            $this->use_phpmailer = true;
        } else {
            $this->use_phpmailer = false;
        }
    }
    
    /**
     * Envía correo de confirmación de recepción de mensaje
     */
    public function enviarConfirmacionRecepcion($nombre, $email, $asunto) {
        $subject = "✅ Mensaje Recibido - Sistema de Gestión de Eventos";
        
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #007bff, #0056b3); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .highlight { background: #e3f2fd; padding: 15px; border-left: 4px solid #2196f3; margin: 20px 0; }
                .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
                .btn { display: inline-block; padding: 12px 24px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📧 Mensaje Recibido Exitosamente</h1>
                    <p>Sistema de Gestión de Eventos</p>
                </div>
                
                <div class='content'>
                    <h2>¡Hola $nombre!</h2>
                    
                    <p>Hemos recibido tu mensaje exitosamente y queremos confirmarte que:</p>
                    
                    <div class='highlight'>
                        <strong>📋 Detalles de tu consulta:</strong><br>
                        <strong>Asunto:</strong> $asunto<br>
                        <strong>Fecha de envío:</strong> " . date('d/m/Y H:i:s') . "<br>
                        <strong>Estado:</strong> En revisión
                    </div>
                    
                    <h3>🔄 ¿Qué sigue ahora?</h3>
                    <ul>
                        <li><strong>Revisión:</strong> Nuestro equipo revisará tu mensaje</li>
                        <li><strong>Respuesta:</strong> Te responderemos en un plazo máximo de 24-48 horas</li>
                        <li><strong>Seguimiento:</strong> Recibirás notificaciones sobre el estado de tu consulta</li>
                    </ul>
                    
                    <h3>📞 ¿Necesitas ayuda inmediata?</h3>
                    <p>Si tu consulta es urgente, puedes contactarnos directamente:</p>
                    <ul>
                        <li><strong>📧 Email:</strong> contacto@sistemaeventos.com</li>
                        <li><strong>📱 Teléfono:</strong> +57 (1) 234-5678</li>
                        <li><strong>🕒 Horario:</strong> Lunes a Viernes: 8:00 AM - 6:00 PM</li>
                    </ul>
                    
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='http://localhost/Recorded-world/public/' class='btn'>🌐 Visitar Sistema</a>
                    </div>
                </div>
                
                <div class='footer'>
                    <p>Este es un correo automático, por favor no responder a este mensaje.</p>
                    <p><strong>Sistema de Gestión de Eventos</strong> - © 2024</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        return $this->enviarEmail($email, $subject, $message, $nombre);
    }
    
    /**
     * Envía correo de respuesta del administrador
     */
    public function enviarRespuestaAdmin($nombre, $email, $asunto_original, $respuesta, $admin_nombre) {
        $subject = "💬 Respuesta a tu consulta: $asunto_original";
        
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .response-box { background: white; padding: 20px; border-left: 4px solid #28a745; margin: 20px 0; border-radius: 5px; }
                .admin-info { background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 20px 0; }
                .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
                .btn { display: inline-block; padding: 12px 24px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>💬 Respuesta a tu Consulta</h1>
                    <p>Sistema de Gestión de Eventos</p>
                </div>
                
                <div class='content'>
                    <h2>¡Hola $nombre!</h2>
                    
                    <p>Hemos revisado tu consulta y tenemos una respuesta para ti:</p>
                    
                    <div class='response-box'>
                        <h3>📝 Respuesta:</h3>
                        <p>" . nl2br(htmlspecialchars($respuesta)) . "</p>
                    </div>
                    
                    <div class='admin-info'>
                        <strong>👨‍💼 Respondido por:</strong> $admin_nombre<br>
                        <strong>📅 Fecha de respuesta:</strong> " . date('d/m/Y H:i:s') . "<br>
                        <strong>📧 Asunto original:</strong> $asunto_original
                    </div>
                    
                    <h3>🤝 ¿Necesitas más ayuda?</h3>
                    <p>Si tienes más preguntas o necesitas aclaraciones adicionales, no dudes en contactarnos nuevamente.</p>
                    
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='http://localhost/Recorded-world/public/index.php?accion=contactanos' class='btn'>📧 Enviar Nuevo Mensaje</a>
                    </div>
                </div>
                
                <div class='footer'>
                    <p>Este mensaje fue enviado por el equipo de soporte del Sistema de Gestión de Eventos.</p>
                    <p><strong>Sistema de Gestión de Eventos</strong> - © 2024</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        return $this->enviarEmail($email, $subject, $message, $nombre);
    }
    
    /**
     * Envía correo de notificación al administrador
     */
    public function notificarNuevoMensaje($nombre, $email, $asunto, $mensaje) {
        $admin_email = $this->admin_email;
        $subject = "🔔 Nuevo Mensaje de Contacto - $asunto";
        
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #ffc107, #fd7e14); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .message-box { background: white; padding: 20px; border-left: 4px solid #ffc107; margin: 20px 0; border-radius: 5px; }
                .footer { text-align: center; margin-top: 30px; color: #666; font-size: 14px; }
                .btn { display: inline-block; padding: 12px 24px; background: #ffc107; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🔔 Nuevo Mensaje de Contacto</h1>
                    <p>Sistema de Gestión de Eventos</p>
                </div>
                
                <div class='content'>
                    <h2>📧 Nuevo mensaje recibido</h2>
                    
                    <div class='message-box'>
                        <h3>👤 Información del remitente:</h3>
                        <p><strong>Nombre:</strong> $nombre<br>
                        <strong>Email:</strong> $email<br>
                        <strong>Asunto:</strong> $asunto<br>
                        <strong>Fecha:</strong> " . date('d/m/Y H:i:s') . "</p>
                        
                        <h3>💬 Mensaje:</h3>
                        <p>" . nl2br(htmlspecialchars($mensaje)) . "</p>
                    </div>
                    
                    <p><strong>⚠️ Acción requerida:</strong> Revisar y responder al mensaje desde el panel de administración.</p>
                    
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='http://localhost/Recorded-world/public/index.php?accion=crud_mensajes_contacto' class='btn'>🔧 Ir al Panel de Administración</a>
                    </div>
                </div>
                
                <div class='footer'>
                    <p>Notificación automática del Sistema de Gestión de Eventos.</p>
                    <p><strong>Sistema de Gestión de Eventos</strong> - © 2024</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        return $this->enviarEmail($admin_email, $subject, $message, 'Administrador');
    }
    
    /**
     * Método principal para enviar emails
     */
    private function enviarEmail($to_email, $subject, $message, $to_name = '') {
        if ($this->use_phpmailer) {
            return $this->enviarConPHPMailer($to_email, $subject, $message, $to_name);
        } else {
            return $this->enviarConMailBasico($to_email, $subject, $message, $to_name);
        }
    }
    
    /**
     * Envío con PHPMailer (más robusto)
     */
    private function enviarConPHPMailer($to_email, $subject, $message, $to_name) {
        try {
            require_once 'PHPMailer/PHPMailer.php';
            require_once 'PHPMailer/SMTP.php';
            require_once 'PHPMailer/Exception.php';
            
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            
            // Configuración SMTP
            $mail->isSMTP();
            $mail->Host = $this->smtp_host;
            $mail->SMTPAuth = true;
            $mail->Username = $this->smtp_username;
            $mail->Password = $this->smtp_password;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $this->smtp_port;
            $mail->CharSet = 'UTF-8';
            
            // Remitente
            $mail->setFrom($this->from_email, $this->from_name);
            
            // Destinatario
            $mail->addAddress($to_email, $to_name);
            
            // Contenido
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $message;
            
            $mail->send();
            return true;
            
        } catch (Exception $e) {
            error_log("Error enviando email con PHPMailer: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Envío con mail() básico de PHP
     */
    private function enviarConMailBasico($to_email, $subject, $message, $to_name) {
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: " . $this->from_name . " <" . $this->from_email . ">" . "\r\n";
        $headers .= "Reply-To: " . $this->from_email . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        
        return mail($to_email, $subject, $message, $headers);
    }
}
?>
