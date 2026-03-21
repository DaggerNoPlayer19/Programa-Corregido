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
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
            padding: 8px;
            z-index: 10;
            transition: color 0.3s ease;
        }
        .toggle-password:hover {
            color: #4f46e5;
        }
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
            width: 100%;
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
        .password-requirements {
            background-color: #f8fafc;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-top: 0.5rem;
            border-left: 4px solid #4f46e5;
        }
        .requirement-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.25rem;
            font-size: 0.875rem;
            color: #4b5563;
        }
        .requirement-item.valid {
            color: #059669;
        }
        .requirement-item.invalid {
            color: #dc2626;
        }
        .requirement-icon {
            margin-right: 0.5rem;
            font-size: 0.75rem;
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
        
        /* Indicador de fortaleza de contraseña */
        .password-strength {
            height: 4px;
            border-radius: 2px;
            margin-top: 0.5rem;
            transition: all 0.3s ease;
        }
        .strength-0 { width: 0%; background-color: #dc2626; }
        .strength-1 { width: 25%; background-color: #dc2626; }
        .strength-2 { width: 50%; background-color: #f59e0b; }
        .strength-3 { width: 75%; background-color: #10b981; }
        .strength-4 { width: 100%; background-color: #059669; }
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
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Nueva Contraseña</h1>
                <p class="text-gray-600">Crea una nueva contraseña para tu cuenta</p>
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

            <!-- Mostrar errores generales -->
            @if($errors->any())
                <div class="session-status error">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <div>
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Formulario de restablecimiento de contraseña -->
            <form method="POST" action="{{ route('password.store') }}" id="resetForm">
                @csrf
                
                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Correo Electrónico -->
                <div class="mb-6">
                    <label for="email" class="custom-label">
                        <i class="fas fa-envelope mr-2"></i>Correo Electrónico
                    </label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email', $request->email) }}" 
                        required 
                        autofocus 
                        autocomplete="username"
                        class="custom-input"
                        placeholder="correo@ejemplo.com"
                    >   
                    @error('email')
                        <p class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Contraseña -->
                <div class="mb-6 password-container">
                    <label for="password" class="custom-label">
                        <i class="fas fa-lock mr-2"></i>Nueva Contraseña
                    </label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        class="custom-input pr-12"
                        placeholder="••••••••"
                        minlength="8"
                    >
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Mostrar contraseña">
                        <i class="fas fa-eye"></i>
                    </button>
                    
                    <!-- Indicador de fortaleza de contraseña -->
                    <div class="password-strength strength-0" id="passwordStrength"></div>
                    
                    <!-- Requisitos de contraseña -->
                    <div class="password-requirements mt-3">
                        <p class="font-medium text-gray-700 mb-2">La contraseña debe contener:</p>
                        <div class="requirement-item" id="reqLength">
                            <i class="requirement-icon fas fa-circle" id="iconLength"></i>
                            <span>Mínimo 8 caracteres</span>
                        </div>
                        <div class="requirement-item" id="reqUppercase">
                            <i class="requirement-icon fas fa-circle" id="iconUppercase"></i>
                            <span>Al menos una mayúscula</span>
                        </div>
                        <div class="requirement-item" id="reqLowercase">
                            <i class="requirement-icon fas fa-circle" id="iconLowercase"></i>
                            <span>Al menos una minúscula</span>
                        </div>
                        <div class="requirement-item" id="reqNumber">
                            <i class="requirement-icon fas fa-circle" id="iconNumber"></i>
                            <span>Al menos un número</span>
                        </div>
                    </div>
                    
                    @error('password')
                        <p class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Confirmar Contraseña -->
                <div class="mb-8 password-container">
                    <label for="password_confirmation" class="custom-label">
                        <i class="fas fa-lock mr-2"></i>Confirmar Nueva Contraseña
                    </label>
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        class="custom-input pr-12"
                        placeholder="••••••••"
                    >
                    <button type="button" class="toggle-password" id="togglePasswordConfirm" aria-label="Mostrar contraseña">
                        <i class="fas fa-eye"></i>
                    </button>
                    
                    <!-- Indicador de coincidencia -->
                    <div class="mt-2" id="passwordMatch">
                        <i class="fas fa-check-circle text-green-500 mr-1" id="matchIcon" style="display: none;"></i>
                        <span class="text-sm" id="matchText">Las contraseñas deben coincidir</span>
                    </div>
                    
                    @error('password_confirmation')
                        <p class="error-message">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Botón de Restablecer Contraseña -->
                <button type="submit" class="custom-button group" id="submitButton">
                    <i class="fas fa-key mr-2 group-hover:rotate-12 transition-transform"></i>
                    Restablecer Contraseña
                </button>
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
            // Elementos del DOM
            const passwordInput = document.getElementById('password');
            const passwordConfirmInput = document.getElementById('password_confirmation');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const togglePasswordConfirmBtn = document.getElementById('togglePasswordConfirm');
            const passwordStrength = document.getElementById('passwordStrength');
            const submitButton = document.getElementById('submitButton');
            
            // Elementos de requisitos
            const reqLength = document.getElementById('reqLength');
            const reqUppercase = document.getElementById('reqUppercase');
            const reqLowercase = document.getElementById('reqLowercase');
            const reqNumber = document.getElementById('reqNumber');
            
            // Elementos de coincidencia
            const matchIcon = document.getElementById('matchIcon');
            const matchText = document.getElementById('matchText');
            
            // Función para mostrar/ocultar contraseña
            function setupPasswordToggle(inputElement, toggleButton) {
                const eyeIcon = toggleButton.querySelector('i');
                
                toggleButton.addEventListener('click', function() {
                    const type = inputElement.getAttribute('type') === 'password' ? 'text' : 'password';
                    inputElement.setAttribute('type', type);
                    
                    if (type === 'text') {
                        eyeIcon.classList.remove('fa-eye');
                        eyeIcon.classList.add('fa-eye-slash');
                        toggleButton.setAttribute('aria-label', 'Ocultar contraseña');
                        toggleButton.style.color = '#4f46e5';
                    } else {
                        eyeIcon.classList.remove('fa-eye-slash');
                        eyeIcon.classList.add('fa-eye');
                        toggleButton.setAttribute('aria-label', 'Mostrar contraseña');
                        toggleButton.style.color = '#6b7280';
                    }
                    
                    inputElement.focus();
                });
                
                // Permitir mostrar/ocultar con Enter/Space
                toggleButton.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        toggleButton.click();
                    }
                });
            }
            
            // Configurar toggles para ambas contraseñas
            setupPasswordToggle(passwordInput, togglePasswordBtn);
            setupPasswordToggle(passwordConfirmInput, togglePasswordConfirmBtn);
            
            // Función para verificar requisitos de contraseña
            function checkPasswordRequirements(password) {
                const requirements = {
                    length: password.length >= 8,
                    uppercase: /[A-Z]/.test(password),
                    lowercase: /[a-z]/.test(password),
                    number: /\d/.test(password)
                };
                
                // Actualizar indicadores visuales
                updateRequirementIndicator('length', requirements.length);
                updateRequirementIndicator('uppercase', requirements.uppercase);
                updateRequirementIndicator('lowercase', requirements.lowercase);
                updateRequirementIndicator('number', requirements.number);
                
                // Calcular fortaleza (0-4)
                let strength = 0;
                Object.values(requirements).forEach(req => {
                    if (req) strength++;
                });
                
                // Actualizar barra de fortaleza
                passwordStrength.className = `password-strength strength-${strength}`;
                
                return requirements;
            }
            
            // Función para actualizar indicadores de requisitos
            function updateRequirementIndicator(type, isValid) {
                const element = document.getElementById(`req${type.charAt(0).toUpperCase() + type.slice(1)}`);
                const icon = document.getElementById(`icon${type.charAt(0).toUpperCase() + type.slice(1)}`);
                
                if (isValid) {
                    element.classList.add('valid');
                    element.classList.remove('invalid');
                    icon.className = 'requirement-icon fas fa-check-circle';
                    icon.style.color = '#059669';
                } else {
                    element.classList.add('invalid');
                    element.classList.remove('valid');
                    icon.className = 'requirement-icon fas fa-circle';
                    icon.style.color = '#dc2626';
                }
            }
            
            // Función para verificar coincidencia de contraseñas
            function checkPasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = passwordConfirmInput.value;
                
                if (confirmPassword === '') {
                    matchIcon.style.display = 'none';
                    matchText.textContent = 'Las contraseñas deben coincidir';
                    matchText.style.color = '#4b5563';
                    return false;
                }
                
                if (password === confirmPassword) {
                    matchIcon.style.display = 'inline';
                    matchIcon.className = 'fas fa-check-circle text-green-500 mr-1';
                    matchText.textContent = 'Las contraseñas coinciden';
                    matchText.style.color = '#059669';
                    return true;
                } else {
                    matchIcon.style.display = 'inline';
                    matchIcon.className = 'fas fa-times-circle text-red-500 mr-1';
                    matchText.textContent = 'Las contraseñas no coinciden';
                    matchText.style.color = '#dc2626';
                    return false;
                }
            }
            
            // Función para validar formulario completo
            function validateForm() {
                const password = passwordInput.value;
                const confirmPassword = passwordConfirmInput.value;
                
                if (password.length < 8) {
                    return false;
                }
                
                const requirements = checkPasswordRequirements(password);
                const allRequirementsMet = Object.values(requirements).every(req => req);
                
                if (!allRequirementsMet) {
                    return false;
                }
                
                if (password !== confirmPassword) {
                    return false;
                }
                
                return true;
            }
            
            // Event listeners para validación en tiempo real
            passwordInput.addEventListener('input', function() {
                checkPasswordRequirements(this.value);
                checkPasswordMatch();
                updateSubmitButton();
            });
            
            passwordConfirmInput.addEventListener('input', function() {
                checkPasswordMatch();
                updateSubmitButton();
            });
            
            // Función para actualizar estado del botón de envío
            function updateSubmitButton() {
                if (validateForm()) {
                    submitButton.disabled = false;
                    submitButton.style.opacity = '1';
                    submitButton.style.cursor = 'pointer';
                } else {
                    submitButton.disabled = true;
                    submitButton.style.opacity = '0.7';
                    submitButton.style.cursor = 'not-allowed';
                }
            }
            
            // Validación inicial
            checkPasswordRequirements('');
            checkPasswordMatch();
            updateSubmitButton();
            
            // Validación del formulario al enviar
            const resetForm = document.getElementById('resetForm');
            resetForm.addEventListener('submit', function(e) {
                if (!validateForm()) {
                    e.preventDefault();
                    
                    // Mostrar mensaje de error
                    showError('Por favor, corrige los errores en el formulario antes de enviar.');
                    
                    // Enfocar el primer campo con error
                    if (passwordInput.value.length < 8) {
                        passwordInput.focus();
                    } else if (!checkPasswordMatch()) {
                        passwordConfirmInput.focus();
                    }
                    
                    return false;
                }
                
                // Mostrar estado de carga
                const originalText = submitButton.innerHTML;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Procesando...';
                submitButton.disabled = true;
                
                // Revertir después de 3 segundos máximo (en caso de error)
                setTimeout(() => {
                    submitButton.innerHTML = originalText;
                    updateSubmitButton();
                }, 3000);
            });
            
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
                
                // Insertar después del título
                const title = document.querySelector('.text-center');
                if (title) {
                    title.parentNode.insertBefore(errorDiv, title.nextSibling);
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
        });
    </script>
</body>
</html>