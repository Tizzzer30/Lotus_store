<?php

namespace App\Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    protected $table            = 'usuarios'; // Cambia según tu tabla
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nombre', 'email', 'password', 'dato_ejemplo'];
    protected $useTimestamps    = true;

    // Métodos personalizados para procesar formularios
    public function registrarUsuario($data)
    {
        return $this->insert($data);
    }

    public function guardarDato($data)
    {
        // Puedes ajustar la tabla o la lógica según tus necesidades
        return $this->db->table('datos_ingresados')->insert($data);
    }
}