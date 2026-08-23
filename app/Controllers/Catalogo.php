<?php
namespace App\Controllers;

use App\Models\ProductoModel;
use App\Models\CategoriaModel;
use App\Models\UsuarioModel;

class Catalogo extends BaseController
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

    private function obtenerImagenProducto(array $producto = []): string
    {
        if (!empty($producto['imagen'])) {
            return $producto['imagen'];
        }

        $categoria = strtolower((string) ($producto['categoria_nombre'] ?? ''));
        $nombre = strtolower((string) ($producto['nombre'] ?? ''));

        $mapeo = [
            'base' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=900&q=80',
            'labial' => 'https://images.unsplash.com/photo-1585386959984-a4155224a1ad?auto=format&fit=crop&w=900&q=80',
            'serum' => 'https://images.unsplash.com/photo-1556228578-8c89e6adf883?auto=format&fit=crop&w=900&q=80',
            'ojos' => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=900&q=80',
            'rostro' => 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?auto=format&fit=crop&w=900&q=80',
            'brocha' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=900&q=80',
            'fragancia' => 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=900&q=80',
            'limpieza' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=900&q=80',
        ];

        foreach ($mapeo as $clave => $url) {
            if (strpos($categoria, $clave) !== false || strpos($nombre, $clave) !== false) {
                return $url;
            }
        }

        return 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=900&q=80';
    }

    public function index()
    {
        if ($redir = $this->validarSesion()) return $redir;

        $categoriaModel = new CategoriaModel();
        $productoModel  = new ProductoModel();

        $idCategoria = $this->request->getGet('categoria');

        $query = $productoModel->select('productos.*, categorias.nombre as categoria_nombre')
                                ->join('categorias', 'categorias.id_categoria = productos.id_categoria')
                                ->where('productos.estado', 'Disponible');

        if (!empty($idCategoria)) {
            $query->where('productos.id_categoria', $idCategoria);
        }

        $productos = $query->findAll();
        foreach ($productos as &$producto) {
            $producto['imagen'] = $this->obtenerImagenProducto($producto);
        }
        unset($producto);

        $datos['productos'] = $productos;
        $datos['categorias'] = $categoriaModel->findAll();
        $datos['categoriaActual'] = $idCategoria;

        return view('catalogo/index', $datos);
    }

    public function agregarAlCarrito()
    {
        if ($redir = $this->validarSesion()) return $redir;

        if (session()->get('rol') !== 'Cliente') {
            return redirect()->to(base_url('catalogo'))->with('error', 'Solo los clientes pueden comprar.');
        }

        $idProducto = (int) $this->request->getPost('id_producto');
        $cantidad = max(1, (int) $this->request->getPost('cantidad'));

        $productoModel = new ProductoModel();
        $producto = $productoModel->select('productos.*, categorias.nombre as categoria_nombre')
            ->join('categorias', 'categorias.id_categoria = productos.id_categoria')
            ->find($idProducto);

        if (!$producto) {
            return redirect()->to(base_url('catalogo'))->with('error', 'Producto no encontrado.');
        }

        if ($producto['stock'] <= 0 || $producto['estado'] !== 'Disponible') {
            return redirect()->to(base_url('catalogo'))->with('error', 'Este producto está agotado en este momento.');
        }

        $carrito = session()->get('carrito') ?? [];
        $cantidadActual = isset($carrito[$idProducto]['cantidad']) ? (int) $carrito[$idProducto]['cantidad'] : 0;
        $cantidadTotal = $cantidadActual + $cantidad;

        if ($cantidadTotal > (int) $producto['stock']) {
            return redirect()->to(base_url('catalogo'))->with('error', 'Solo quedan ' . (int) $producto['stock'] . ' unidades de este producto.');
        }

        $carrito[$idProducto] = [
            'id_producto' => $idProducto,
            'cantidad' => $cantidadTotal,
            'nombre' => $producto['nombre'],
            'precio' => (float) $producto['precio'],
            'imagen' => $this->obtenerImagenProducto($producto),
            'categoria' => $producto['categoria_nombre'],
        ];

        session()->set('carrito', $carrito);

        return redirect()->to(base_url('catalogo/comprar'))->with('exito', 'Producto agregado al carrito.');
    }

    public function comprar()
    {
        if ($redir = $this->validarSesion()) return $redir;

        if (session()->get('rol') !== 'Cliente') {
            return redirect()->to(base_url('dashboard'))->with('error', 'La sección de compras es exclusiva para clientes.');
        }

        $usuarioModel = new UsuarioModel();
        $usuario = $usuarioModel->find(session()->get('id_usuario'));
        $carrito = session()->get('carrito') ?? [];

        $items = [];
        $subtotal = 0;
        if (!empty($carrito)) {
            $productoModel = new ProductoModel();
            foreach ($carrito as $idProducto => $item) {
                $producto = $productoModel->select('productos.*, categorias.nombre as categoria_nombre')
                    ->join('categorias', 'categorias.id_categoria = productos.id_categoria')
                    ->find($idProducto);

                if (!$producto) {
                    continue;
                }

                $cantidad = min((int) ($item['cantidad'] ?? 1), (int) $producto['stock']);
                $precioUnitario = (float) $producto['precio'];
                $items[] = [
                    'id_producto' => $idProducto,
                    'cantidad' => $cantidad,
                    'nombre' => $producto['nombre'],
                    'precio' => $precioUnitario,
                    'imagen' => $this->obtenerImagenProducto($producto),
                    'categoria' => $producto['categoria_nombre'],
                    'stock_disponible' => (int) $producto['stock'],
                ];
                $subtotal += $cantidad * $precioUnitario;
            }
        }

        $datos['usuario'] = $usuario;
        $datos['items'] = $items;
        $datos['subtotal'] = $subtotal;
        $datos['envio'] = $subtotal > 0 ? 25 : 0;
        $datos['maximosPuntos'] = (int) ($usuario['puntos'] ?? 0);
        $datos['puntosUsados'] = 0;

        return view('catalogo/comprar', $datos);
    }

    public function quitarDelCarrito($idProducto = null)
    {
        if ($redir = $this->validarSesion()) return $redir;

        $carrito = session()->get('carrito') ?? [];
        unset($carrito[(int) $idProducto]);
        session()->set('carrito', $carrito);

        return redirect()->to(base_url('catalogo/comprar'))->with('exito', 'Producto quitado del carrito.');
    }

    public function confirmarCompra()
    {
        if ($redir = $this->validarSesion()) return $redir;

        $carrito = session()->get('carrito') ?? [];
        if (empty($carrito)) {
            return redirect()->to(base_url('catalogo/comprar'))->with('error', 'Tu carrito está vacío.');
        }

        $usuarioModel = new UsuarioModel();
        $usuario = $usuarioModel->find(session()->get('id_usuario'));
        $productoModel = new ProductoModel();

        $subtotal = 0;
        foreach ($carrito as $idProducto => $item) {
            $producto = $productoModel->find($idProducto);
            if (!$producto) {
                return redirect()->to(base_url('catalogo/comprar'))->with('error', 'Uno de los productos ya no está disponible.');
            }

            $cantidad = (int) ($item['cantidad'] ?? 1);
            if ($cantidad > (int) $producto['stock']) {
                return redirect()->to(base_url('catalogo/comprar'))->with('error', 'No hay suficiente stock para ' . $producto['nombre'] . '.');
            }

            $subtotal += $cantidad * (float) $producto['precio'];
        }

        $puntosDisponibles = (int) ($usuario['puntos'] ?? 0);
        $puntosUsados = min((int) $this->request->getPost('puntos_usados'), $puntosDisponibles, (int) $subtotal);
        $envio = $subtotal > 0 ? 25 : 0;
        $total = max(0, $subtotal + $envio - $puntosUsados);

        foreach ($carrito as $idProducto => $item) {
            $cantidad = (int) ($item['cantidad'] ?? 1);
            $productoModel->reducirStock($idProducto, $cantidad);
        }

        $nuevosPuntos = max(0, $puntosDisponibles - $puntosUsados) + (int) floor($total / 100);
        $usuarioModel->update($usuario['id_usuario'], ['puntos' => $nuevosPuntos]);

        session()->remove('carrito');

        return redirect()->to(base_url('catalogo/comprar'))->with('exito', 'Compra confirmada. Total pagado: Q' . number_format($total, 2) . '.');
    }

    public function perfil()
    {
        if ($redir = $this->validarSesion()) return $redir;

        if (session()->get('rol') !== 'Cliente') {
            return redirect()->to(base_url('dashboard'))->with('error', 'Solo los clientes pueden ver su perfil.');
        }

        $modelo = new UsuarioModel();
        $datos['usuario'] = $modelo->find(session()->get('id_usuario'));

        return view('catalogo/perfil', $datos);
    }

    public function actualizarPerfil()
    {
        if ($redir = $this->validarSesion()) return $redir;

        $modelo = new UsuarioModel();
        $id = session()->get('id_usuario');

        $datos = [
            'nombre'    => $this->request->getPost('nombre'),
            'telefono'  => $this->request->getPost('telefono'),
            'direccion' => $this->request->getPost('direccion'),
        ];

        $nuevaContrasena = $this->request->getPost('contrasena');
        if (!empty($nuevaContrasena)) {
            $datos['contrasena'] = md5($nuevaContrasena);
        }

        $modelo->update($id, $datos);

        session()->set('nombre', $datos['nombre']);

        return redirect()->to(base_url('catalogo/perfil'))->with('exito', 'Tu perfil se actualizó correctamente.');
    }
}
