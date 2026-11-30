<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Límite de intentos fallidos de inicio de sesión (por correo + IP).
     */
    protected $maxAttempts = 5;

    /**
     * Minutos de bloqueo al superar el límite de intentos.
     */
    protected $decayMinutes = 5;

    /**
     * Solo las cuentas activas pueden iniciar sesión.
     */
    protected function credentials(Request $request)
    {
        return array_merge($request->only($this->username(), 'password'), ['activo' => true]);
    }

    /**
     * Mensaje en español cuando las credenciales no son correctas.
     * Solo se sobrescribe este mensaje: no se cambia el idioma global de
     * Laravel para no afectar las validaciones existentes.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            $this->username() => ['Las credenciales ingresadas no son correctas.'],
        ]);
    }

    /**
     * Mensajes en español para los campos obligatorios del login.
     * Se conservan las mismas reglas de validación de Laravel UI.
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => 'required|string',
            'password' => 'required|string',
        ], [
            $this->username() . '.required' => 'Ingrese su correo electrónico.',
            $this->username() . '.string' => 'El correo electrónico no es válido.',
            'password.required' => 'Ingrese su contraseña.',
            'password.string' => 'La contraseña no es válida.',
        ]);
    }

    /**
     * Mensaje en español cuando se superan los intentos permitidos.
     */
    protected function sendLockoutResponse(Request $request)
    {
        $segundos = $this->limiter()->availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            $this->username() => ['Demasiados intentos de inicio de sesión. Intente nuevamente en ' . $segundos . ' segundos.'],
        ])->status(429);
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}