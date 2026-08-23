<?php
namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table      = 'usuarios';
    protected $primaryKey = 'id_usuario';

    protected $allowedFields = [
        'nombre', 'correo', 'contrasena', 'telefono',
        'direccion', 'puntos', 'id_rol', 'estado'
    ];

    public function verificarUsuario($correo, $contrasena)
    {
        return $this->select('usuarios.*, roles.nombre as rol_nombre')
                    ->join('roles', 'roles.id_rol = usuarios.id_rol')
                    ->where('usuarios.correo', $correo)
                    ->where('usuarios.contrasena', md5($contrasena))
                    ->where('usuarios.estado', 1)
                    ->first();
    }

    public function obtenerConRol()
    {
        return $this->select('usuarios.*, roles.nombre as rol_nombre')
                    ->join('roles', 'roles.id_rol = usuarios.id_rol')
                    ->findAll();
    }

    public function obtenerSoloClientes()
    {
        return $this->select('usuarios.*, roles.nombre as rol_nombre')
                    ->join('roles', 'roles.id_rol = usuarios.id_rol')
                    ->where('roles.nombre', 'Cliente')
                    ->findAll();
    }
}
