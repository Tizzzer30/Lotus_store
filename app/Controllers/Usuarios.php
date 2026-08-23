<?php
namespace App\Controllers;

use App\Models\UsuarioModel;

class Usuarios extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url']);
    }

    private function validarAcceso()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }
        if (!in_array(session()->get('rol'), ['Superadmin', 'Admin'])) {
            return redirect()->to(base_url('dashboard'))->with('error', 'No tienes permiso para acceder a esta sección.');
        }
        return null;
    }

    private function esAdminLimitado()
    {
        return session()->get('rol') === 'Admin';
    }

    public function index()
    {
        if ($redir = $this->validarAcceso()) return $redir;

        $modelo = new UsuarioModel();

        $datos['usuarios'] = $this->esAdminLimitado()
            ? $modelo->obtenerSoloClientes()
            : $modelo->obtenerConRol();

        return view('usuarios/listar', $datos);
    }

    public function crear()
    {
        if ($redir = $this->validarAcceso()) return $redir;

        $datos['esAdminLimitado'] = $this->esAdminLimitado();

        return view('usuarios/crear', $datos);
    }

    public function crearCliente()
    {
        if ($redir = $this->validarAcceso()) return $redir;

        $datos['esAdminLimitado'] = $this->esAdminLimitado();
        $datos['soloCliente'] = true;

        return view('usuarios/crear_cliente', $datos);
    }

    public function registro()
    {
        return view('usuarios/registro');
    }

    public function guardar()
    {
        if ($redir = $this->validarAcceso()) return $redir;

        $idRol = $this->esAdminLimitado() ? 3 : $this->request->getPost('id_rol');

        $modelo = new UsuarioModel();
        $datos = [
            'nombre'     => $this->request->getPost('nombre'),
            'correo'     => $this->request->getPost('correo'),
            'contrasena' => md5($this->request->getPost('contrasena')),
            'telefono'   => $this->request->getPost('telefono'),
            'direccion'  => $this->request->getPost('direccion'),
            'puntos'     => 0,
            'id_rol'     => $idRol,
            'estado'     => 1,
        ];

        $modelo->insert($datos);
        return redirect()->to(base_url('usuarios'))->with('exito', 'Usuario creado correctamente.');
    }

    public function guardarCliente()
    {
        if ($redir = $this->validarAcceso()) return $redir;

        $modelo = new UsuarioModel();
        $datos = [
            'nombre'     => $this->request->getPost('nombre'),
            'correo'     => $this->request->getPost('correo'),
            'contrasena' => md5($this->request->getPost('contrasena')),
            'telefono'   => $this->request->getPost('telefono'),
            'direccion'  => $this->request->getPost('direccion'),
            'puntos'     => 0,
            'id_rol'     => 3,
            'estado'     => 1,
        ];

        $modelo->insert($datos);

        return redirect()->to(base_url('usuarios'))->with('exito', 'Cliente creado correctamente.');
    }

    public function guardarPublico()
    {
        $modelo = new UsuarioModel();
        $correo = trim($this->request->getPost('correo'));

        if (empty($correo) || empty($this->request->getPost('contrasena'))) {
            return redirect()->back()->with('error', 'Completa los datos obligatorios para registrarte.');
        }

        if ($modelo->where('correo', $correo)->first()) {
            return redirect()->back()->with('error', 'Este correo ya está registrado. Intenta iniciar sesión.');
        }

        $datos = [
            'nombre'     => trim($this->request->getPost('nombre')),
            'correo'     => $correo,
            'contrasena' => md5($this->request->getPost('contrasena')),
            'telefono'   => trim($this->request->getPost('telefono')),
            'direccion'  => trim($this->request->getPost('direccion')),
            'puntos'     => 0,
            'id_rol'     => 3,
            'estado'     => 1,
        ];

        $modelo->insert($datos);

        return redirect()->to(base_url('/'))->with('exito', 'Registro exitoso. Ya puedes iniciar sesión.');
    }

    public function editar($id = null)
    {
        if ($redir = $this->validarAcceso()) return $redir;

        $modelo = new UsuarioModel();
        $usuario = $modelo->find($id);

        if ($this->esAdminLimitado() && (int) $usuario['id_rol'] !== 3) {
            return redirect()->to(base_url('usuarios'))->with('error', 'Solo puedes editar cuentas de Cliente.');
        }

        $datos['usuario'] = $usuario;
        $datos['esAdminLimitado'] = $this->esAdminLimitado();

        return view('usuarios/editar', $datos);
    }

    public function actualizar()
    {
        if ($redir = $this->validarAcceso()) return $redir;

        $modelo = new UsuarioModel();
        $id = $this->request->getPost('id_usuario');
        $usuarioActual = $modelo->find($id);

        if ($this->esAdminLimitado() && (int) $usuarioActual['id_rol'] !== 3) {
            return redirect()->to(base_url('usuarios'))->with('error', 'No tienes permiso para modificar esta cuenta.');
        }

        $datos = [
            'nombre'    => $this->request->getPost('nombre'),
            'correo'    => $this->request->getPost('correo'),
            'telefono'  => $this->request->getPost('telefono'),
            'direccion' => $this->request->getPost('direccion'),
            'id_rol'    => $this->esAdminLimitado() ? 3 : $this->request->getPost('id_rol'),
            'estado'    => $this->request->getPost('estado'),
        ];

        $nuevaContrasena = $this->request->getPost('contrasena');
        if (!empty($nuevaContrasena)) {
            $datos['contrasena'] = md5($nuevaContrasena);
        }

        $modelo->update($id, $datos);
        return redirect()->to(base_url('usuarios'))->with('exito', 'Usuario actualizado correctamente.');
    }

    public function eliminar($id = null)
    {
        if ($redir = $this->validarAcceso()) return $redir;

        $modelo = new UsuarioModel();
        $usuario = $modelo->find($id);

        if ($this->esAdminLimitado() && (int) $usuario['id_rol'] !== 3) {
            return redirect()->to(base_url('usuarios'))->with('error', 'No tienes permiso para desactivar esta cuenta.');
        }

        $modelo->update($id, ['estado' => 0]);
        return redirect()->to(base_url('usuarios'))->with('exito', 'Usuario desactivado correctamente.');
    }
}
