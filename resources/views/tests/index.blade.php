<x-app-layout>
    <div class="flex">
        <x-sidebar />
        
        <main class="ml-0 lg:ml-64 flex-1 bg-gray-100 dark:bg-gray-900 min-h-screen p-3 sm:p-4 md:p-6 transition-colors duration-300">

            <!-- Header simple -->
            <div class="bg-white dark:bg-gray-800 shadow-md dark:shadow-gray-700/30 rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Gestión de Tests</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                            {{ count($tests) }} tests • {{ array_sum(array_map(fn($p) => $p->count(), $tests)) }} preguntas
                        </p>
                    </div>
                </div>
            </div>

            <!-- Lista de Tests -->
            <div class="space-y-4">
                @forelse ($tests as $nombre => $preguntas)
                    <div x-data="{ isOpen: false }" 
                         class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 overflow-hidden">

                        <!-- Header del Test -->
                        <button @click="isOpen = !isOpen"
                                class="w-full flex justify-between items-center px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-file-alt text-blue-600 dark:text-blue-400"></i>
                                </div>
                                <div class="text-left">
                                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">{{ $nombre }}</h3>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $preguntas->count() }} pregunta{{ $preguntas->count() != 1 ? 's' : '' }}
                                    </span>
                                </div>
                            </div>

                            <i class="fas fa-chevron-down text-gray-400 transition-transform" 
                               :class="isOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <!-- Preguntas -->
                        <div x-show="isOpen" x-collapse class="border-t border-gray-200 dark:border-gray-700">
                            
                            @if ($preguntas->count() > 0)
                                <div class="p-6 space-y-3">
                                    @foreach ($preguntas as $index => $p)
                                        <div class="flex items-center gap-4 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                            
                                            <span class="flex-shrink-0 w-8 h-8 bg-blue-600 text-white rounded-lg flex items-center justify-center text-sm font-semibold">
                                                {{ $index + 1 }}
                                            </span>

                                            <p class="flex-1 text-gray-800 dark:text-gray-200 text-sm">
                                                {{ $p->texto_pregunta ?? 'Texto no disponible' }}
                                            </p>

                                           

                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="p-12 text-center text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-question-circle text-3xl mb-2"></i>
                                    <p>No hay preguntas en este test</p>
                                </div>
                            @endif

                        </div>

                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md dark:shadow-gray-700/30 p-12 text-center">
                        <i class="fas fa-clipboard-list text-5xl text-gray-300 dark:text-gray-600 mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-700 dark:text-gray-300 mb-2">No hay tests disponibles</h3>
                        <p class="text-gray-500 dark:text-gray-400">Comienza agregando un test</p>
                    </div>
                @endforelse
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (prefersDark) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                document.documentElement.classList[e.matches ? 'add' : 'remove']('dark');
            });
        });
    </script>
    
    <style>
        :root {
            color-scheme: light dark;
        }
    </style>
</x-app-layout>