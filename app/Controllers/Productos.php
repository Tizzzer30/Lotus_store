<?php
namespace App\Controllers;

use App\Models\ProductoModel;
use App\Models\CategoriaModel;

class Productos extends BaseController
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

        $modelo = new ProductoModel();
        $datos['productos'] = $modelo->obtenerConCategoria();

        return view('productos/listar', $datos);
    }

    public function crear()
    {
        if ($redir = $this->validarSesion()) return $redir;

        $categoriaModel = new CategoriaModel();
        $datos['categorias'] = $categoriaModel->findAll();

        return view('productos/crear', $datos);
    }

    public function guardar()
    {
        if ($redir = $this->validarSesion()) return $redir;

        $modelo = new ProductoModel();

        $stock = (int) $this->request->getPost('stock');

        $datos = [
            'codigo'       => $this->request->getPost('codigo'),
            'nombre'       => $this->request->getPost('nombre'),
            'descripcion'  => $this->request->getPost('descripcion'),
            'precio'       => $this->request->getPost('precio'),
            'stock'        => $stock,
            'imagen'       => trim($this->request->getPost('imagen') ?: ''),
            'estado'       => $stock > 0 ? 'Disponible' : 'Agotado',
            'id_categoria' => $this->request->getPost('id_categoria'),
        ];

        $modelo->insert($datos);
        return redirect()->to(base_url('productos'))->with('exito', 'Producto agregado correctamente.');
    }

    public function editar($id = null)
    {
        if ($redir = $this->validarSesion()) return $redir;

        $modelo = new ProductoModel();
        $categoriaModel = new CategoriaModel();

        $datos['producto']   = $modelo->find($id);
        $datos['categorias'] = $categoriaModel->findAll();

        return view('productos/editar', $datos);
    }

    public function actualizar()
    {
        if ($redir = $this->validarSesion()) return $redir;

        $modelo = new ProductoModel();

        $id    = $this->request->getPost('id_producto');
        $stock = (int) $this->request->getPost('stock');

        $datos = [
            'codigo'       => $this->request->getPost('codigo'),
            'nombre'       => $this->request->getPost('nombre'),
            'descripcion'  => $this->request->getPost('descripcion'),
            'precio'       => $this->request->getPost('precio'),
            'stock'        => $stock,
            'imagen'       => trim($this->request->getPost('imagen') ?: ''),
            'estado'       => $stock > 0 ? 'Disponible' : 'Agotado',
            'id_categoria' => $this->request->getPost('id_categoria'),
        ];

        $modelo->update($id, $datos);
        return redirect()->to(base_url('productos'))->with('exito', 'Producto actualizado correctamente.');
    }

    public function eliminar($id = null)
    {
        if ($redir = $this->validarSesion()) return $redir;

        if (session()->get('rol') !== 'Superadmin') {
            return redirect()->to(base_url('productos'))->with('error', 'No tienes permiso para eliminar productos.');
        }

        $modelo = new ProductoModel();
        $modelo->delete($id);
        return redirect()->to(base_url('productos'))->with('exito', 'Producto eliminado correctamente.');
    }
}
