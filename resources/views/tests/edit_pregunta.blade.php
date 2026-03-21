    <x-app-layout>
        <div class="flex">
            <!-- Sidebar -->
            <x-sidebar />

            <!-- Contenido principal -->
            <main class="flex-1 p-6 bg-gray-100 min-h-screen flex justify-center items-start">
                <div class="max-w-lg w-full mt-10 bg-white p-6 rounded shadow">
                    <h2 class="text-xl font-bold mb-4">Editar Pregunta</h2>

                    <form action="{{ route('preguntas.update', $pregunta->ID) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <label class="block font-semibold mb-2">Pregunta:</label>
                        <textarea name="Pregunta" class="w-full border rounded p-2" required>{{ old('Pregunta', $pregunta->Pregunta) }}</textarea>

                        <div class="mt-4 flex justify-end gap-2">
                            <!-- Cancelar vuelve a tests.index -->
                            <a href="{{ route('tests.index') }}" class="px-3 py-1 bg-gray-300 rounded">Cancelar</a>

                            <!-- Guardar y luego redirigir a tests.index -->
                            <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">Guardar</button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </x-app-layout>
