<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Estilo para el fondo con imagen */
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
        .custom-checkbox {
            width: 1.125rem;
            height: 1.125rem;
            border-radius: 0.25rem;
            border: 2px solid #d1d5db;
            background-color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .custom-checkbox:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        .custom-checkbox:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        /* Estilo para el contenedor del login */
        .login-container {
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
            .login-container {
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
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="content-wrapper w-full max-w-md animate-fade-in">
        <!-- Contenedor principal del login -->
        <div class="login-container p-8">
            <!-- Logo y título -->
            <div class="text-center mb-8">
               <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl shadow-lg mb-4 overflow-hidden bg-white">
    <img src="https://lh6.googleusercontent.com/proxy/mVvZZ8haJ0Xe5m2_drAzW14HIXLxXt6pTl2D-xe9v1IEciEX4gP_CGitYmZndjNkRtzwhAkf__k40DTAiokz-i22Ns_O6aTr4t5ozo2tsow4u1k4ccRHXJuWm7huTrONg9AACl5BLSSNoQBQumsyyfLrsHtpuEEkjDQ1a2vB_T_wqQ" 
         alt="Logo de la empresa" 
         class="w-full h-full object-contain p-2">
</div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Bienvenido</h1>
                <p class="text-gray-600">Ingresa tus credenciales para continuar</p>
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

            <!-- Formulario de login -->
            <form method="POST" action="{{ route('login') }}" id="loginForm">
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
                        autocomplete="username"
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

                <!-- Contraseña -->
                <div class="mb-6 password-container">
                    <label for="password" class="custom-label">
                        <i class="fas fa-key mr-2"></i>Contraseña
                    </label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        class="custom-input pr-12"
                        placeholder="••••••••"
                        minlength="8"
                        oninvalid="this.setCustomValidity('La contraseña debe tener al menos 8 caracteres')"
                        oninput="this.setCustomValidity('')"
                    >   
                </div>

                <!-- Recordarme y Olvidé contraseña -->
                <div class="flex items-center justify-between mb-8">
                    <label class="flex items-center cursor-pointer">
                        <input 
                            id="remember_me" 
                            type="checkbox" 
                            name="remember"
                            class="custom-checkbox mr-3"
                        >
                        <span class="text-gray-700 font-medium">Recordar sesión</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="link-style">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>

                <!-- Botón de Iniciar Sesión -->
                <button type="submit" class="custom-button group">
                    <i class="fas fa-sign-in-alt mr-2 group-hover:translate-x-1 transition-transform"></i>
                    Iniciar sesión
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Solo un botón para mostrar/ocultar contraseña
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            
            if (togglePassword && passwordInput) {
                const eyeIcon = togglePassword.querySelector('i');
                
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    if (type === 'text') {
                        eyeIcon.classList.remove('fa-eye');
                        eyeIcon.classList.add('fa-eye-slash');
                        togglePassword.setAttribute('aria-label', 'Ocultar contraseña');
                        togglePassword.style.color = '#4f46e5';
                    } else {
                        eyeIcon.classList.remove('fa-eye-slash');
                        eyeIcon.classList.add('fa-eye');
                        togglePassword.setAttribute('aria-label', 'Mostrar contraseña');
                        togglePassword.style.color = '#6b7280';
                    }
                    
                    passwordInput.focus();
                });
                
                // Permitir mostrar/ocultar con Enter/Space
                togglePassword.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        togglePassword.click();
                    }
                });
            }
            
            // Protección contra ataques básicos
            const loginForm = document.getElementById('loginForm');
            if (loginForm) {
                let submitAttempts = 0;
                const maxAttempts = 5;
                
                loginForm.addEventListener('submit', function(e) {
                    submitAttempts++;
                    
                    // Validación adicional del lado del cliente
                    const email = document.getElementById('email').value;
                    const password = document.getElementById('password').value;
                    
                    if (!email || !password) {
                        e.preventDefault();
                        showError('Por favor, completa todos los campos');
                        return false;
                    }
                    
                    if (submitAttempts >= maxAttempts) {
                        e.preventDefault();
                        showError('Demasiados intentos. Por favor, espera unos minutos.');
                        return false;
                    }
                    
                    // Agregar delay para evitar fuerza bruta
                    if (submitAttempts > 1) {
                        const submitBtn = loginForm.querySelector('button[type="submit"]');
                        const originalText = submitBtn.innerHTML;
                        
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Verificando...';
                        submitBtn.disabled = true;
                        
                        setTimeout(() => {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }, 1000);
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
            
            // Prevenir copiar/pegar en ciertos campos (opcional)
            document.getElementById('password').addEventListener('copy', function(e) {
                e.preventDefault();
            });
            
            document.getElementById('password').addEventListener('paste', function(e) {
                e.preventDefault();
            });
        });
        
        // Prevenir que el formulario se envíe con Enter fuera de los campos
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && e.target.type !== 'text' && e.target.type !== 'password' && e.target.type !== 'email') {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>