<?php
namespace App\Controllers;

use App\Models\UsuarioModel;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('usuarios/login');
    }

    public function autenticar()
    {
        $correo     = $this->request->getPost('correo');
        $contrasena = $this->request->getPost('contrasena');

        $usuarioModel = new UsuarioModel();
        $datosUsuario = $usuarioModel->verificarUsuario($correo, $contrasena);

        if ($datosUsuario) {
            session()->set([
                'id_usuario' => $datosUsuario['id_usuario'],
                'nombre'     => $datosUsuario['nombre'],
                'correo'     => $datosUsuario['correo'],
                'id_rol'     => $datosUsuario['id_rol'],
                'rol'        => $datosUsuario['rol_nombre'],
                'logged_in'  => true
            ]);

            if ($datosUsuario['rol_nombre'] === 'Cliente') {
                return redirect()->to('/catalogo');
            }
            return redirect()->to('/dashboard');
        } else {
            return redirect()->back()->with('error', 'Correo o contraseña incorrectos, o la cuenta está inactiva.');
        }
    }

    public function dashboard()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }
        if (session()->get('rol') === 'Cliente') {
            return redirect()->to('/catalogo');
        }
        return view('usuarios/dashboard');
    }

    public function salir()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
