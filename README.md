# 🛡️ Recorded World - Educational Event Management System

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-777bb4?style=flat-square&logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479a1?style=flat-square&logo=mysql)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/License-ViperCoding-blue?style=flat-square)](https://github.com/georgealvarez14)

**Recorded World** es una solución web integral diseñada para transformar la gestión de eventos y asistencia en entornos educativos. Desarrollado con una arquitectura limpia en **PHP**, el sistema prioriza la experiencia del usuario (UX) y la automatización de procesos mediante un diseño moderno y escalable.

---

## 🚀 Una Experiencia de Usuario de Próximo Nivel

El proyecto implementa un **Sistema de Diseño Centralizado** que garantiza consistencia y elegancia en cada interacción:

-   ✨ **UI/UX Moderna:** Uso de variables CSS para temas dinámicos y gradientes visuales atractivos.
-   📱 **Totalmente Responsive:** Optimizado para Desktop, Tablet y dispositivos móviles.
-   🎭 **Gestión de Roles Progresiva:** Flujos de trabajo específicos para Administradores, Docentes, Estudiantes y Acudientes.
-   ⚡ **Feedback Visual:** Animaciones suaves, transiciones de estado y alertas intuitivas con Font Awesome.

---

## 🎯 Funcionalidades por Perfil

| Rol | Capacidad Principal |
| :--- | :--- |
| **Administrador** | Control total: personas, eventos, materias y estadísticas globales. |
| **Docente** | Registro de asistencia mediante cámara y gestión de eventos asignados. |
| **Estudiante** | Inscripción activa y seguimiento de historial de asistencia. |
| **Acudiente** | Supervisión de eventos y acceso a información relevante. |

---

## 🛠️ Stack Tecnológico

-   **Backend:** PHP 7.4+ (Arquitectura MVC simplificada)
-   **Base de Datos:** MySQL / MariaDB con integridad referencial.
-   **Frontend:** HTML5, CSS3 Avanzado (Variables & Flexbox/Grid), JavaScript Vanilla.
-   **Seguridad:** Manejo de sesiones, autenticación de roles y protección de rutas vía `.htaccess`.

---

## 📁 Estructura del Ecosistema

```text
Recorded-world/
├── public/          # Punto de entrada (Assets, CSS Centralizado, index)
├── src/            # Core Logic (Config, Controllers, Models, Views)
├── database/       # Scripts SQL y esquemas de BD
├── logs/           # Registro de eventos del sistema
└── vendor/         # Dependencias y librerías (Composer)
