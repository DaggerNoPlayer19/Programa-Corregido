<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- AlpineJS para interactividad -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Ocultar elementos con x-cloak hasta que AlpineJS se inicialice */
        [x-cloak] { display: none !important; }
        
        /* Transiciones suaves para sidebar */
        .sidebar-transition {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Variables CSS de tu diseño original */
        :root {
            --sidebar-bg: #1F2937;
            --sidebar-text: #F9FAFB;
            --sidebar-hover: #374151;
            --sidebar-active: #4F46E5;
            --sidebar-border: #374151;
            --body-bg: #F9FAFB;
            --logout-hover: #DC2626;
        }

        /* Modo claro */
        @media (prefers-color-scheme: light) {
            :root {
                --sidebar-bg: #FFFFFF;
                --sidebar-text: #374151;
                --sidebar-hover: #F3F4F6;
                --sidebar-active: #4F46E5;
                --sidebar-border: #E5E7EB;
                --body-bg: #F9FAFB;
                --logout-hover: #DC2626;
            }
            
            .sidebar-scroll-light::-webkit-scrollbar-track {
                background: #F3F4F6;
            }
            
            .sidebar-scroll-light::-webkit-scrollbar-thumb {
                background: #9CA3AF;
            }
            
            .sidebar-scroll-light::-webkit-scrollbar-thumb:hover {
                background: #6B7280;
            }
        }

        /* Modo oscuro */
        @media (prefers-color-scheme: dark) {
            :root {
                --sidebar-bg: #1F2937;
                --sidebar-text: #F9FAFB;
                --sidebar-hover: #374151;
                --sidebar-active: #4F46E5;
                --sidebar-border: #374151;
                --body-bg: #111827;
                --logout-hover: #DC2626;
            }
            
            .sidebar-scroll-dark::-webkit-scrollbar-track {
                background: #1F2937;
            }
            
            .sidebar-scroll-dark::-webkit-scrollbar-thumb {
                background: #4B5563;
            }
            
            .sidebar-scroll-dark::-webkit-scrollbar-thumb:hover {
                background: #6B7280;
            }
        }

        /* Scrollbar general */
        .sidebar-scroll {
            scrollbar-width: thin;
        }
        
        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }

        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out;
        }
        
        /* Asegurar transiciones suaves */
        * {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }

        /* Estilos para el menú móvil desplegable de arriba hacia abajo */
        .mobile-dropdown-menu {
            background-color: rgba(31, 41, 55, 0.97) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            max-height: 85vh;
            overflow-y: auto;
        }

        /* Para modo claro */
        @media (prefers-color-scheme: light) {
            .mobile-dropdown-menu {
                background-color: rgba(255, 255, 255, 0.97) !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-300" 
      x-data="{ 
        sidebarOpen: false,
        mobileMenuOpen: false,
        darkMode: false,
        init() {
            // Detectar preferencia del sistema automáticamente
            const darkModeMediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
            
            this.darkMode = darkModeMediaQuery.matches;
            
            if (this.darkMode) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            
            // Escuchar cambios en el sistema
            darkModeMediaQuery.addEventListener('change', (e) => {
                this.darkMode = e.matches;
                if (e.matches) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            });
            
            // Inicialmente cerrado en móviles
            this.sidebarOpen = false;
            this.mobileMenuOpen = false;
        }
      }"
      x-cloak>

    <!-- Botón hamburguesa para móviles -->
    <button @click="mobileMenuOpen = !mobileMenuOpen" 
            class="lg:hidden fixed top-4 right-4 z-50 p-3 rounded-md bg-gray-800 dark:bg-gray-700 text-white shadow-lg hover:bg-gray-700 dark:hover:bg-gray-600 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
        <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    <!-- Overlay para móviles -->
    <div x-show="mobileMenuOpen"
         @click="mobileMenuOpen = false"
         class="lg:hidden fixed inset-0 z-30 bg-black bg-opacity-30"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
    </div>

    <!-- Menú móvil desplegable de arriba hacia abajo -->
    <div x-show="mobileMenuOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-10"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-250"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-10"
         class="lg:hidden fixed top-0 left-0 right-0 z-40 mt-16 mx-4 rounded-b-xl shadow-2xl overflow-hidden mobile-dropdown-menu"
         style="
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            border: 1px solid var(--sidebar-border);
            border-top: none;
         ">
        
        <!-- Menú móvil - contenido -->
        <nav class="p-4 max-h-[70vh] overflow-y-auto sidebar-scroll"
             :class="darkMode ? 'sidebar-scroll-dark' : 'sidebar-scroll-light'">
            <div class="space-y-1">
                
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                   style="{{ request()->routeIs('dashboard') 
                             ? 'background-color: var(--sidebar-active); color: white;' 
                             : 'background-color: transparent;' }}">
                    <i class="fas fa-tachometer-alt w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
                
                <!-- Mi Perfil -->
                <a href="{{ route('profile.edit') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                   style="{{ request()->routeIs('profile.*') 
                             ? 'background-color: var(--sidebar-active); color: white;' 
                             : 'background-color: transparent;' }}">
                    <i class="fas fa-user w-5 text-center"></i>
                    <span>Mi Perfil</span>
                </a>
                
                <!-- Separador -->
                @if(auth()->check() && (auth()->user()->rol_id == 3 || in_array(auth()->user()->rol_id, [1, 2])))
                <div class="px-4 py-2">
                    <p class="text-xs font-semibold uppercase tracking-wider opacity-70">Administración</p>
                </div>
                @endif
                
                <!-- ADMINISTRADOR (rol_id = 3) -->
                @if(auth()->check() && auth()->user()->rol_id == 3)
                    <a href="{{ route('users.index') }}"
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('users.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-users w-5 text-center"></i>
                        <span>Gestión de Usuarios</span>
                    </a>
                    
                    <a href="{{ route('profesores.index') }}"
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('profesores.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-chalkboard-teacher w-5 text-center"></i>
                        <span>Profesores</span>
                    </a>
                    
                    <a href="{{ route('alumnos.index') }}"
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('alumnos.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-user-graduate w-5 text-center"></i>
                        <span>Alumnos</span>
                    </a>
                    
                    <a href="{{ route('tests.index') }}"
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('tests.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-clipboard-list w-5 text-center"></i>
                        <span>Cuestionarios</span>
                    </a>
                
                <!-- PSICÓLOGA/PSICOPEDAGOGA (rol_id = 1 o 2) -->
                @elseif(auth()->check() && in_array(auth()->user()->rol_id, [1, 2]))
                    <a href="{{ route('psico.index') }}"
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('psico.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-user-graduate w-5 text-center"></i>
                        <span>Alumnos Psicología</span>
                    </a>
                    
                    <a href="{{ route('psicoprofe.index') }}"
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('psicoprofe.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-chalkboard-teacher w-5 text-center"></i>
                        <span>Profesor Psicología</span>
                    </a>
                
                <!-- ALUMNOS (rol_id = 4) -->
                @elseif(auth()->check() && auth()->user()->rol_id == 4)
                    <a href="{{ route('alumno.tests') }}"
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('alumno.tests') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-clipboard-list w-5 text-center"></i>
                        <span>Mis Tests</span>
                    </a>
                
                <!-- PROFESOR (rol_id = 5) -->
                @elseif(auth()->check() && auth()->user()->rol_id == 5)
                    <a href="{{ route('profesor.tests') }}"
                       @click="mobileMenuOpen = false"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('profesor.tests') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-clipboard-list w-5 text-center"></i>
                        <span>Mis Tests</span>
                    </a>
                @endif
                
            </div>
        </nav>
        
        <!-- Cerrar Sesión móvil - SOLUCIÓN CORRECTA -->
        <div class="p-4 border-t" style="border-color: var(--sidebar-border);">
            <form method="POST" action="{{ route('logout') }}" id="mobileLogoutForm">
                @csrf
                <button type="submit" 
                        class="flex items-center justify-center space-x-3 w-full px-4 py-3 rounded-lg transition-all duration-200 hover:opacity-90 logout-btn"
                        style="
                            background-color: transparent;
                            color: var(--sidebar-text);
                            border: 1px solid var(--sidebar-border);
                        "
                        @click.prevent="
                            mobileMenuOpen = false;
                            setTimeout(() => {
                                document.getElementById('mobileLogoutForm').submit();
                            }, 150);
                        ">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </button>
            </form>
        </div>
        
    </div>

    <!-- Sidebar para desktop (siempre visible) -->
    <aside class="hidden lg:flex lg:w-64 h-screen fixed left-0 top-0 flex-col z-30 shadow-xl"
           style="
                background-color: var(--sidebar-bg);
                color: var(--sidebar-text);
                border-right: 1px solid var(--sidebar-border);
           ">
        
        <!-- Logo o encabezado -->
        <div class="p-6 border-b" style="border-color: var(--sidebar-border);">
            <div class="flex items-center space-x-3">
                <div>
                    <img 
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRye-HDE8-uSo063ZCouRqStM8Klb_DE5peCw&s"
                        alt="Logo UPTEX"
                        class="h-10 w-10 object-contain"
                    >
                </div>
                
                <div>
                    <h1 class="text-xl font-bold">UPTEX</h1>
                    <p class="text-xs opacity-70">Universidad Politécnica de Texcoco</p>
                </div>
            </div>
        </div>
        
        <!-- Menú de navegación - Se desplaza -->
        <nav class="flex-1 overflow-y-auto sidebar-scroll p-4"
             :class="darkMode ? 'sidebar-scroll-dark' : 'sidebar-scroll-light'">
            <div class="space-y-1">
                
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                   style="{{ request()->routeIs('dashboard') 
                             ? 'background-color: var(--sidebar-active); color: white;' 
                             : 'background-color: transparent;' }}">
                    <i class="fas fa-tachometer-alt w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
                
                <!-- Mi Perfil -->
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                   style="{{ request()->routeIs('profile.*') 
                             ? 'background-color: var(--sidebar-active); color: white;' 
                             : 'background-color: transparent;' }}">
                    <i class="fas fa-user w-5 text-center"></i>
                    <span>Mi Perfil</span>
                </a>
                
                <!-- Separador -->
                @if(auth()->check() && (auth()->user()->rol_id == 3 || in_array(auth()->user()->rol_id, [1, 2])))
                <div class="px-4 py-2">
                    <p class="text-xs font-semibold uppercase tracking-wider opacity-70">Administración</p>
                </div>
                @endif
                
                <!-- ADMINISTRADOR (rol_id = 3) -->
                @if(auth()->check() && auth()->user()->rol_id == 3)
                    <a href="{{ route('users.index') }}"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('users.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-users w-5 text-center"></i>
                        <span>Gestión de Usuarios</span>
                    </a>
                    
                    <a href="{{ route('profesores.index') }}"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('profesores.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-chalkboard-teacher w-5 text-center"></i>
                        <span>Profesores</span>
                    </a>
                    
                    <a href="{{ route('alumnos.index') }}"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('alumnos.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-user-graduate w-5 text-center"></i>
                        <span>Alumnos</span>
                    </a>
                    
                    <a href="{{ route('tests.index') }}"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('tests.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-clipboard-list w-5 text-center"></i>
                        <span>Cuestionarios</span>
                    </a>
                
                <!-- PSICÓLOGA/PSICOPEDAGOGA (rol_id = 1 o 2) -->
                @elseif(auth()->check() && in_array(auth()->user()->rol_id, [1, 2]))
                    <a href="{{ route('psico.index') }}"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('psico.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-user-graduate w-5 text-center"></i>
                        <span>Alumnos Psicología</span>
                    </a>
                    
                    <a href="{{ route('psicoprofe.index') }}"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('psicoprofe.*') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-chalkboard-teacher w-5 text-center"></i>
                        <span>Profesor Psicología</span>
                    </a>
                
                <!-- ALUMNOS (rol_id = 4) -->
                @elseif(auth()->check() && auth()->user()->rol_id == 4)
                    <a href="{{ route('alumno.tests') }}"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('alumno.tests') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-clipboard-list w-5 text-center"></i>
                        <span>Mis Tests</span>
                    </a>
                
                <!-- PROFESOR (rol_id = 5) -->
                @elseif(auth()->check() && auth()->user()->rol_id == 5)
                    <a href="{{ route('profesor.tests') }}"
                       class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-colors duration-200 hover:opacity-90"
                       style="{{ request()->routeIs('profesor.tests') 
                                 ? 'background-color: var(--sidebar-active); color: white;' 
                                 : 'background-color: transparent;' }}">
                        <i class="fas fa-clipboard-list w-5 text-center"></i>
                        <span>Mis Tests</span>
                    </a>
                @endif
                
            </div>
        </nav>
        
        <!-- Cerrar Sesión - Fijo en la parte inferior -->
        <div class="mt-auto p-4 border-t" style="border-color: var(--sidebar-border);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="flex items-center justify-center space-x-3 w-full px-4 py-3 rounded-lg transition-all duration-200 hover:opacity-90"
                        style="
                            background-color: transparent;
                            color: var(--sidebar-text);
                            border: 1px solid var(--sidebar-border);
                        ">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Cerrar Sesión</span>
                </button>
            </form>
        </div>
        
    </aside>

    <!-- Script simplificado -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cerrar menú al presionar Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    const alpineData = document.querySelector('[x-data]').__x.$data;
                    if (alpineData && alpineData.mobileMenuOpen) {
                        alpineData.mobileMenuOpen = false;
                    }
                }
            });
            
            // Cerrar menú móvil al cambiar a vista desktop
            function checkWindowSize() {
                const alpineData = document.querySelector('[x-data]').__x.$data;
                if (alpineData && window.innerWidth >= 1024) {
                    alpineData.mobileMenuOpen = false;
                }
            }
            
            // Verificar tamaño de ventana al cargar y al cambiar tamaño
            checkWindowSize();
            window.addEventListener('resize', checkWindowSize);
        });
    </script>

</body>
</html>