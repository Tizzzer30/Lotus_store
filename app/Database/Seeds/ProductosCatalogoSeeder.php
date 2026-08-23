<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductosCatalogoSeeder extends Seeder
{
    public function run()
    {
        $this->deduplicarCategorias();

        $rutaJson = ROOTPATH . 'data' . DIRECTORY_SEPARATOR . 'products.json';
        if (!is_file($rutaJson)) {
            throw new \RuntimeException('No se encontró el archivo de catálogo: ' . $rutaJson);
        }

        $productos = json_decode(file_get_contents($rutaJson), true);
        if (!is_array($productos)) {
            throw new \RuntimeException('El archivo de catálogo no tiene un formato válido.');
        }

        $codigosEsperados = [];
        foreach ($productos as $producto) {
            $codigo = trim((string) ($producto['codigo'] ?? ''));
            if ($codigo !== '') {
                $codigosEsperados[] = $codigo;
            }
        }

        $productosTable = $this->db->table('productos');
        if (!empty($codigosEsperados)) {
            $productosTable->whereNotIn('codigo', $codigosEsperados)->delete();
        }

        $categorias = $this->db->table('categorias');
        $idsPorCategoria = [];

        foreach ($productos as $producto) {
            $nombreCategoria = trim((string) ($producto['categoria'] ?? ''));
            if ($nombreCategoria === '') {
                continue;
            }

            if (!isset($idsPorCategoria[$nombreCategoria])) {
                $categoria = $categorias->where('nombre', $nombreCategoria)->get()->getRowArray();

                if ($categoria) {
                    $idsPorCategoria[$nombreCategoria] = (int) $categoria['id_categoria'];
                    continue;
                }

                $categorias->insert([
                    'nombre' => $nombreCategoria,
                    'descripcion' => 'Categoría del catálogo de belleza.',
                ]);

                $idsPorCategoria[$nombreCategoria] = (int) $this->db->insertID();
            }
        }

        foreach ($productos as $producto) {
            $codigo = trim((string) ($producto['codigo'] ?? ''));
            if ($codigo === '') {
                continue;
            }

            $yaExiste = $productosTable->where('codigo', $codigo)->get()->getRowArray();
            if ($yaExiste) {
                continue;
            }

            $nombreCategoria = trim((string) ($producto['categoria'] ?? ''));
            $idCategoria = $idsPorCategoria[$nombreCategoria] ?? null;

            if ($idCategoria === null) {
                continue;
            }

            $productosTable->insert([
                'codigo' => $codigo,
                'nombre' => trim((string) ($producto['nombre'] ?? '')),
                'descripcion' => trim((string) ($producto['descripcion'] ?? '')),
                'precio' => (float) ($producto['precio'] ?? 0),
                'stock' => (int) ($producto['stock'] ?? 0),
                'imagen' => trim((string) ($producto['imagen'] ?? '')),
                'estado' => 'Disponible',
                'id_categoria' => $idCategoria,
            ]);
        }
    }

    private function deduplicarCategorias(): void
    {
        $this->db->query('UPDATE productos p INNER JOIN categorias c ON p.id_categoria = c.id_categoria INNER JOIN (SELECT MIN(id_categoria) AS keep_id, nombre FROM categorias GROUP BY nombre) x ON x.nombre = c.nombre SET p.id_categoria = x.keep_id;');
        $this->db->query('DELETE c1 FROM categorias c1 INNER JOIN categorias c2 WHERE c1.id_categoria > c2.id_categoria AND c1.nombre = c2.nombre;');
    }
}
