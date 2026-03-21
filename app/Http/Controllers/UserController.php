<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Traits\RegistraBitacora; // 👈 AGREGADO

class UserController extends Controller
{
    use RegistraBitacora; // 👈 AGREGADO
    
    private function checkAdmin()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->send();
        }
        if (auth()->user()->rol_id != 3) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
    }

    /**
     * Obtener nombre del rol
     */
    private function getRolNombre($rol_id)
    {
        $roles = [
            1 => 'Psicólogo',
            2 => 'Psicopedagogo',
            3 => 'Administrador',
            4 => 'Alumno',
            5 => 'Profesor'
        ];
        return $roles[$rol_id] ?? 'Desconocido';
    }

    public function index(Request $request)
    {
        $this->checkAdmin();

        $query = User::select('users.*', 'rol.descripcion as rol_descripcion')
            ->leftJoin('rol', 'users.rol_id', '=', 'rol.idrol')
            ->whereIn('users.rol_id', [1, 2, 3])
            ->latest('users.created_at');

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        if ($request->has('rol_id') && $request->rol_id != '') {
            $query->where('users.rol_id', $request->rol_id);
        }

        if ($request->has('estado') && $request->estado != '') {
            if ($request->estado == 'eliminados') {
                $query->onlyTrashed();
            } elseif ($request->estado == 'todos') {
                $query->withTrashed();
            }
        }

        $users = $query->paginate(10);
        
        $roles = Rol::whereIn('idrol', [1, 2, 3])->get(['idrol', 'descripcion']);

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $this->checkAdmin();
        $roles = Rol::whereIn('idrol', [1, 2, 3])->get(['idrol', 'descripcion']);
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'rol_id' => ['required', 'integer', 'in:1,2,3', 'exists:rol,idrol'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'rol_id' => $validated['rol_id'],
            'password' => Hash::make($validated['password']),
        ]);

        // 👇 REGISTRAR EN BITÁCORA
        $rolNombre = $this->getRolNombre($validated['rol_id']);
        $this->bitacoraCrear('USUARIO', $user->email, $user->name . " ({$rolNombre})");

        return redirect()->route('users.index')
            ->with('success', 'Usuario creado exitosamente.');
    }

    public function edit($id)
    {
        $this->checkAdmin();

        $user = User::withTrashed()->with('rol')->findOrFail($id);

        if (!in_array($user->rol_id, [1, 2, 3])) {
            abort(403, 'No tienes permiso para editar este tipo de usuario.');
        }

        $roles = Rol::whereIn('idrol', [1, 2, 3])->get(['idrol', 'descripcion']);

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $this->checkAdmin();

        $user = User::withTrashed()->findOrFail($id);

        if (!in_array($user->rol_id, [1, 2, 3])) {
            abort(403, 'No tienes permiso para editar este tipo de usuario.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'rol_id' => ['required', 'integer', 'in:1,2,3', 'exists:rol,idrol'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $oldData = [
            'name' => $user->name,
            'email' => $user->email,
            'rol_id' => $user->rol_id
        ];

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->rol_id = $validated['rol_id'];

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // 👇 REGISTRAR EN BITÁCORA
        $cambios = [];
        if ($oldData['name'] != $user->name) $cambios[] = 'nombre';
        if ($oldData['email'] != $user->email) $cambios[] = 'email';
        if ($oldData['rol_id'] != $user->rol_id) {
            $rolViejo = $this->getRolNombre($oldData['rol_id']);
            $rolNuevo = $this->getRolNombre($user->rol_id);
            $cambios[] = "rol: {$rolViejo} → {$rolNuevo}";
        }
        
        $detalleCambios = empty($cambios) ? 'sin cambios' : implode(', ', $cambios);
        $this->registrarBitacora("EDITÓ USUARIO: {$user->email} - {$user->name} ({$detalleCambios})");

        return redirect()->route('users.index')
            ->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $this->checkAdmin();

        $user = User::findOrFail($id);

        if (!in_array($user->rol_id, [1, 2, 3])) {
            abort(403, 'No tienes permiso para eliminar este tipo de usuario.');
        }

        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $email = $user->email;
        $name = $user->name;
        $rol = $this->getRolNombre($user->rol_id);
        
        $user->delete();

        // 👇 REGISTRAR EN BITÁCORA
        $this->bitacoraEliminar('USUARIO', $email, $name . " ({$rol})");

        return redirect()->route('users.index')
            ->with('success', 'Usuario eliminado exitosamente.');
    }

    public function show($id)
    {
        $this->checkAdmin();

        $user = User::withTrashed()->with('rol')->findOrFail($id);

        if (!in_array($user->rol_id, [1, 2, 3])) {
            abort(403, 'No tienes permiso para ver este tipo de usuario.');
        }

        return view('users.show', compact('user'));
    }

    public function restore($id)
    {
        $this->checkAdmin();

        $user = User::onlyTrashed()->findOrFail($id);

        if (!in_array($user->rol_id, [1, 2, 3])) {
            abort(403, 'No tienes permiso para restaurar este tipo de usuario.');
        }

        $email = $user->email;
        $name = $user->name;
        $rol = $this->getRolNombre($user->rol_id);
        
        $user->restore();

        // 👇 REGISTRAR EN BITÁCORA
        $this->bitacoraRestaurar('USUARIO', $email, $name . " ({$rol})");

        return redirect()->route('users.index')
            ->with('success', 'Usuario restaurado exitosamente.');
    }

    public function forceDelete($id)
    {
        $this->checkAdmin();

        $user = User::onlyTrashed()->findOrFail($id);

        if (!in_array($user->rol_id, [1, 2, 3])) {
            abort(403, 'No tienes permiso para eliminar permanentemente este tipo de usuario.');
        }

        $email = $user->email;
        $name = $user->name;
        $rol = $this->getRolNombre($user->rol_id);
        
        $user->forceDelete();

        // 👇 REGISTRAR EN BITÁCORA
        $this->registrarBitacora("ELIMINACIÓN PERMANENTE USUARIO: {$email} - {$name} ({$rol})");

        return redirect()->route('users.index')
            ->with('success', 'Usuario eliminado permanentemente.');
    }
}