<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\Core\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function perfil()
    {
        $usuario = auth()->user()->load('person.employee.schedules', 'person.employee.attendances');

        return view('core.usuarios.perfil', compact('usuario'));
    }

    public function actualizarPerfil(Request $request)
    {
        $usuario = auth()->user();

        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'phone' => 'nullable|string|max:20',
            'whatsapp_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'password_actual' => 'nullable|string',
            'password_nueva' => 'nullable|string|min:6|confirmed',
        ]);

        $usuario->person->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'whatsapp_phone' => $request->whatsapp_phone,
            'address' => $request->address,
        ]);

        if ($request->filled('password_nueva')) {
            if (!Hash::check($request->password_actual, $usuario->password)) {
                return back()->withErrors(['password_actual' => 'La contraseña actual es incorrecta.']);
            }

            $usuario->update([
                'password' => Hash::make($request->password_nueva),
            ]);
        }

        return redirect()->route('perfil')
            ->with('exito', 'Perfil actualizado correctamente.');
    }
}
