/**
 * Sistema de Caritas de Feedback
 * Maneja la visualización de caritas (happy face, sad face) para feedback del usuario
 */

class FaceFeedback {
    constructor() {
        this.faces = {
            happy: '😊',
            sad: '😢',
            neutral: '😐',
            warning: '😟',
            success: '😊',
            error: '😢',
            info: '😐'
        };
        
        this.init();
    }

    init() {
        // Auto-inicializar caritas en alertas existentes
        this.autoInitFaces();
        
        // Agregar event listeners para botones con caritas
        this.addEventListeners();
    }

    /**
     * Auto-inicializar caritas en alertas existentes
     */
    autoInitFaces() {
        // Buscar alertas existentes y agregar caritas
        const alerts = document.querySelectorAll('.alert-success, .alert-danger, .alert-warning, .alert-info');
        
        alerts.forEach(alert => {
            if (!alert.querySelector('.face-icon')) {
                this.addFaceToAlert(alert);
            }
        });
    }

    /**
     * Agregar carita a una alerta existente
     */
    addFaceToAlert(alert) {
        const faceIcon = document.createElement('span');
        faceIcon.className = 'face-icon';
        
        if (alert.classList.contains('alert-success')) {
            faceIcon.textContent = this.faces.happy;
            faceIcon.classList.add('face-happy');
        } else if (alert.classList.contains('alert-danger')) {
            faceIcon.textContent = this.faces.sad;
            faceIcon.classList.add('face-sad');
        } else if (alert.classList.contains('alert-warning')) {
            faceIcon.textContent = this.faces.warning;
            faceIcon.classList.add('face-warning');
        } else if (alert.classList.contains('alert-info')) {
            faceIcon.textContent = this.faces.neutral;
            faceIcon.classList.add('face-neutral');
        }
        
        // Insertar al inicio del contenido de la alerta
        alert.insertBefore(faceIcon, alert.firstChild);
    }

    /**
     * Mostrar carita flotante
     */
    showFloatingFace(type, message = '', duration = 3000) {
        const faceDiv = document.createElement('div');
        faceDiv.className = 'face-floating';
        faceDiv.innerHTML = `
            <div class="alert-with-face alert-${type}-face">
                <span class="face-icon face-${type}">${this.faces[type]}</span>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(faceDiv);
        
        // Remover después del tiempo especificado
        setTimeout(() => {
            if (faceDiv.parentNode) {
                faceDiv.parentNode.removeChild(faceDiv);
            }
        }, duration);
    }

    /**
     * Mostrar carita grande (para mensajes importantes)
     */
    showLargeFace(type, message, containerId = 'face-container') {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        container.innerHTML = `
            <div class="text-center">
                <div class="face-large face-${type}">${this.faces[type]}</div>
                <h3>${message}</h3>
            </div>
        `;
        
        // Auto-ocultar después de 5 segundos
        setTimeout(() => {
            container.innerHTML = '';
        }, 5000);
    }

    /**
     * Crear alerta con carita
     */
    createAlertWithFace(type, message, containerId = 'alerts-container') {
        const container = document.getElementById(containerId);
        if (!container) return;
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert-with-face alert-${type}-face alert-dismissible fade show`;
        alertDiv.innerHTML = `
            <span class="face-icon face-${type}">${this.faces[type]}</span>
            <span>${message}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        container.appendChild(alertDiv);
        
        // Auto-remover después de 5 segundos
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.classList.remove('show');
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.parentNode.removeChild(alertDiv);
                    }
                }, 300);
            }
        }, 5000);
    }

    /**
     * Agregar caritas a botones
     */
    addFaceToButton(buttonId, faceType) {
        const button = document.getElementById(buttonId);
        if (!button) return;
        
        button.classList.add('btn-face');
        const faceSpan = document.createElement('span');
        faceSpan.className = 'face-icon';
        faceSpan.textContent = this.faces[faceType];
        faceSpan.classList.add(`face-${faceType}`);
        
        button.insertBefore(faceSpan, button.firstChild);
    }

    /**
     * Mostrar carita de éxito
     */
    showSuccess(message, type = 'floating') {
        if (type === 'floating') {
            this.showFloatingFace('success', message);
        } else if (type === 'large') {
            this.showLargeFace('success', message);
        } else {
            this.createAlertWithFace('success', message);
        }
    }

    /**
     * Mostrar carita de error
     */
    showError(message, type = 'floating') {
        if (type === 'floating') {
            this.showFloatingFace('error', message);
        } else if (type === 'large') {
            this.showLargeFace('error', message);
        } else {
            this.createAlertWithFace('error', message);
        }
    }

    /**
     * Mostrar carita de advertencia
     */
    showWarning(message, type = 'floating') {
        if (type === 'floating') {
            this.showFloatingFace('warning', message);
        } else if (type === 'large') {
            this.showLargeFace('warning', message);
        } else {
            this.createAlertWithFace('warning', message);
        }
    }

    /**
     * Mostrar carita de información
     */
    showInfo(message, type = 'floating') {
        if (type === 'floating') {
            this.showFloatingFace('info', message);
        } else if (type === 'large') {
            this.showLargeFace('info', message);
        } else {
            this.createAlertWithFace('info', message);
        }
    }

    /**
     * Agregar event listeners
     */
    addEventListeners() {
        // Botones de prueba (si existen)
        const testButtons = document.querySelectorAll('[data-face-test]');
        testButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const faceType = button.getAttribute('data-face-test');
                const message = button.getAttribute('data-face-message') || 'Mensaje de prueba';
                this.showFloatingFace(faceType, message);
            });
        });

        // Formularios con validación
        const forms = document.querySelectorAll('form[data-face-feedback]');
        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                // Aquí se puede agregar lógica de validación
                // Por ahora, solo mostramos un mensaje de éxito
                setTimeout(() => {
                    this.showSuccess('¡Formulario enviado correctamente!');
                }, 500);
            });
        });
    }

    /**
     * Animar carita
     */
    animateFace(faceElement, animation = 'bounce') {
        faceElement.style.animation = 'none';
        faceElement.offsetHeight; // Trigger reflow
        faceElement.style.animation = `${animation} 0.6s ease-in-out`;
    }

    /**
     * Obtener carita por tipo
     */
    getFace(type) {
        return this.faces[type] || this.faces.neutral;
    }

    /**
     * Cambiar carita de un elemento
     */
    changeFace(element, newType) {
        const faceIcon = element.querySelector('.face-icon');
        if (faceIcon) {
            faceIcon.textContent = this.getFace(newType);
            faceIcon.className = `face-icon face-${newType}`;
            this.animateFace(faceIcon);
        }
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    window.faceFeedback = new FaceFeedback();
    
    // Agregar funciones globales para uso fácil
    window.showHappyFace = function(message) {
        window.faceFeedback.showSuccess(message);
    };
    
    window.showSadFace = function(message) {
        window.faceFeedback.showError(message);
    };
    
    window.showWarningFace = function(message) {
        window.faceFeedback.showWarning(message);
    };
    
    window.showNeutralFace = function(message) {
        window.faceFeedback.showInfo(message);
    };
});

// Exportar para uso en módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = FaceFeedback;
}
