<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilo para el fondo con imagen de UPTEX */
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                        url('https://uptexcoco.edomex.gob.mx/sites/uptexcoco.edomex.gob.mx/files/images/IMG_9168.JPG');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        /* Asegurar que el contenido esté por encima del fondo */
        .content-wrapper {
            position: relative;
            z-index: 1;
        }
        
        /* Estilos para inputs y componentes */
        .custom-input {
            border-radius: 0.5rem;
            border: 2px solid #e5e7eb;
            padding: 0.75rem 1rem;
            width: 100%;
            background-color: white;
            color: #1f2937;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .custom-input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        .custom-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .custom-button {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 0.875rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            letter-spacing: 0.5px;
        }
        .custom-button:hover {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
        }
        .custom-button:active {
            transform: translateY(0);
        }
        .custom-button:focus {
            outline: none;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.3);
        }
        .link-style {
            color: #4f46e5;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .link-style:hover {
            color: #4338ca;
            text-decoration: underline;
        }
        .session-status {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            animation: slideIn 0.5s ease;
        }
        .session-status.success {
            background-color: #d1fae5;
            color: #065f46;
            border: 2px solid #a7f3d0;
        }
        .session-status.error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 2px solid #fecaca;
        }
        
        /* Estilo para el contenedor principal */
        .reset-container {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border-radius: 1.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Media queries para responsividad */
        @media (max-width: 640px) {
            body {
                padding: 1rem;
            }
            .reset-container {
                margin: 0.5rem;
                padding: 1.5rem;
            }
            .custom-input {
                padding: 1rem;
                font-size: 1.125rem;
            }
            .custom-button {
                padding: 1rem;
                font-size: 1.125rem;
            }
        }
        
        /* Animación de entrada */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        /* Estilo para el texto informativo */
        .info-text {
            color: #4b5563;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="content-wrapper w-full max-w-md animate-fade-in">
        <!-- Contenedor principal -->
        <div class="reset-container p-8">
            <!-- Logo y título -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl shadow-lg mb-4 overflow-hidden bg-white">
                    <img src="https://lh6.googleusercontent.com/proxy/mVvZZ8haJ0Xe5m2_drAzW14HIXLxXt6pTl2D-xe9v1IEciEX4gP_CGitYmZndjNkRtzwhAkf__k40DTAiokz-i22Ns_O6aTr4t5ozo2tsow4u1k4ccRHXJuWm7huTrONg9AACl5BLSSNoQBQumsyyfLrsHtpuEEkjDQ1a2vB_T_wqQ" 
                         alt="Logo UPTEX" 
                         class="w-full h-full object-contain p-2">
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Restablecer Contraseña</h1>
                <p class="text-gray-600">Recupera el acceso a tu cuenta</p>
            </div>

            <!-- Mensaje informativo -->
            <div class="info-text mb-6">
                <p class="text-gray-700">
                    <i class="fas fa-key mr-2 text-indigo-600"></i>
                    ¿Olvidaste tu contraseña? No hay problema. Solo déjanos saber tu dirección de correo electrónico 
                    y te enviaremos un enlace para restablecer la contraseña que te permitirá elegir una nueva.
                </p>
            </div>

            <!-- Mostrar mensajes de sesión -->
            @if(session('status'))
                <div class="session-status success">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                </div>
            @endif

            <!-- Formulario de restablecimiento de contraseña -->
            <form method="POST" action="{{ route('password.email') }}" id="resetForm">
                @csrf
                
                <!-- Token CSRF de protección -->
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <!-- Correo Electrónico -->
                <div class="mb-6">
                    <label for="email" class="custom-label">
                        <i class="fas fa-envelope mr-2"></i>Correo Electrónico
                    </label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus 
                        autocomplete="email"
                        class="custom-input"
                        placeholder="correo@ejemplo.com"
                        oninvalid="this.setCustomValidity('Por favor, ingresa un correo electrónico válido')"
                        oninput="this.setCustomValidity('')"
                    >   
                    @error('email')
                        <p class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Botón de Enviar Enlace -->
                <div class="flex items-center justify-end">
                    <button type="submit" class="custom-button group">
                        <i class="fas fa-paper-plane mr-2 group-hover:translate-x-1 transition-transform"></i>
                        Enviar Enlace de Restablecimiento
                    </button>
                </div>
            </form>
            
            <!-- Enlace para volver al login -->
            <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                <a href="{{ route('login') }}" class="link-style">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Volver al inicio de sesión
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Validación del formulario
            const resetForm = document.getElementById('resetForm');
            if (resetForm) {
                let submitAttempts = 0;
                const maxAttempts = 3;
                
                resetForm.addEventListener('submit', function(e) {
                    submitAttempts++;
                    
                    // Validación del email
                    const email = document.getElementById('email').value;
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    
                    if (!email) {
                        e.preventDefault();
                        showError('Por favor, ingresa tu correo electrónico');
                        return false;
                    }
                    
                    if (!emailRegex.test(email)) {
                        e.preventDefault();
                        showError('Por favor, ingresa un correo electrónico válido');
                        return false;
                    }
                    
                    if (submitAttempts >= maxAttempts) {
                        e.preventDefault();
                        showError('Demasiados intentos. Por favor, espera unos minutos.');
                        return false;
                    }
                    
                    // Mostrar estado de carga
                    if (submitAttempts > 0) {
                        const submitBtn = resetForm.querySelector('button[type="submit"]');
                        const originalText = submitBtn.innerHTML;
                        
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enviando...';
                        submitBtn.disabled = true;
                        
                        setTimeout(() => {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }, 1500);
                    }
                });
            }
            
            // Función para mostrar errores
            function showError(message) {
                // Remover errores previos
                const existingError = document.querySelector('.client-error');
                if (existingError) existingError.remove();
                
                // Crear nuevo mensaje de error
                const errorDiv = document.createElement('div');
                errorDiv.className = 'session-status error client-error';
                errorDiv.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span>${message}</span>
                    </div>
                `;
                
                // Insertar después del mensaje informativo
                const infoText = document.querySelector('.info-text');
                if (infoText) {
                    infoText.parentNode.insertBefore(errorDiv, infoText.nextSibling);
                }
                
                // Auto-remover después de 5 segundos
                setTimeout(() => {
                    errorDiv.style.opacity = '0';
                    errorDiv.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => errorDiv.remove(), 500);
                }, 5000);
            }
            
            // Auto-remover mensajes del servidor después de 5 segundos
            setTimeout(() => {
                const statusMessages = document.querySelectorAll('.session-status');
                statusMessages.forEach(message => {
                    message.style.opacity = '0';
                    message.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => {
                        if (message.parentNode) {
                            message.remove();
                        }
                    }, 500);
                });
            }, 5000);
            
            // Efecto de enfoque en el campo de email
            const emailInput = document.getElementById('email');
            if (emailInput) {
                emailInput.addEventListener('focus', function() {
                    this.parentElement.classList.add('ring-2', 'ring-indigo-200');
                });
                
                emailInput.addEventListener('blur', function() {
                    this.parentElement.classList.remove('ring-2', 'ring-indigo-200');
                });
            }
        });
        
        // Validación en tiempo real del email
        document.getElementById('email')?.addEventListener('input', function(e) {
            const email = e.target.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && !emailRegex.test(email)) {
                e.target.classList.add('border-red-500');
            } else {
                e.target.classList.remove('border-red-500');
            }
        });
    </script>
</body>
</html>