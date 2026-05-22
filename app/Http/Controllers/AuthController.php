<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     */
    public function showLoginForm()
    {
        // Si el usuario ya está autenticado, lo redirige al home/welcome
        if (Auth::check()) {
            return redirect()->route('bienvenida');
        }
        return view('login');
    }

    /**
     * Muestra el formulario de registro.
     */
    public function showRegisterForm()
    {
        // Si el usuario ya está autenticado, lo redirige al home/welcome
        if (Auth::check()) {
            return redirect()->route('bienvenida');
        }
        return view('register');
    }

    /**
     * Procesa la solicitud de inicio de sesión.
     */
    public function login(Request $request)
    {
        // Validación de los datos de entrada
        $credentials = $request->validate([
            'email' => ['required', 'email', 'string'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Por favor introduce un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $remember = $request->has('remember');

        // Intentar iniciar sesión
        if (Auth::attempt($credentials, $remember)) {
            // Regenerar la sesión para evitar fijación de sesión
            $request->session()->regenerate();

            return redirect()->intended(route('bienvenida'))
                ->with('success', '¡Bienvenido de nuevo, ' . Auth::user()->name . '!');
        }

        // Si falla, regresa con error
        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    /**
     * Procesa la solicitud de registro.
     */
    public function register(Request $request)
    {
        // Validación rigurosa de los campos
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Por favor introduce un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        // Creación del usuario y hash seguro de contraseña
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Autenticar automáticamente tras el registro exitoso
        Auth::login($user);

        // Regenerar la sesión
        $request->session()->regenerate();

        return redirect()->route('bienvenida')
            ->with('success', '¡Registro exitoso! Bienvenido al sistema, ' . $user->name . '.');
    }

    /**
     * Cierra la sesión del usuario.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalida la sesión del usuario
        $request->session()->invalidate();

        // Regenera el token CSRF para seguridad
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Has cerrado sesión correctamente. ¡Vuelve pronto!');
    }

    /**
     * Muestra la página de inicio (privada/protegida).
     */
    public function showInicio()
    {
        return view('inicio');
    }
}
