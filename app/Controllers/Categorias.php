<?php
namespace App\Controllers;

use App\Models\CategoriaModel;

class Categorias extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url']);
    }

    private function validarSesion()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/');
        }
        return null;
    }

    public function index()
    {
        if ($redir = $this->validarSesion()) return $redir;

        $modelo = new CategoriaModel();
        $datos['categorias'] = $modelo->findAll();

        return view('categorias/listar', $datos);
    }

    public function crear()
    {
        if ($redir = $this->validarSesion()) return $redir;
        return view('categorias/crear');
    }

    public function guardar()
    {
        if ($redir = $this->validarSesion()) return $redir;

        $modelo = new CategoriaModel();
        $datos = [
            'nombre'      => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
        ];

        $modelo->insert($datos);
        return redirect()->to(base_url('categorias'))->with('exito', 'Categoría creada correctamente.');
    }

    public function editar($id = null)
    {
        if ($redir = $this->validarSesion()) return $redir;

        $modelo = new CategoriaModel();
        $datos['categoria'] = $modelo->find($id);

        return view('categorias/editar', $datos);
    }

    public function actualizar()
    {
        if ($redir = $this->validarSesion()) return $redir;

        $modelo = new CategoriaModel();
        $id = $this->request->getPost('id_categoria');

        $datos = [
            'nombre'      => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
        ];

        $modelo->update($id, $datos);
        return redirect()->to(base_url('categorias'))->with('exito', 'Categoría actualizada correctamente.');
    }

    public function eliminar($id = null)
    {
        if ($redir = $this->validarSesion()) return $redir;

        if (session()->get('rol') !== 'Superadmin') {
            return redirect()->to(base_url('categorias'))->with('error', 'No tienes permiso para eliminar categorías.');
        }

        $modelo = new CategoriaModel();
        $modelo->delete($id);
        return redirect()->to(base_url('categorias'))->with('exito', 'Categoría eliminada correctamente.');
    }
}
