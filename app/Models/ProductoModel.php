<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table      = 'productos';
    protected $primaryKey = 'id_producto';

    protected $allowedFields = [
        'codigo', 'nombre', 'descripcion', 'precio',
        'stock', 'imagen', 'estado', 'id_categoria'
    ];

    public function obtenerConCategoria()
    {
        return $this->select('productos.*, categorias.nombre as categoria_nombre')
                    ->join('categorias', 'categorias.id_categoria = productos.id_categoria')
                    ->findAll();
    }

    public function actualizarEstadoPorStock($id)
    {
        $producto = $this->find($id);
        if ($producto) {
            $nuevoEstado = $producto['stock'] <= 0 ? 'Agotado' : 'Disponible';
            $this->update($id, ['estado' => $nuevoEstado]);
        }
    }

    public function reducirStock($id, $cantidad)
    {
        $producto = $this->find($id);
        if (!$producto) {
            return false;
        }

        $cantidad = max(0, (int) $cantidad);
        if ($cantidad === 0) {
            return true;
        }

        if ($cantidad > (int) $producto['stock']) {
            return false;
        }

        $nuevoStock = max(0, (int) $producto['stock'] - $cantidad);
        $this->update($id, [
            'stock' => $nuevoStock,
            'estado' => $nuevoStock > 0 ? 'Disponible' : 'Agotado',
        ]);

        return true;
    }
}
