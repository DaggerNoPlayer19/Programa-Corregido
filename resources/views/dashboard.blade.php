<x-app-layout>
    <x-slot name="header">
        <!-- <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2> -->
    </x-slot>

    <div class="flex">
        {{-- Sidebar fijo --}}
        <x-sidebar />

        {{-- Contenido principal --}}
        <main class="ml-0 lg:ml-64 w-full min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 dark:from-gray-900 dark:to-gray-800 p-4 md:p-6 relative">
            
            <!-- BOTÓN DE AYUDA / CONTACTO - SIGNO DE INTERROGACIÓN -->
            <div class="fixed bottom-6 right-6 z-50">
                <button onclick="toggleContactModal()" 
                    class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 
                           text-white rounded-full w-14 h-14 flex items-center justify-center 
                           shadow-lg transform hover:scale-110 transition-all duration-200 
                           border-2 border-white dark:border-gray-800">
                    <i class="fas fa-question text-2xl"></i>
                </button>
            </div>

            <!-- MODAL DE CONTACTO / AYUDA -->
            <div id="contactModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 hover:scale-100">
                    
                    <!-- Cabecera del Modal -->
                    <div class="flex justify-between items-center p-6 border-b border-gray-200 dark:border-gray-700 sticky top-0 bg-white dark:bg-gray-800 z-10">
                        <h3 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100">
                            <i class="fas fa-headset mr-2 text-blue-600 dark:text-blue-400"></i>
                            Centro de Ayuda
                        </h3>
                        <button onclick="toggleContactModal()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full transition-colors">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                    
                    <!-- Contenido del Modal -->
                    <div class="p-6 space-y-6">
                        
                        <!-- Problemas con Acceso -->
                        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-5 border border-blue-200 dark:border-blue-800">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center">
                                        <i class="fas fa-exclamation-circle text-xl text-blue-600 dark:text-blue-300"></i>
                                    </div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h4 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-2">
                                        ¿Problemas con tu acceso?
                                    </h4>
                                    <p class="text-blue-700 dark:text-blue-200 text-sm leading-relaxed">
                                        Si tienes problemas respecto al sistema, 
                                        te pedimos dirigirte al <strong class="font-bold">departamento de sistemas</strong>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Reporte de Fallas - CORREO Y CAPTURA -->
                        <div class="bg-red-50 dark:bg-red-900/20 rounded-lg p-5 border border-red-200 dark:border-red-800">
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="w-10 h-10 bg-red-100 dark:bg-red-800 rounded-full flex items-center justify-center">
                                            <i class="fas fa-exclamation-triangle text-xl text-red-600 dark:text-red-300"></i>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h4 class="text-lg font-semibold text-red-800 dark:text-red-300 mb-2">
                                            ¿Presentas alguna falla en el sistema?
                                        </h4>
                                        <p class="text-red-700 dark:text-red-200 text-sm leading-relaxed">
                                            A continuación, si presentas alguna falla dentro del sistema, te invitamos a reportarlo al siguiente correo:
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- CORREO ELECTRÓNICO -->
                                <div class="bg-white dark:bg-gray-800 rounded-lg p-4 ml-8 border border-gray-200 dark:border-gray-700">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div>
                                            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Correo de soporte técnico</span>
                                            <a href="mailto:sistemasdepartamento@uptex.edu.mx" 
                                               class="text-base sm:text-lg font-bold text-blue-600 dark:text-blue-400 hover:underline block mt-1 break-all">
                                                sistemasdepartamento@uptex.edu.mx
                                            </a>
                                        </div>
                                        <button onclick="copyEmail()" 
                                                class="bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 
                                                       text-gray-700 dark:text-gray-300 px-4 py-2 rounded-lg text-sm 
                                                       flex items-center justify-center space-x-2 transition-colors font-medium">
                                            <i class="fas fa-copy"></i>
                                            <span>Copiar correo</span>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- CAPTURA DE PANTALLA -->
                                <div class="flex items-start mt-3 bg-yellow-50 dark:bg-yellow-900/20 p-4 rounded-lg ml-8 border border-yellow-200 dark:border-yellow-800">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-camera text-xl text-yellow-600 dark:text-yellow-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-yellow-700 dark:text-yellow-200 text-sm">
                                            <strong class="font-bold">Toma una captura de pantalla de la falla que presentaste</strong> 
                                            y envíala adjunta en el correo. Nosotros nos encargaremos de solucionarla a la brevedad.
                                        </p>
                                        <p class="text-yellow-600 dark:text-yellow-300 text-xs mt-2 font-semibold">
                                            ¡Gracias por ayudarnos a mejorar el sistema!
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mensaje de agradecimiento -->
                        <div class="text-center text-gray-500 dark:text-gray-400 text-sm border-t border-gray-200 dark:border-gray-700 pt-4">
                            <i class="fas fa-heart text-red-500 mr-1"></i>
                            Estamos para ayudarte
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tu contenido existente -->
            <div class="max-w-7xl mx-auto">
                <!-- Encabezado animado -->
                <div class="text-center mb-8 pt-6 animate-fade-in">
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-800 dark:text-white mb-4">
                        <span class="animate-gradient bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-400 dark:to-purple-400 bg-clip-text text-transparent">
                            Bienvenido de nuevo
                        </span>
                    </h1>
                    <p class="text-lg text-gray-600 dark:text-gray-300">Que tengas un día maravilloso</p>
                </div>

                <!-- Contenedor de frases motivacionales con animación -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Tarjeta 1 con animación flotante -->
                    <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-2xl p-6 shadow-xl border border-white/20 dark:border-gray-700/20 animate-float-slow">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-cyan-400 flex items-center justify-center mr-4 animate-pulse-slow">
                                <i class="fas fa-heart text-white text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 dark:text-white">Frase del día</h3>
                        </div>
                        <p id="dailyPhrase" class="text-gray-700 dark:text-gray-300 text-lg italic mb-4 animate-fade-in-delay"></p>
                        <div class="flex justify-end">
                            <span class="text-sm text-blue-600 dark:text-blue-400 font-medium animate-glow">
                                <i class="fas fa-sparkles mr-2"></i>Motivación diaria
                            </span>
                        </div>
                    </div>

                    <!-- Tarjeta 2 con animación flotante inversa -->
                    <div class="bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl p-6 shadow-xl animate-float-reverse">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center mr-4 animate-spin-slow">
                                <i class="fas fa-star text-white text-xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white">Inspiración</h3>
                        </div>
                        <p class="text-white/90 text-lg italic mb-4 animate-fade-in-delay-2">
                            "Los pequeños pasos diarios llevan a grandes resultados."
                        </p>
                        <div class="flex justify-end">
                            <span class="text-sm text-white/80 font-medium animate-pulse">
                                <i class="fas fa-magic mr-2"></i>Palabras de aliento
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Área central con animación de partículas -->
                <div class="relative bg-gradient-to-r from-white/90 to-white/70 dark:from-gray-800/90 dark:to-gray-800/70 backdrop-blur-sm rounded-3xl p-8 mb-8 shadow-2xl overflow-hidden border border-white/30 dark:border-gray-700/30">
                    <!-- Partículas animadas -->
                    <div class="absolute inset-0 overflow-hidden">
                        <div class="particle particle-1"></div>
                        <div class="particle particle-2"></div>
                        <div class="particle particle-3"></div>
                        <div class="particle particle-4"></div>
                        <div class="particle particle-5"></div>
                    </div>

                    <div class="relative z-10 text-center">
                        <div class="mb-6 animate-bounce-slow">
                            <div class="inline-block p-4 rounded-full bg-gradient-to-r from-yellow-400 to-orange-500 shadow-lg">
                                <i class="fas fa-sun text-white text-4xl"></i>
                            </div>
                        </div>
                        
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-white mb-6 animate-typewriter">
                            Hoy es un buen día para...
                        </h2>
                        
                        <div class="space-y-4 max-w-2xl mx-auto">
                            <div class="flex items-center justify-center space-x-3 animate-slide-in-left">
                                <i class="fas fa-check-circle text-green-500 text-xl"></i>
                                <span class="text-lg text-gray-700 dark:text-gray-300">Ser amable contigo mismo</span>
                            </div>
                            <div class="flex items-center justify-center space-x-3 animate-slide-in-right">
                                <i class="fas fa-check-circle text-green-500 text-xl"></i>
                                <span class="text-lg text-gray-700 dark:text-gray-300">Agradecer por lo que tienes</span>
                            </div>
                            <div class="flex items-center justify-center space-x-3 animate-slide-in-left">
                                <i class="fas fa-check-circle text-green-500 text-xl"></i>
                                <span class="text-lg text-gray-700 dark:text-gray-300">Dar un paso hacia tus metas</span>
                            </div>
                        </div>

                        <div class="mt-8">
                            <button onclick="showNewMessage()" class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-full font-semibold hover:shadow-lg transform hover:-translate-y-1 transition-all duration-300 animate-pulse-gentle">
                                <i class="fas fa-gift mr-2"></i>Obtén un mensaje especial
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sección de logros del día -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-gradient-to-br from-cyan-500 to-blue-600 rounded-2xl p-6 text-center shadow-lg transform hover:scale-105 transition-transform duration-300 animate-fade-in-up">
                        <div class="text-white mb-4">
                            <i class="fas fa-smile-beam text-4xl mb-3"></i>
                            <h4 class="text-xl font-bold">Estado de ánimo</h4>
                        </div>
                        <p class="text-white/90">Hoy te sientes increíble</p>
                    </div>

                    <div class="bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl p-6 text-center shadow-lg transform hover:scale-105 transition-transform duration-300 animate-fade-in-up-delay">
                        <div class="text-white mb-4">
                            <i class="fas fa-brain text-4xl mb-3"></i>
                            <h4 class="text-xl font-bold">Energía mental</h4>
                        </div>
                        <p class="text-white/90">Tu mente está clara y enfocada</p>
                    </div>

                    <div class="bg-gradient-to-br from-orange-500 to-red-500 rounded-2xl p-6 text-center shadow-lg transform hover:scale-105 transition-transform duration-300 animate-fade-in-up-delay-2">
                        <div class="text-white mb-4">
                            <i class="fas fa-bolt text-4xl mb-3"></i>
                            <h4 class="text-xl font-bold">Vitalidad</h4>
                        </div>
                        <p class="text-white/90">Lleno de energía positiva</p>
                    </div>
                </div>

                <!-- Frase final animada -->
                <div class="text-center py-8">
                    <div class="inline-block p-4 rounded-full bg-white/20 dark:bg-gray-800/20 backdrop-blur-sm mb-4 animate-ping-slow">
                        <i class="fas fa-quote-right text-blue-500 dark:text-blue-400 text-2xl"></i>
                    </div>
                    <p class="text-2xl md:text-3xl font-bold text-gray-800 dark:text-white mb-2 animate-fade-in-long">
                        "El único límite para tu crecimiento eres tú mismo"
                    </p>
                    <p class="text-gray-600 dark:text-gray-400 animate-fade-in-long-delay">
                        Recuerda esto cada día
                    </p>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal para mensaje especial -->
    <div id="messageModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 max-w-md mx-4 shadow-2xl transform transition-all duration-500 scale-95 animate-modal-in">
            <div class="text-center">
                <div class="w-20 h-20 rounded-full bg-gradient-to-r from-pink-500 to-rose-500 flex items-center justify-center mx-auto mb-6 animate-spin-once">
                    <i class="fas fa-heart text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Mensaje especial para ti</h3>
                <p id="specialMessage" class="text-lg text-gray-700 dark:text-gray-300 mb-6 italic">
                    <!-- El mensaje se insertará aquí -->
                </p>
                <button onclick="hideMessage()" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-full font-medium transition-colors duration-300">
                    Gracias ❤️
                </button>
            </div>
        </div>
    </div>

    <!-- Agregar Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        // Funciones para el modal de contacto
        function toggleContactModal() {
            const modal = document.getElementById('contactModal');
            modal.classList.toggle('hidden');
            
            if (!modal.classList.contains('hidden')) {
                document.body.style.overflow = 'hidden';
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
            } else {
                document.body.style.overflow = 'auto';
            }
        }

        function copyEmail() {
            const email = 'sistemasdepartamento@uptex.edu.mx';
            
            navigator.clipboard.writeText(email).then(function() {
                showNotification('¡Correo copiado al portapapeles!', 'success');
            }).catch(function(err) {
                const textarea = document.createElement('textarea');
                textarea.value = email;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
                showNotification('¡Correo copiado al portapapeles!', 'success');
            });
        }

        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 ${
                type === 'success' ? 'bg-green-500' : 'bg-blue-500'
            } text-white px-4 py-3 rounded-lg shadow-xl z-50 flex items-center space-x-3 transform transition-all duration-500 animate-fade-in-down`;
            
            notification.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'} text-lg"></i>
                <span class="font-medium">${message}</span>
                <button onclick="this.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateY(-20px)';
                setTimeout(() => notification.remove(), 500);
            }, 4000);
        }

        // Frase del día
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('dailyPhrase').textContent =
                `"${getPhraseOfTheDay()}"`;
        });

        const dailyMessages = [
            "Cada día es una nueva oportunidad para empezar de nuevo.",
            "Confía en el proceso, incluso cuando no entiendas el camino.",
            "Eres capaz de lograr más de lo que imaginas.",
            "Pequeños avances diarios crean grandes resultados.",
            "Hoy es un buen día para creer en ti.",
            "No te compares, tu camino es único.",
            "La constancia vence al talento cuando el talento no es constante.",
            "Haz hoy algo que tu yo del futuro agradecerá.",
            "Todo esfuerzo suma, aunque hoy no lo veas.",
            "Respira, confía y sigue adelante.",
            "El cambio empieza cuando decides no rendirte.",
            "Tus sueños merecen tu valentía.",
            "Avanza incluso si es lento, pero no te detengas.",
            "Cada error te acerca a tu mejor versión.",
            "Hoy puedes hacerlo mejor que ayer.",
            "La disciplina es una forma de amor propio.",
            "No esperes el momento perfecto, créalo.",
            "Eres más fuerte que cualquier excusa.",
            "Lo que siembras hoy, florece mañana.",
            "Tu actitud define tu dirección.",
            "Agradecer transforma lo que tienes en suficiente.",
            "La paciencia también es progreso.",
            "No todo tiene que ser perfecto para ser valioso.",
            "Hoy es un buen día para intentarlo otra vez.",
            "El esfuerzo silencioso también cuenta.",
            "Cree en ti incluso cuando nadie más lo haga.",
            "Cada día que sigues, ya es una victoria.",
            "No subestimes lo lejos que puedes llegar.",
            "Hazlo con miedo, pero hazlo.",
            "La perseverancia abre puertas invisibles.",
            "Tu mejor competencia eres tú mismo.",
            "Hoy elige avanzar, no rendirte.",
            "El progreso real no siempre hace ruido.",
            "Lo estás haciendo mejor de lo que crees.",
            "No te castigues por aprender.",
            "El éxito es la suma de hábitos diarios.",
            "Hoy también cuenta.",
            "Confía en lo que estás construyendo.",
            "Paso a paso sigue siendo avance.",
            "Nunca es tarde para mejorar."
        ];

        function getPhraseOfTheDay() {
            const today = new Date();
            const start = new Date(today.getFullYear(), 0, 0);
            const diff = today - start;
            const oneDay = 1000 * 60 * 60 * 24;
            const dayOfYear = Math.floor(diff / oneDay);
            return dailyMessages[dayOfYear % dailyMessages.length];
        }

        // Mensajes positivos
        const positiveMessages = [
            "Eres más fuerte de lo que crees y más capaz de lo que imaginas.",
            "Hoy es tu día para brillar. El mundo necesita tu luz única.",
            "Cada desafío es una oportunidad disfrazada para crecer.",
            "Tu sonrisa puede cambiar el día de alguien, incluyendo el tuyo.",
            "Eres una obra maestra en progreso. ¡Disfruta el proceso!",
            "La calma dentro de ti es más poderosa que la tormenta a tu alrededor.",
            "Mereces amor, paz y toda la felicidad del mundo.",
            "Los pequeños progresos siguen siendo progresos. ¡Celébralos!",
            "Tu presencia hace una diferencia positiva en el mundo.",
            "La paciencia contigo mismo es la mayor forma de amor propio."
        ];

        // Mostrar modal con mensaje aleatorio
        function showNewMessage() {
            const modal = document.getElementById('messageModal');
            const messageElement = document.getElementById('specialMessage');
            
            const randomMessage = positiveMessages[Math.floor(Math.random() * positiveMessages.length)];
            messageElement.textContent = `"${randomMessage}"`;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                modal.querySelector('.animate-modal-in').classList.remove('scale-95');
            }, 10);
        }

        // Ocultar modal
        function hideMessage() {
            const modal = document.getElementById('messageModal');
            modal.querySelector('.animate-modal-in').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }, 300);
        }

        // Cerrar modal de contacto con ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const contactModal = document.getElementById('contactModal');
                if (!contactModal.classList.contains('hidden')) {
                    toggleContactModal();
                }
                hideMessage();
            }
        });

        // Cerrar modal de contacto al hacer clic fuera
        document.addEventListener('DOMContentLoaded', function() {
            const contactModal = document.getElementById('contactModal');
            if (contactModal) {
                contactModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        toggleContactModal();
                    }
                });
            }

            // Cerrar modal de mensaje al hacer clic fuera
            const messageModal = document.getElementById('messageModal');
            if (messageModal) {
                messageModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        hideMessage();
                    }
                });
            }
        });

        // Detectar tema automático
        document.addEventListener('DOMContentLoaded', function() {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (prefersDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        });
    </script>

    <style>
        /* Estilos para el modal de contacto y notificaciones */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in-down {
            animation: fadeInDown 0.3s ease-out;
        }

        @media (max-width: 640px) {
            #contactModal .bg-white {
                margin: 1rem;
                max-height: calc(100vh - 2rem);
            }
            
            .fixed.bottom-6.right-6 button {
                width: 3rem;
                height: 3rem;
            }
            
            .fixed.bottom-6.right-6 button i {
                font-size: 1.25rem;
            }
        }

        /* Scroll personalizado para el modal */
        #contactModal .overflow-y-auto {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e0 #f1f5f9;
        }

        #contactModal .overflow-y-auto::-webkit-scrollbar {
            width: 6px;
        }

        #contactModal .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        #contactModal .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 10px;
        }

        #contactModal .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .dark #contactModal .overflow-y-auto {
            scrollbar-color: #4b5563 #1f2937;
        }

        .dark #contactModal .overflow-y-auto::-webkit-scrollbar-track {
            background: #1f2937;
        }

        .dark #contactModal .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #4b5563;
        }

        .dark #contactModal .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }

        .fixed.bottom-6.right-6 button {
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            animation: pulse 2s 3;
        }

        .dark .fixed.bottom-6.right-6 button {
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.5);
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(37, 99, 235, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0);
            }
        }

        /* Tus estilos existentes de animaciones */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes floatReverse {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(10px); }
        }

        @keyframes gradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes bounceSlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes typewriter {
            from { width: 0; }
            to { width: 100%; }
        }

        @keyframes slideInLeft {
            from { transform: translateX(-50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideInRight {
            from { transform: translateX(50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes pulseSlow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        @keyframes pulseGentle {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        @keyframes glow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }

        @keyframes pingSlow {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(2); opacity: 0; }
        }

        @keyframes modalIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        /* Partículas flotantes */
        .particle {
            position: absolute;
            background: linear-gradient(45deg, rgba(59, 130, 246, 0.2), rgba(168, 85, 247, 0.2));
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        .particle-1 { width: 60px; height: 60px; top: 10%; left: 5%; animation-duration: 25s; }
        .particle-2 { width: 40px; height: 40px; top: 60%; right: 10%; animation-duration: 30s; }
        .particle-3 { width: 80px; height: 80px; bottom: 20%; left: 15%; animation-duration: 35s; }
        .particle-4 { width: 30px; height: 30px; top: 30%; right: 20%; animation-duration: 20s; }
        .particle-5 { width: 50px; height: 50px; bottom: 40%; right: 30%; animation-duration: 40s; }

        /* Clases de animación */
        .animate-fade-in { animation: fadeIn 1s ease-out; }
        .animate-fade-in-delay { animation: fadeIn 1s ease-out 0.3s both; }
        .animate-fade-in-delay-2 { animation: fadeIn 1s ease-out 0.6s both; }
        .animate-fade-in-long { animation: fadeIn 2s ease-out; }
        .animate-fade-in-long-delay { animation: fadeIn 2s ease-out 0.5s both; }
        .animate-fade-in-up { animation: fadeIn 1s ease-out, slideInLeft 0.8s ease-out; }
        .animate-fade-in-up-delay { animation: fadeIn 1s ease-out 0.2s both, slideInLeft 0.8s ease-out 0.2s both; }
        .animate-fade-in-up-delay-2 { animation: fadeIn 1s ease-out 0.4s both, slideInLeft 0.8s ease-out 0.4s both; }
        .animate-float-slow { animation: float 6s ease-in-out infinite; }
        .animate-float-reverse { animation: floatReverse 8s ease-in-out infinite; }
        .animate-gradient { background-size: 200% 200%; animation: gradient 3s ease infinite; }
        .animate-bounce-slow { animation: bounceSlow 4s ease-in-out infinite; }
        .animate-spin-slow { animation: spinSlow 20s linear infinite; }
        .animate-spin-once { animation: spinSlow 0.5s ease-out; }
        .animate-typewriter { overflow: hidden; white-space: nowrap; animation: typewriter 2s steps(40, end); }
        .animate-slide-in-left { animation: slideInLeft 0.8s ease-out; }
        .animate-slide-in-right { animation: slideInRight 0.8s ease-out; }
        .animate-pulse-slow { animation: pulseSlow 2s ease-in-out infinite; }
        .animate-pulse-gentle { animation: pulseGentle 2s ease-in-out infinite; }
        .animate-pulse { animation: pulseSlow 1.5s ease-in-out infinite; }
        .animate-glow { animation: glow 2s ease-in-out infinite; }
        .animate-ping-slow { animation: pingSlow 3s ease-out infinite; }
        .animate-modal-in { animation: modalIn 0.3s ease-out; }

        * {
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        html {
            scroll-behavior: smooth;
        }

        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
    </style>
</x-app-layout>